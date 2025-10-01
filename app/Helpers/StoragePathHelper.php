<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\App;

class StoragePathHelper
{
    /**
     * Mendapatkan URL yang benar untuk file storage
     * Mengatasi masalah path di hosting yang tidak membaca public/storage
     */
    public static function getStorageUrl($path, $disk = 'public'): string
    {
        if (empty($path)) {
            return '';
        }

        // Jika di production/hosting, gunakan path langsung
        if (App::environment('production')) {
            return self::getProductionStorageUrl($path);
        }

        // Jika di local, gunakan asset helper biasa
        return asset('storage/' . $path);
    }

    /**
     * Mendapatkan URL storage untuk production/hosting
     */
    private static function getProductionStorageUrl($path): string
    {
        // Hapus 'public/' dari path jika ada
        $cleanPath = str_replace('public/', '', $path);
        
        // Gunakan APP_URL + /storage/ + path
        $baseUrl = config('app.url');
        return rtrim($baseUrl, '/') . '/storage/' . $cleanPath;
    }

    /**
     * Mendapatkan path file yang benar untuk storage
     */
    public static function getStoragePath($path, $disk = 'public'): string
    {
        if (empty($path)) {
            return '';
        }

        // Jika di production/hosting, gunakan path langsung
        if (App::environment('production')) {
            return self::getProductionStoragePath($path);
        }

        // Jika di local, gunakan path biasa
        return 'storage/' . $path;
    }

    /**
     * Mendapatkan path storage untuk production/hosting
     */
    private static function getProductionStoragePath($path): string
    {
        // Hapus 'public/' dari path jika ada
        return str_replace('public/', '', $path);
    }

    /**
     * Mendapatkan URL untuk multiple images
     */
    public static function getMultipleImagesUrls($images): array
    {
        if (empty($images) || !is_array($images)) {
            return [];
        }

        return array_map(function($image) {
            return self::getStorageUrl($image);
        }, $images);
    }

    /**
     * Mendapatkan URL untuk single image
     */
    public static function getImageUrl($image): string
    {
        return self::getStorageUrl($image);
    }

    /**
     * Mendapatkan URL untuk avatar
     */
    public static function getAvatarUrl($avatar): string
    {
        return self::getStorageUrl($avatar);
    }

    /**
     * Mendapatkan URL untuk banner
     */
    public static function getBannerUrl($banner): string
    {
        return self::getStorageUrl($banner);
    }

    /**
     * Mendapatkan URL untuk slider
     */
    public static function getSliderUrl($slider): string
    {
        return self::getStorageUrl($slider);
    }

    /**
     * Mendapatkan URL untuk blog image
     */
    public static function getBlogImageUrl($image): string
    {
        return self::getStorageUrl($image);
    }

    /**
     * Mendapatkan URL untuk category image
     */
    public static function getCategoryImageUrl($image): string
    {
        return self::getStorageUrl($image);
    }

    /**
     * Mendapatkan URL untuk digital product file
     */
    public static function getDigitalProductUrl($file): string
    {
        return self::getStorageUrl($file);
    }

    /**
     * Debug: cek path yang digunakan
     */
    public static function debugPath($path): array
    {
        return [
            'original_path' => $path,
            'environment' => App::environment(),
            'app_url' => config('app.url'),
            'storage_url' => self::getStorageUrl($path),
            'storage_path' => self::getStoragePath($path),
            'asset_url' => asset('storage/' . $path),
            'storage_exists' => Storage::disk('public')->exists($path),
            'public_exists' => file_exists(public_path('storage/' . $path)),
        ];
    }
}
