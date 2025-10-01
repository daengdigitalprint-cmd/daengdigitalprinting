<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Slider;

class SliderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sliders = [
            [
                'title' => 'Nikmatin diskon pengguna baru',
                'description' => 'Dapatkan diskon khusus untuk pengguna baru',
                'button_text' => 'Belanja Sekarang',
                'button_url' => '/products',
                'image' => 'https://picsum.photos/1200/400?random=1',
                'background_color' => '#f59e0b',
                'text_color' => '#ffffff',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Flash Sale Spesial',
                'description' => 'Berbagai produk dengan harga terbaik',
                'button_text' => 'Lihat Promo',
                'button_url' => '/promo',
                'image' => 'https://picsum.photos/1200/400?random=2',
                'background_color' => '#ef4444',
                'text_color' => '#ffffff',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Gratis Ongkir',
                'description' => 'Gratis ongkir untuk pembelian minimal Rp 100.000',
                'button_text' => 'Mulai Belanja',
                'button_url' => '/products',
                'image' => 'https://picsum.photos/1200/400?random=3',
                'background_color' => '#10b981',
                'text_color' => '#ffffff',
                'order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($sliders as $slider) {
            Slider::create($slider);
        }

        $this->command->info('Slider default berhasil ditambahkan!');
    }
} 