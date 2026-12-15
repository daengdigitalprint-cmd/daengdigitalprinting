<?php

return [

    'name' => env('APP_NAME', 'Daeng Digital Printing'),

    'location' => 'Makassar',

    // Zona waktu untuk menampilkan tanggal ke pembeli (aplikasi menyimpan UTC)
    'timezone' => env('STORE_TIMEZONE', 'Asia/Makassar'),

    // Info penjual di halaman produk. Jangan isi rating/waktu respons tetap:
    // angka yang tidak berasal dari data nyata menyesatkan pembeli.
    'seller' => [
        'name' => env('APP_NAME', 'Daeng Digital Printing'),
        'location' => 'Makassar',
    ],

    'contact' => [
        'whatsapp' => env('WHATSAPP_NUMBER', '+62 812-3456-7890'),
        'email' => 'support@daengdigitalprinting.com',
        'phone' => '021-1234-5678',
        'hours' => 'Senin - Jumat: 08:00 - 17:00 WITA',
        'address' => 'Makassar, Sulawesi Selatan',
    ],

];
