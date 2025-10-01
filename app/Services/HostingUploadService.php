<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class HostingUploadService
{
    /**
     * Upload file dengan fallback untuk hosting
     */
    public static function uploadFile(UploadedFile $file, string $directory = 'products', string $disk = 'public'): array
    {
        try {
            Log::info('HostingUploadService: Starting upload', [
                'original_name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'directory' => $directory,
                'disk' => $disk
            ]);

            // Method 1: Try Laravel Storage first
            try {
                $path = $file->store($directory, $disk);
                
                if ($path && Storage::disk($disk)->exists($path)) {
                    Log::info('HostingUploadService: Laravel Storage success', [
                        'path' => $path,
                        'size' => Storage::disk($disk)->size($path)
                    ]);
                    
                    return [
                        'success' => true,
                        'path' => $path,
                        'method' => 'laravel_storage',
                        'url' => Storage::disk($disk)->url($path)
                    ];
                }
            } catch (\Exception $e) {
                Log::warning('HostingUploadService: Laravel Storage failed', [
                    'error' => $e->getMessage(),
                    'falling_back' => 'manual_upload'
                ]);
            }

            // Method 2: Manual file upload dengan fallback paths
            $fallbackPaths = [
                storage_path("app/public/{$directory}"),
                public_path("storage/{$directory}"),
                storage_path("app/{$directory}"),
                public_path("uploads/{$directory}")
            ];

            foreach ($fallbackPaths as $fallbackPath) {
                try {
                    // Create directory if not exists
                    if (!File::exists($fallbackPath)) {
                        File::makeDirectory($fallbackPath, 0755, true);
                        Log::info('HostingUploadService: Created directory', ['path' => $fallbackPath]);
                    }

                    // Check if directory is writable
                    if (!is_writable($fallbackPath)) {
                        Log::warning('HostingUploadService: Directory not writable', ['path' => $fallbackPath]);
                        continue;
                    }

                    // Generate unique filename
                    $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                    $fullPath = $fallbackPath . '/' . $filename;
                    
                    // Move uploaded file
                    if (move_uploaded_file($file->getPathname(), $fullPath)) {
                        // Verify file was moved
                        if (file_exists($fullPath) && filesize($fullPath) > 0) {
                            $relativePath = str_replace(public_path(), '', $fullPath);
                            $relativePath = ltrim($relativePath, '/');
                            
                            Log::info('HostingUploadService: Manual upload success', [
                                'full_path' => $fullPath,
                                'relative_path' => $relativePath,
                                'size' => filesize($fullPath),
                                'fallback_path' => $fallbackPath
                            ]);
                            
                            return [
                                'success' => true,
                                'path' => $relativePath,
                                'method' => 'manual_upload',
                                'full_path' => $fullPath,
                                'url' => asset($relativePath)
                            ];
                        }
                    }
                } catch (\Exception $e) {
                    Log::warning('HostingUploadService: Fallback path failed', [
                        'path' => $fallbackPath,
                        'error' => $e->getMessage()
                    ]);
                    continue;
                }
            }

            // Method 3: Last resort - upload to public/uploads
            try {
                $publicUploadPath = public_path("uploads/{$directory}");
                
                if (!File::exists($publicUploadPath)) {
                    File::makeDirectory($publicUploadPath, 0755, true);
                }
                
                $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                $fullPath = $publicUploadPath . '/' . $filename;
                
                if (move_uploaded_file($file->getPathname(), $fullPath)) {
                    $relativePath = "uploads/{$directory}/{$filename}";
                    
                    Log::info('HostingUploadService: Public upload success', [
                        'path' => $relativePath,
                        'full_path' => $fullPath
                    ]);
                    
                    return [
                        'success' => true,
                        'path' => $relativePath,
                        'method' => 'public_upload',
                        'full_path' => $fullPath,
                        'url' => asset($relativePath)
                    ];
                }
            } catch (\Exception $e) {
                Log::error('HostingUploadService: Public upload failed', [
                    'error' => $e->getMessage()
                ]);
            }

            Log::error('HostingUploadService: All upload methods failed');
            return [
                'success' => false,
                'error' => 'All upload methods failed',
                'method' => 'none'
            ];

        } catch (\Exception $e) {
            Log::error('HostingUploadService: Upload exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'method' => 'exception'
            ];
        }
    }

    /**
     * Upload multiple files
     */
    public static function uploadMultipleFiles(array $files, string $directory = 'products', string $disk = 'public'): array
    {
        $results = [];
        $successCount = 0;
        $failedCount = 0;

        foreach ($files as $index => $file) {
            $result = self::uploadFile($file, $directory, $disk);
            $results[] = $result;
            
            if ($result['success']) {
                $successCount++;
            } else {
                $failedCount++;
            }
        }

        Log::info('HostingUploadService: Multiple upload completed', [
            'total' => count($files),
            'success' => $successCount,
            'failed' => $failedCount
        ]);

        return [
            'success' => $failedCount === 0,
            'results' => $results,
            'success_count' => $successCount,
            'failed_count' => $failedCount
        ];
    }

    /**
     * Delete file dengan fallback
     */
    public static function deleteFile(?string $path, string $disk = 'public'): bool
    {
        if (empty($path)) {
            return true;
        }

        try {
            // Try Laravel Storage first
            if (Storage::disk($disk)->exists($path)) {
                return Storage::disk($disk)->delete($path);
            }

            // Try public path
            $publicPath = public_path($path);
            if (file_exists($publicPath)) {
                return unlink($publicPath);
            }

            // Try storage path
            $storagePath = storage_path("app/public/{$path}");
            if (file_exists($storagePath)) {
                return unlink($storagePath);
            }

            Log::warning('HostingUploadService: File not found for deletion', ['path' => $path]);
            return true; // Consider it deleted if not found

        } catch (\Exception $e) {
            Log::error('HostingUploadService: Delete failed', [
                'path' => $path,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Replace file (delete old, upload new)
     */
    public static function replaceFile(?string $oldPath, UploadedFile $newFile, string $directory = 'products', string $disk = 'public'): array
    {
        // Delete old file
        self::deleteFile($oldPath, $disk);

        // Upload new file
        return self::uploadFile($newFile, $directory, $disk);
    }

    /**
     * Check if file exists
     */
    public static function fileExists(string $path, string $disk = 'public'): bool
    {
        try {
            // Check Laravel Storage
            if (Storage::disk($disk)->exists($path)) {
                return true;
            }

            // Check public path
            if (file_exists(public_path($path))) {
                return true;
            }

            // Check storage path
            if (file_exists(storage_path("app/public/{$path}"))) {
                return true;
            }

            return false;
        } catch (\Exception $e) {
            Log::error('HostingUploadService: File exists check failed', [
                'path' => $path,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Get file URL dengan fallback
     */
    public static function getFileUrl(string $path, string $disk = 'public'): string
    {
        try {
            // Try Laravel Storage URL
            if (Storage::disk($disk)->exists($path)) {
                return Storage::disk($disk)->url($path);
            }

            // Try public path
            if (file_exists(public_path($path))) {
                return asset($path);
            }

            // Try storage path
            if (file_exists(storage_path("app/public/{$path}"))) {
                return asset("storage/{$path}");
            }

            // Return empty if not found
            return '';
        } catch (\Exception $e) {
            Log::error('HostingUploadService: Get URL failed', [
                'path' => $path,
                'error' => $e->getMessage()
            ]);
            return '';
        }
    }
}
