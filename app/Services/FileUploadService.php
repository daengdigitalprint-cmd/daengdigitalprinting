<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Helpers\StoragePathHelper;

class FileUploadService
{
    /**
     * Upload single file dengan handling path yang benar
     */
    public static function uploadFile(UploadedFile $file, string $directory = 'products', string $disk = 'public'): array
    {
        try {
            Log::info('FileUploadService: Starting file upload', [
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
                'directory' => $directory,
                'disk' => $disk,
                'environment' => app()->environment()
            ]);

            // Store file menggunakan disk yang ditentukan
            $storedPath = $file->store($directory, $disk);
            
            if (!$storedPath) {
                throw new \Exception('Failed to store file');
            }

            // Log hasil upload
            Log::info('FileUploadService: File stored successfully', [
                'stored_path' => $storedPath,
                'full_storage_path' => storage_path("app/{$disk}/{$storedPath}"),
                'public_path' => public_path("storage/{$storedPath}"),
                'storage_exists' => Storage::disk($disk)->exists($storedPath),
                'file_size' => Storage::disk($disk)->size($storedPath)
            ]);

            // Generate URL yang benar berdasarkan environment
            $url = StoragePathHelper::getStorageUrl($storedPath, $disk);

            return [
                'success' => true,
                'path' => $storedPath,
                'url' => $url,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
                'disk' => $disk
            ];

        } catch (\Exception $e) {
            Log::error('FileUploadService: Upload failed', [
                'error' => $e->getMessage(),
                'file' => $file->getClientOriginalName(),
                'directory' => $directory,
                'disk' => $disk
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'path' => null,
                'url' => null
            ];
        }
    }

    /**
     * Upload multiple files dengan handling path yang benar
     */
    public static function uploadMultipleFiles(array $files, string $directory = 'products', string $disk = 'public'): array
    {
        $results = [];
        $successCount = 0;
        $errorCount = 0;

        foreach ($files as $index => $file) {
            if ($file instanceof UploadedFile) {
                $result = self::uploadFile($file, $directory, $disk);
                $results[] = $result;
                
                if ($result['success']) {
                    $successCount++;
                } else {
                    $errorCount++;
                }
            }
        }

        Log::info('FileUploadService: Multiple files upload completed', [
            'total_files' => count($files),
            'success_count' => $successCount,
            'error_count' => $errorCount,
            'directory' => $directory,
            'disk' => $disk
        ]);

        return [
            'success' => $errorCount === 0,
            'results' => $results,
            'total_files' => count($files),
            'success_count' => $successCount,
            'error_count' => $errorCount
        ];
    }

    /**
     * Delete file dengan handling path yang benar
     */
    public static function deleteFile(string $path, string $disk = 'public'): bool
    {
        try {
            if (empty($path)) {
                return true;
            }

            // Hapus 'public/' dari path jika ada (untuk hosting)
            $cleanPath = str_replace('public/', '', $path);

            if (Storage::disk($disk)->exists($cleanPath)) {
                $deleted = Storage::disk($disk)->delete($cleanPath);
                
                Log::info('FileUploadService: File deletion', [
                    'path' => $path,
                    'clean_path' => $cleanPath,
                    'deleted' => $deleted,
                    'disk' => $disk
                ]);

                return $deleted;
            }

            return true; // File tidak ada, anggap berhasil

        } catch (\Exception $e) {
            Log::error('FileUploadService: File deletion failed', [
                'path' => $path,
                'error' => $e->getMessage(),
                'disk' => $disk
            ]);

            return false;
        }
    }

    /**
     * Update file (delete old, upload new)
     */
    public static function updateFile(UploadedFile $newFile, ?string $oldPath, string $directory = 'products', string $disk = 'public'): array
    {
        try {
            // Delete old file if exists
            if ($oldPath) {
                self::deleteFile($oldPath, $disk);
            }

            // Upload new file
            return self::uploadFile($newFile, $directory, $disk);

        } catch (\Exception $e) {
            Log::error('FileUploadService: File update failed', [
                'old_path' => $oldPath,
                'new_file' => $newFile->getClientOriginalName(),
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Validate file upload
     */
    public static function validateFile(UploadedFile $file, array $rules = []): array
    {
        $defaultRules = [
            'max_size' => 2048, // 2MB
            'allowed_types' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
            'allowed_mimes' => ['image/jpeg', 'image/png', 'image/gif', 'image/webp']
        ];

        $rules = array_merge($defaultRules, $rules);
        $errors = [];

        // Check file size
        if ($file->getSize() > ($rules['max_size'] * 1024)) {
            $errors[] = "File size exceeds {$rules['max_size']}KB limit";
        }

        // Check file extension
        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, $rules['allowed_types'])) {
            $errors[] = "File type {$extension} is not allowed";
        }

        // Check MIME type
        $mimeType = $file->getMimeType();
        if (!in_array($mimeType, $rules['allowed_mimes'])) {
            $errors[] = "MIME type {$mimeType} is not allowed";
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }

    /**
     * Get file info
     */
    public static function getFileInfo(string $path, string $disk = 'public'): array
    {
        try {
            $cleanPath = str_replace('public/', '', $path);
            
            if (!Storage::disk($disk)->exists($cleanPath)) {
                return [
                    'exists' => false,
                    'error' => 'File not found'
                ];
            }

            $url = StoragePathHelper::getStorageUrl($path, $disk);
            $size = Storage::disk($disk)->size($cleanPath);
            $lastModified = Storage::disk($disk)->lastModified($cleanPath);

            return [
                'exists' => true,
                'path' => $path,
                'clean_path' => $cleanPath,
                'url' => $url,
                'size' => $size,
                'size_formatted' => self::formatFileSize($size),
                'last_modified' => $lastModified,
                'last_modified_formatted' => date('Y-m-d H:i:s', $lastModified)
            ];

        } catch (\Exception $e) {
            return [
                'exists' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Format file size
     */
    private static function formatFileSize(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        $bytes /= pow(1024, $pow);

        return round($bytes, 2) . ' ' . $units[$pow];
    }
}
