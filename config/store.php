<?php

return [

    'name' => env('APP_NAME', 'Daeng Digital Printing'),

    'location' => 'Makassar',

    // Zona waktu untuk menampilkan tanggal ke pembeli (aplikasi menyimpan UTC)
    'timezone' => env('STORE_TIMEZONE', 'Asia/Makassar'),

    // Batas waktu (jam) pesanan belum dibayar sebelum dibatalkan otomatis
    // oleh perintah orders:expire-unpaid (stok dikembalikan).
    'unpaid_order_hours' => [
        'bank_transfer' => (int) env('UNPAID_ORDER_HOURS_TRANSFER', 24),
        'midtrans' => (int) env('UNPAID_ORDER_HOURS_MIDTRANS', 48),
    ],

    // Info penjual di halaman produk. Jangan isi rating/waktu respons tetap:
    // angka yang tidak berasal dari data nyata menyesatkan pembeli.
    'seller' => [
        'name' => env('APP_NAME', 'Daeng Digital Printing'),
        'location' => 'Makassar',
    ],

    // Kontak toko untuk pembeli. Kosongkan (null) bila belum ada: kontak
    // kosong atau nomor contoh tidak ditampilkan di halaman mana pun.
    'contact' => [
        // Nomor yang sebelumnya tertulis langsung di tombol chat melayang
        // (StoreLayout.vue) dipakai bila WHATSAPP_NUMBER belum diisi.
        'whatsapp' => env('WHATSAPP_NUMBER', '6285159205506'),
        'email' => env('STORE_EMAIL', 'support@daengdigitalprinting.com'),
        'phone' => env('STORE_PHONE'),
        'hours' => env('STORE_HOURS', 'Senin - Jumat: 08:00 - 17:00 WITA'),
        'address' => env('STORE_ADDRESS', 'Makassar, Sulawesi Selatan'),
    ],

    // Nomor contoh dari template; dianggap belum diisi.
    // Ambil sendiri di toko: hanya ditawarkan untuk alamat di kota toko
    'pickup' => [
        'enabled' => (bool) env('STORE_PICKUP', true),
        'city' => env('STORE_PICKUP_CITY', 'Makassar'),
    ],

    'placeholder_numbers' => ['6281234567890', '62812345678901', '628123456789', '02112345678'],

    // Nomor rekening contoh dari BankAccountSeeder; tidak ditampilkan ke
    // pembeli. Isi rekening asli lewat Admin > Rekening Bank.
    // Nomor rekening contoh dari BankAccountSeeder (template): tidak pernah ditawarkan ke pembeli
    'placeholder_bank_accounts' => ['1234567890', '0987654321', '1122334455', '5566778899'],

];
