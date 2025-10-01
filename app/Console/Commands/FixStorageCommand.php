<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Artisan;

class FixStorageCommand extends Command
{
    protected $signature = 'storage:fix {--force : Force recreate symlink}';
    protected $description = 'Fix storage symlink and permissions for hosting';

    public function handle()
    {
        $this->info('🔧 Starting storage fix...');

        try {
            // Check current status
            $this->info('📋 Checking current storage status...');
            
            $storagePath = storage_path('app/public');
            $publicStoragePath = public_path('storage');
            
            $this->info("Storage path: {$storagePath}");
            $this->info("Public storage path: {$publicStoragePath}");

            // Check if storage/app/public exists
            if (!is_dir($storagePath)) {
                $this->error("❌ Storage directory does not exist: {$storagePath}");
                if ($this->confirm('Create storage directory?')) {
                    mkdir($storagePath, 0755, true);
                    $this->info("✅ Created storage directory");
                }
            }

            // Check if public/storage exists
            if (file_exists($publicStoragePath)) {
                if (is_link($publicStoragePath)) {
                    $target = readlink($publicStoragePath);
                    $this->info("🔗 Symlink exists: {$publicStoragePath} -> {$target}");
                    
                    if ($this->option('force') || $this->confirm('Recreate symlink?')) {
                        unlink($publicStoragePath);
                        $this->info("🗑️ Removed old symlink");
                    } else {
                        $this->info("⏭️ Skipping symlink recreation");
                    }
                } else {
                    $this->warn("⚠️ Public storage exists but is not a symlink");
                    if ($this->confirm('Remove and recreate as symlink?')) {
                        if (is_dir($publicStoragePath)) {
                            $this->call('storage:clear');
                        } else {
                            unlink($publicStoragePath);
                        }
                    } else {
                        $this->info("⏭️ Skipping public storage fix");
                    }
                }
            }

            // Create symlink
            if (!file_exists($publicStoragePath)) {
                $this->info("🔗 Creating storage symlink...");
                
                if (PHP_OS_FAMILY === 'Windows') {
                    // Windows: use junction or copy
                    if (class_exists('COM')) {
                        $this->info("🪟 Using Windows junction...");
                        $cmd = "mklink /J \"{$publicStoragePath}\" \"{$storagePath}\"";
                        exec($cmd, $output, $returnCode);
                        if ($returnCode === 0) {
                            $this->info("✅ Windows junction created");
                        } else {
                            $this->warn("⚠️ Windows junction failed, copying files...");
                            $this->copyDirectory($storagePath, $publicStoragePath);
                        }
                    } else {
                        $this->warn("⚠️ COM not available, copying files...");
                        $this->copyDirectory($storagePath, $publicStoragePath);
                    }
                } else {
                    // Unix/Linux: use symlink
                    $this->info("🐧 Using Unix symlink...");
                    if (symlink($storagePath, $publicStoragePath)) {
                        $this->info("✅ Symlink created successfully");
                    } else {
                        $this->error("❌ Failed to create symlink");
                        $this->warn("⚠️ Copying files as fallback...");
                        $this->copyDirectory($storagePath, $publicStoragePath);
                    }
                }
            }

            // Check products directory
            $productsPath = $publicStoragePath . '/products';
            if (!is_dir($productsPath)) {
                $this->info("📁 Creating products directory...");
                mkdir($productsPath, 0755, true);
                $this->info("✅ Products directory created");
            }

            // Set permissions
            $this->info("🔐 Setting permissions...");
            $this->setPermissions($publicStoragePath);

            // Test file access
            $this->info("🧪 Testing file access...");
            $this->testFileAccess();

            $this->info("🎉 Storage fix completed!");

        } catch (\Exception $e) {
            $this->error("❌ Storage fix failed: " . $e->getMessage());
            $this->error("Stack trace: " . $e->getTraceAsString());
            return 1;
        }

        return 0;
    }

    private function copyDirectory($source, $destination)
    {
        if (!is_dir($destination)) {
            mkdir($destination, 0755, true);
        }

        $dir = opendir($source);
        while (($file = readdir($dir)) !== false) {
            if ($file === '.' || $file === '..') continue;
            
            $sourcePath = $source . '/' . $file;
            $destPath = $destination . '/' . $file;
            
            if (is_dir($sourcePath)) {
                $this->copyDirectory($sourcePath, $destPath);
            } else {
                copy($sourcePath, $destPath);
            }
        }
        closedir($dir);
        
        $this->info("📋 Files copied from {$source} to {$destination}");
    }

    private function setPermissions($path)
    {
        if (is_dir($path)) {
            chmod($path, 0755);
            
            $files = scandir($path);
            foreach ($files as $file) {
                if ($file === '.' || $file === '..') continue;
                
                $filePath = $path . '/' . $file;
                if (is_dir($filePath)) {
                    $this->setPermissions($filePath);
                } else {
                    chmod($filePath, 0644);
                }
            }
        }
        
        $this->info("🔐 Permissions set for {$path}");
    }

    private function testFileAccess()
    {
        $testFile = 'test-' . time() . '.txt';
        $testContent = 'Storage test file created at ' . now();
        
        // Test write
        $writePath = public_path('storage/' . $testFile);
        if (file_put_contents($writePath, $testContent)) {
            $this->info("✅ Write test passed: {$testFile}");
            
            // Test read
            if (file_exists($writePath)) {
                $this->info("✅ Read test passed: {$testFile}");
                
                // Test URL access
                $url = asset('storage/' . $testFile);
                $this->info("🌐 Test URL: {$url}");
                
                // Cleanup
                unlink($writePath);
                $this->info("🧹 Test file cleaned up");
            } else {
                $this->warn("⚠️ Read test failed");
            }
        } else {
            $this->error("❌ Write test failed");
        }
    }
}
