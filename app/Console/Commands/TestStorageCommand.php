<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use App\Helpers\StoragePathHelper;
use App\Services\FileUploadService;

class TestStorageCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'storage:test {--path=} {--upload=} {--debug}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test storage configuration and path handling';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Testing Storage Configuration...');
        $this->newLine();

        // Test basic storage configuration
        $this->testBasicStorage();
        $this->newLine();

        // Test path handling
        $this->testPathHandling();
        $this->newLine();

        // Test specific path if provided
        if ($path = $this->option('path')) {
            $this->testSpecificPath($path);
            $this->newLine();
        }

        // Test upload if file provided
        if ($upload = $this->option('upload')) {
            $this->testFileUpload($upload);
            $this->newLine();
        }

        // Debug mode
        if ($this->option('debug')) {
            $this->debugStorage();
        }

        $this->info('✅ Storage test completed!');
    }

    /**
     * Test basic storage configuration
     */
    private function testBasicStorage()
    {
        $this->info('📁 Basic Storage Configuration:');
        
        $config = [
            'default_disk' => config('filesystems.default'),
            'public_disk_url' => config('filesystems.disks.public.url'),
            'app_url' => config('app.url'),
            'environment' => app()->environment(),
            'storage_path' => storage_path(),
            'public_path' => public_path(),
        ];

        foreach ($config as $key => $value) {
            $this->line("  {$key}: {$value}");
        }

        // Test disk access
        $this->newLine();
        $this->info('🔧 Disk Access Test:');
        
        try {
            $publicDisk = Storage::disk('public');
            $this->line("  Public disk accessible: ✅");
            $this->line("  Public disk root: " . $publicDisk->path(''));
        } catch (\Exception $e) {
            $this->error("  Public disk error: " . $e->getMessage());
        }
    }

    /**
     * Test path handling
     */
    private function testPathHandling()
    {
        $this->info('🛤️ Path Handling Test:');
        
        $testPaths = [
            'products/test-image.jpg',
            'public/products/test-image.jpg',
            'avatars/user-avatar.png',
            'public/avatars/user-avatar.png',
        ];

        foreach ($testPaths as $path) {
            $url = StoragePathHelper::getStorageUrl($path);
            $cleanPath = StoragePathHelper::getStoragePath($path);
            
            $this->line("  Original: {$path}");
            $this->line("  Clean Path: {$cleanPath}");
            $this->line("  Generated URL: {$url}");
            $this->line("  ---");
        }
    }

    /**
     * Test specific path
     */
    private function testSpecificPath($path)
    {
        $this->info("🎯 Testing Specific Path: {$path}");
        
        $debug = StoragePathHelper::debugPath($path);
        
        foreach ($debug as $key => $value) {
            if (is_bool($value)) {
                $value = $value ? '✅ true' : '❌ false';
            }
            $this->line("  {$key}: {$value}");
        }
    }

    /**
     * Test file upload
     */
    private function testFileUpload($filePath)
    {
        $this->info("📤 Testing File Upload: {$filePath}");
        
        if (!file_exists($filePath)) {
            $this->error("  File not found: {$filePath}");
            return;
        }

        // Create a mock UploadedFile
        $uploadedFile = new \Illuminate\Http\UploadedFile(
            $filePath,
            basename($filePath),
            mime_content_type($filePath),
            null,
            true
        );

        $result = FileUploadService::uploadFile($uploadedFile, 'test-uploads');
        
        if ($result['success']) {
            $this->info("  Upload successful!");
            $this->line("  Stored path: {$result['path']}");
            $this->line("  Generated URL: {$result['url']}");
            
            // Test file info
            $fileInfo = FileUploadService::getFileInfo($result['path']);
            $this->line("  File exists: " . ($fileInfo['exists'] ? '✅' : '❌'));
            $this->line("  File size: {$fileInfo['size_formatted']}");
            
            // Clean up test file
            FileUploadService::deleteFile($result['path']);
            $this->line("  Test file cleaned up");
        } else {
            $this->error("  Upload failed: {$result['error']}");
        }
    }

    /**
     * Debug storage in detail
     */
    private function debugStorage()
    {
        $this->info('🐛 Detailed Storage Debug:');
        
        // Check symlink
        $this->newLine();
        $this->info('🔗 Symlink Check:');
        
        $storageLink = public_path('storage');
        $storageTarget = storage_path('app/public');
        
        if (is_link($storageLink)) {
            $this->line("  Storage symlink exists: ✅");
            $this->line("  Symlink target: " . readlink($storageLink));
            $this->line("  Expected target: {$storageTarget}");
            $this->line("  Target exists: " . (is_dir($storageTarget) ? '✅' : '❌'));
        } else {
            $this->error("  Storage symlink missing: ❌");
        }

        // Check directories
        $this->newLine();
        $this->info('📂 Directory Check:');
        
        $directories = [
            'storage/app/public' => storage_path('app/public'),
            'storage/app/public/products' => storage_path('app/public/products'),
            'public/storage' => public_path('storage'),
            'public/storage/products' => public_path('storage/products'),
        ];

        foreach ($directories as $name => $path) {
            $exists = is_dir($path);
            $writable = is_writable($path);
            $this->line("  {$name}: " . ($exists ? '✅' : '❌') . " " . ($writable ? '(writable)' : '(not writable)'));
        }

        // Check file permissions
        $this->newLine();
        $this->info('🔐 Permission Check:');
        
        $testFile = storage_path('app/public/test-permission.txt');
        try {
            file_put_contents($testFile, 'test');
            $this->line("  Write test: ✅");
            unlink($testFile);
            $this->line("  Delete test: ✅");
        } catch (\Exception $e) {
            $this->error("  Permission test failed: " . $e->getMessage());
        }
    }
}
