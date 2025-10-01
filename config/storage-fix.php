<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Storage Path Fix Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi untuk mengatasi masalah path storage di hosting
    | yang tidak membaca public/storage dengan benar
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Environment Detection
    |--------------------------------------------------------------------------
    |
    | Deteksi environment untuk menentukan path yang digunakan
    |
    */
    'environment' => [
        'production' => [
            'use_public_storage' => false,
            'base_url' => env('APP_URL', 'https://daengdigitalprinting.com'),
            'storage_path' => 'storage',
        ],
        'local' => [
            'use_public_storage' => true,
            'base_url' => env('APP_URL', 'http://localhost'),
            'storage_path' => 'storage',
        ],
        'staging' => [
            'use_public_storage' => false,
            'base_url' => env('APP_URL', 'https://staging.daengdigitalprinting.com'),
            'storage_path' => 'storage',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Path Mappings
    |--------------------------------------------------------------------------
    |
    | Mapping path untuk berbagai jenis file
    |
    */
    'path_mappings' => [
        'products' => [
            'directory' => 'products',
            'allowed_extensions' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
            'max_size' => 2048, // KB
        ],
        'avatars' => [
            'directory' => 'avatars',
            'allowed_extensions' => ['jpg', 'jpeg', 'png', 'gif'],
            'max_size' => 1024, // KB
        ],
        'banners' => [
            'directory' => 'banners',
            'allowed_extensions' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
            'max_size' => 5120, // KB
        ],
        'sliders' => [
            'directory' => 'sliders',
            'allowed_extensions' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
            'max_size' => 5120, // KB
        ],
        'blog-images' => [
            'directory' => 'blog-images',
            'allowed_extensions' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
            'max_size' => 2048, // KB
        ],
        'categories' => [
            'directory' => 'categories',
            'allowed_extensions' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
            'max_size' => 1024, // KB
        ],
        'digital-products' => [
            'directory' => 'digital-products',
            'allowed_extensions' => ['pdf', 'doc', 'docx', 'zip', 'rar'],
            'max_size' => 10240, // KB
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | URL Generation Rules
    |--------------------------------------------------------------------------
    |
    | Aturan untuk generate URL yang benar
    |
    */
    'url_generation' => [
        'force_https' => env('FORCE_HTTPS', true),
        'remove_public_prefix' => true,
        'fallback_to_asset' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Debug Settings
    |--------------------------------------------------------------------------
    |
    | Pengaturan untuk debugging storage
    |
    */
    'debug' => [
        'enabled' => env('STORAGE_DEBUG', false),
        'log_paths' => true,
        'log_uploads' => true,
        'log_deletions' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Fallback Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi fallback jika storage utama gagal
    |
    */
    'fallback' => [
        'enabled' => true,
        'disk' => 'local',
        'directory' => 'fallback',
    ],

    /*
    |--------------------------------------------------------------------------
    | Cleanup Settings
    |--------------------------------------------------------------------------
    |
    | Pengaturan untuk cleanup file yang tidak terpakai
    |
    */
    'cleanup' => [
        'enabled' => env('STORAGE_CLEANUP', false),
        'orphaned_files' => true,
        'temp_files' => true,
        'max_age_days' => 30,
    ],
];
