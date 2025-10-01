<?php

namespace App\Traits;

use App\Helpers\StoragePathHelper;

trait HasStoragePath
{
    /**
     * Get image URL dengan path yang benar
     */
    public function getImageUrlAttribute(): string
    {
        return StoragePathHelper::getStorageUrl($this->attributes['image'] ?? '');
    }

    /**
     * Get images URLs dengan path yang benar
     */
    public function getImagesUrlsAttribute(): array
    {
        $images = $this->attributes['images'] ?? [];
        
        if (is_string($images)) {
            $images = json_decode($images, true) ?: [];
        }
        
        return StoragePathHelper::getMultipleImagesUrls($images);
    }

    /**
     * Get avatar URL dengan path yang benar
     */
    public function getAvatarUrlAttribute(): string
    {
        return StoragePathHelper::getStorageUrl($this->attributes['avatar'] ?? '');
    }

    /**
     * Get banner URL dengan path yang benar
     */
    public function getBannerUrlAttribute(): string
    {
        return StoragePathHelper::getStorageUrl($this->attributes['banner'] ?? '');
    }

    /**
     * Get slider URL dengan path yang benar
     */
    public function getSliderUrlAttribute(): string
    {
        return StoragePathHelper::getStorageUrl($this->attributes['slider'] ?? '');
    }

    /**
     * Get blog image URL dengan path yang benar
     */
    public function getBlogImageUrlAttribute(): string
    {
        return StoragePathHelper::getStorageUrl($this->attributes['blog_image'] ?? '');
    }

    /**
     * Get category image URL dengan path yang benar
     */
    public function getCategoryImageUrlAttribute(): string
    {
        return StoragePathHelper::getStorageUrl($this->attributes['category_image'] ?? '');
    }

    /**
     * Get digital product file URL dengan path yang benar
     */
    public function getDigitalProductFileUrlAttribute(): string
    {
        return StoragePathHelper::getStorageUrl($this->attributes['digital_product_file'] ?? '');
    }

    /**
     * Get file info untuk debugging
     */
    public function getFileInfo(string $field = 'image'): array
    {
        $path = $this->attributes[$field] ?? '';
        return StoragePathHelper::debugPath($path);
    }

    /**
     * Check if file exists
     */
    public function hasFile(string $field = 'image'): bool
    {
        $path = $this->attributes[$field] ?? '';
        return !empty($path);
    }

    /**
     * Get file size
     */
    public function getFileSize(string $field = 'image'): ?int
    {
        $path = $this->attributes[$field] ?? '';
        if (empty($path)) {
            return null;
        }

        $cleanPath = str_replace('public/', '', $path);
        return \Storage::disk('public')->exists($cleanPath) ? \Storage::disk('public')->size($cleanPath) : null;
    }

    /**
     * Get formatted file size
     */
    public function getFormattedFileSize(string $field = 'image'): string
    {
        $size = $this->getFileSize($field);
        if ($size === null) {
            return 'N/A';
        }

        $units = ['B', 'KB', 'MB', 'GB'];
        $size = max($size, 0);
        $pow = floor(($size ? log($size) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        $size /= pow(1024, $pow);
        return round($size, 2) . ' ' . $units[$pow];
    }
}
