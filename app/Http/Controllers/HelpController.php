<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class HelpController extends Controller
{
    public function index()
    {
        $helpCategories = [
            [
                'id' => 'shopping',
                'title' => 'Cara Berbelanja',
                'icon' => 'shopping-bag',
                'items' => [
                    [
                        'id' => 'how-to-order',
                        'title' => 'Cara Memesan Produk',
                        'description' => 'Panduan lengkap cara memesan produk di Daeng Digital Printing'
                    ],
                    [
                        'id' => 'payment-methods',
                        'title' => 'Metode Pembayaran',
                        'description' => 'Berbagai metode pembayaran yang tersedia'
                    ],
                    [
                        'id' => 'shipping-info',
                        'title' => 'Informasi Pengiriman',
                        'description' => 'Informasi tentang pengiriman dan estimasi waktu'
                    ]
                ]
            ],
            [
                'id' => 'account',
                'title' => 'Akun & Keamanan',
                'icon' => 'user',
                'items' => [
                    [
                        'id' => 'account-management',
                        'title' => 'Kelola Akun',
                        'description' => 'Cara mengelola profil dan pengaturan akun'
                    ],
                    [
                        'id' => 'password-reset',
                        'title' => 'Lupa Password',
                        'description' => 'Cara reset password jika lupa'
                    ],
                    [
                        'id' => 'security',
                        'title' => 'Keamanan Akun',
                        'description' => 'Tips menjaga keamanan akun Anda'
                    ]
                ]
            ],
            [
                'id' => 'orders',
                'title' => 'Pesanan & Pengiriman',
                'icon' => 'package',
                'items' => [
                    [
                        'id' => 'track-order',
                        'title' => 'Lacak Pesanan',
                        'description' => 'Cara melacak status pesanan Anda'
                    ],
                    [
                        'id' => 'order-status',
                        'title' => 'Status Pesanan',
                        'description' => 'Penjelasan berbagai status pesanan'
                    ],
                    [
                        'id' => 'return-refund',
                        'title' => 'Retur & Refund',
                        'description' => 'Kebijakan retur dan refund produk'
                    ]
                ]
            ],
            [
                'id' => 'contact',
                'title' => 'Hubungi Kami',
                'icon' => 'phone',
                'items' => [
                    [
                        'id' => 'customer-service',
                        'title' => 'Layanan Pelanggan',
                        'description' => 'Hubungi tim customer service kami'
                    ],
                    [
                        'id' => 'whatsapp',
                        'title' => 'WhatsApp Support',
                        'description' => 'Chat langsung via WhatsApp'
                    ],
                    [
                        'id' => 'email-support',
                        'title' => 'Email Support',
                        'description' => 'Kirim email ke tim support'
                    ]
                ]
            ]
        ];

        $contactInfo = [
            'whatsapp' => '+62 812-3456-7890',
            'email' => 'support@Daeng Digital Printing.com',
            'phone' => '021-1234-5678',
            'hours' => 'Senin - Jumat: 08:00 - 17:00 WIB',
            'address' => 'Jl. Daeng Digital Printing No. 123, Jakarta Pusat'
        ];

        return Inertia::render('Help/Index', [
            'helpCategories' => $helpCategories,
            'contactInfo' => $contactInfo
        ]);
    }
}
