<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Ziggy Routes
    |--------------------------------------------------------------------------
    |
    | This file contains the configuration for Ziggy routes generation.
    | You can customize the output format and options here.
    |
    */

    'groups' => [
        // Dipakai HandleInertiaRequests untuk semua halaman di luar /admin:
        // semua rute KECUALI admin & internal. Mengecilkan data tiap halaman
        // (~30 KB -> beberapa KB) dan tidak membocorkan daftar rute admin.
        'public' => [
            '!admin.*',
            '!assets.*',
            '!sitemap.*',
            '!storage.*',
            '!robots.txt',
            '!midtrans.notification',
        ],
        'admin' => [
            'admin.*',
        ],
        'api' => [
            'api.*',
        ],
        'web' => [
            'home',
            'products.*',
            'categories.*',
            'cart.*',
            'checkout.*',
            'orders.*',
            'blog.*',
            'digital-products.*',
            'help.*',
            'about-us',
            'how-to-order',
            'shipping-info',
            'faqs',
            'privacy-policy',
            'promo.*',
            'liked-products.*',
            'rating.*',
            'transactions.*',
            'shipping.*',
            'payment.*',
            'account.*',
            'profile.*',
            'addresses.*',
            'settings.*',
            'verification.*',
            'password.*',
            'register',
            'login',
            'logout',
            'sitemap.*',
            'storage.*',
        ],
    ],

    'exclude' => [
        // Exclude any routes you don't want to be available in JavaScript
    ],

    'output' => [
        'format' => 'js',
        'file' => 'public/ziggy.js',
    ],

    'url' => env('APP_URL', 'http://localhost'),

    'port' => env('APP_PORT', null),

    'defaults' => [
        // Default parameters for routes
    ],
];
