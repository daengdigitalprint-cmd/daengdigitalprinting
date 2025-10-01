<?php

return [
    /*
    |--------------------------------------------------------------------------
    | WhatsApp Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi untuk integrasi WhatsApp
    |
    */

    'number' => env('WHATSAPP_NUMBER', '6281234567890'),
    
    'business_name' => env('WHATSAPP_BUSINESS_NAME', 'Daeng Digital Printing'),
    
    'message_template' => [
        'product_inquiry' => "Halo! Saya ingin membeli produk ini:\n\n*{product_name}*\nHarga: {price}\nJumlah: {quantity}\nTotal: {total}\n\nLink produk: {product_url}\n\nMohon informasi lebih lanjut untuk proses pembayaran. Terima kasih!",
        'order_inquiry' => "Halo! Saya ingin menanyakan tentang pesanan saya:\n\nOrder ID: {order_id}\nTotal: {total}\n\nMohon informasi status pesanan. Terima kasih!",
        'general_inquiry' => "Halo! Saya ingin bertanya tentang produk atau layanan Anda.\n\nTerima kasih!"
    ],
    
    'features' => [
        'product_inquiry' => true,
        'order_tracking' => true,
        'customer_support' => true,
    ]
]; 