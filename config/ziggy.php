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
