<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class SyncStorageCommand extends Command
{
    protected $signature = 'storage:sync {--dry-run : Show what would be synced without doing it}';
    protected $description = 'Sync storage files from local to hosting';

    public function handle()
    {
        $this->info('🔄 Starting storage sync...');

        try {
            $localStoragePath = storage_path('app/public');
            $publicStoragePath = public_path('storage');

            if (!is_dir($localStoragePath)) {
                $this->error("❌ Local storage directory does not exist: {$localStoragePath}");
                return 1;
            }

            $this->info("📁 Local storage: {$localStoragePath}");
            $this->info("📁 Public storage: {$publicStoragePath}");

            // Scan local storage
            $localFiles = $this->scanDirectory($localStoragePath);
            $this->info("📋 Found " . count($localFiles) . " files in local storage");

            if ($this->option('dry-run')) {
                $this->info("🔍 DRY RUN - Files that would be synced:");
                foreach ($localFiles as $file) {
                    $this->line("  📄 {$file}");
                }
                return 0;
            }

            // Sync files
            $syncedCount = 0;
            $errorCount = 0;

            foreach ($localFiles as $file) {
                $localPath = $localStoragePath . '/' . $file;
                $publicPath = $publicStoragePath . '/' . $file;

                // Create directory if needed
                $publicDir = dirname($publicPath);
                if (!is_dir($publicDir)) {
                    mkdir($publicDir, 0755, true);
                }

                // Copy file
                if (copy($localPath, $publicPath)) {
                    $this->info("✅ Synced: {$file}");
                    $syncedCount++;
                } else {
                    $this->error("❌ Failed to sync: {$file}");
                    $errorCount++;
                }
            }

            // Set permissions
            $this->info("🔐 Setting permissions...");
            $this->setPermissions($publicStoragePath);

            $this->info("🎉 Storage sync completed!");
            $this->info("📊 Synced: {$syncedCount}, Errors: {$errorCount}");

        } catch (\Exception $e) {
            $this->error("❌ Storage sync failed: " . $e->getMessage());
            return 1;
        }

        return 0;
    }

    private function scanDirectory($path, $basePath = '')
    {
        $files = [];
        $items = scandir($path);

        foreach ($items as $item) {
            if ($item === '.' || $item === '..') continue;

            $fullPath = $path . '/' . $item;
            $relativePath = $basePath ? $basePath . '/' . $item : $item;

            if (is_dir($fullPath)) {
                $subFiles = $this->scanDirectory($fullPath, $relativePath);
                $files = array_merge($files, $subFiles);
            } else {
                $files[] = $relativePath;
            }
        }

        return $files;
    }

    private function setPermissions($path)
    {
        if (is_dir($path)) {
            chmod($path, 0755);
            
            $items = scandir($path);
            foreach ($items as $item) {
                if ($item === '.' || $item === '..') continue;
                
                $itemPath = $path . '/' . $item;
                if (is_dir($itemPath)) {
                    $this->setPermissions($itemPath);
                } else {
                    chmod($itemPath, 0644);
                }
            }
        }
    }
}
