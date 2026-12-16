<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Midtrans Configuration
    |--------------------------------------------------------------------------
    */

    'merchant_id' => env('MIDTRANS_MERCHANT_ID', ''),
    'client_key' => env('MIDTRANS_CLIENT_KEY', ''),
    'server_key' => env('MIDTRANS_SERVER_KEY', ''),

    'is_production' => filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN),
    'is_sanitized' => env('MIDTRANS_IS_SANITIZED', true),
    'is_3ds' => env('MIDTRANS_IS_3DS', true),

    // Mode uji coba: izinkan kunci sandbox dipakai di situs live (APP_ENV=production).
    // Hanya untuk pengujian oleh pemilik toko; checkout menampilkan label
    // "MODE UJI COBA" selama aktif. Tidak berpengaruh bila is_production = true.
    'sandbox_on_live' => filter_var(env('MIDTRANS_SANDBOX_ON_LIVE', false), FILTER_VALIDATE_BOOLEAN),

    // Metode pembayaran Midtrans yang ditawarkan ke pembeli (diatur di
    // Admin > Pengaturan > Pembayaran). Pilihan: qris, bca_va, echannel
    // (Mandiri), bni_va, bri_va. Dipisah koma.
    'enabled_channels' => env('MIDTRANS_ENABLED_CHANNELS', 'qris,bca_va,echannel,bni_va,bri_va'),

    // Snap URLs
    'snap_url' => filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN)
        ? 'https://app.midtrans.com/snap/snap.js'
        : 'https://app.sandbox.midtrans.com/snap/snap.js',

    'api_url' => filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN)
        ? 'https://app.midtrans.com/snap/v1/transactions'
        : 'https://app.sandbox.midtrans.com/snap/v1/transactions',
];
