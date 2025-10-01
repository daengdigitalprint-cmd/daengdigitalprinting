<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Banner;

class BannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Banner::create([
            'title' => 'CETAK SPANDUK & BANNER',
            'description' => 'Tersedia banner tipe untuk indoor atau outdoor, berbagai macam pilihan bahan.',
            'type' => 'main',
            'position' => 'left',
            'button_text' => 'Order Sekarang',
            'button_url' => '/products',
            'badge_text' => null,
            'badge_position' => 'top-right',
            'gradient_from' => 'blue-600',
            'gradient_to' => 'blue-700',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Banner::create([
            'title' => 'Custom Gantungan Kunci',
            'description' => 'Gantungan kunci custom dengan desain unik dan berkualitas tinggi.',
            'type' => 'small',
            'position' => 'left',
            'button_text' => 'Order Sekarang',
            'button_url' => '/products',
            'badge_text' => 'MERCHANDISE',
            'badge_position' => 'top-right',
            'gradient_from' => 'purple-500',
            'gradient_to' => 'purple-600',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        Banner::create([
            'title' => 'Cetak Buku / Majalah',
            'description' => 'Layanan cetak buku dan majalah dengan kualitas premium.',
            'type' => 'small',
            'position' => 'right',
            'button_text' => 'Order Sekarang',
            'button_url' => '/products',
            'badge_text' => 'PRINT BOOKLET',
            'badge_position' => 'top-left',
            'gradient_from' => 'green-500',
            'gradient_to' => 'green-600',
            'is_active' => true,
            'sort_order' => 3,
        ]);
    }
}
