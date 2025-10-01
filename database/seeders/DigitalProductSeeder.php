<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class DigitalProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get or create a category for digital products
        $digitalCategory = Category::firstOrCreate(
            ['name' => 'Produk Digital'],
            [
                'slug' => 'produk-digital',
                'description' => 'Kategori untuk produk digital seperti ebook, template, dan file digital lainnya',
                'is_active' => true,
                'is_popular' => true,
            ]
        );

        $digitalProducts = [
            [
                'name' => 'Template Website Portfolio',
                'description' => 'Template website portfolio profesional yang responsive dan modern. Cocok untuk freelancer, designer, dan developer.',
                'price' => 150000,
                'original_price' => 200000,
                'digital_file_name' => 'template-portfolio.zip',
                'digital_file_size' => '2.5 MB',
                'digital_instructions' => "1. Extract file ZIP yang didownload\n2. Buka folder template\n3. Edit file index.html sesuai kebutuhan\n4. Upload ke hosting Anda",
                'digital_download_limit' => 3,
                'is_featured' => true,
                'product_details' => [
                    'format' => 'HTML/CSS/JS',
                    'responsive' => 'Ya',
                    'browser_support' => 'Chrome, Firefox, Safari, Edge',
                    'framework' => 'Bootstrap 5',
                ],
                'specifications' => [
                    'pages' => '5 halaman',
                    'components' => 'Navbar, Hero, About, Portfolio, Contact',
                    'icons' => 'Font Awesome',
                    'images' => 'Termasuk',
                ],
            ],
            [
                'name' => 'Ebook Panduan Laravel untuk Pemula',
                'description' => 'Ebook lengkap yang membahas dasar-dasar Laravel dari nol hingga mahir. Dilengkapi dengan contoh praktis dan studi kasus.',
                'price' => 75000,
                'original_price' => 100000,
                'digital_file_name' => 'ebook-laravel-pemula.pdf',
                'digital_file_size' => '15.2 MB',
                'digital_instructions' => "1. Download file PDF\n2. Buka dengan Adobe Reader atau aplikasi PDF lainnya\n3. Pelajari materi secara berurutan\n4. Praktikkan contoh yang diberikan",
                'digital_download_limit' => 5,
                'is_featured' => true,
                'product_details' => [
                    'format' => 'PDF',
                    'pages' => '250 halaman',
                    'language' => 'Bahasa Indonesia',
                    'level' => 'Pemula hingga Menengah',
                ],
                'specifications' => [
                    'chapters' => '12 bab',
                    'examples' => '50+ contoh kode',
                    'exercises' => '20 latihan',
                    'resources' => 'Link download source code',
                ],
            ],
            [
                'name' => 'Template Admin Dashboard',
                'description' => 'Template admin dashboard yang elegan dan modern. Dilengkapi dengan komponen UI yang lengkap dan dokumentasi yang detail.',
                'price' => 250000,
                'original_price' => 300000,
                'digital_file_name' => 'admin-dashboard-template.zip',
                'digital_file_size' => '8.7 MB',
                'digital_instructions' => "1. Extract file ZIP\n2. Install dependencies dengan npm install\n3. Jalankan npm run dev untuk development\n4. Customize sesuai kebutuhan",
                'digital_download_limit' => 2,
                'is_featured' => false,
                'product_details' => [
                    'framework' => 'Vue.js 3',
                    'ui_library' => 'Tailwind CSS',
                    'charts' => 'Chart.js',
                    'icons' => 'Heroicons',
                ],
                'specifications' => [
                    'pages' => '15 halaman',
                    'components' => 'Dashboard, Users, Products, Analytics',
                    'responsive' => 'Mobile-first',
                    'dark_mode' => 'Tersedia',
                ],
            ],
            [
                'name' => 'Kumpulan Icon Set Premium',
                'description' => 'Kumpulan 1000+ icon premium dalam format SVG dan PNG. Cocok untuk website, aplikasi mobile, dan desain grafis.',
                'price' => 50000,
                'original_price' => 75000,
                'digital_file_name' => 'premium-icon-set.zip',
                'digital_file_size' => '45.3 MB',
                'digital_instructions' => "1. Extract file ZIP\n2. Pilih format yang diinginkan (SVG/PNG)\n3. Pilih ukuran yang sesuai\n4. Download dan gunakan dalam proyek Anda",
                'digital_download_limit' => 10,
                'is_featured' => false,
                'product_details' => [
                    'total_icons' => '1000+',
                    'formats' => 'SVG, PNG',
                    'sizes' => '16px, 24px, 32px, 48px, 64px',
                    'categories' => 'Business, Technology, Social, Nature',
                ],
                'specifications' => [
                    'style' => 'Outline & Filled',
                    'color' => 'Monochrome',
                    'license' => 'Commercial Use',
                    'updates' => 'Free updates for 1 year',
                ],
            ],
            [
                'name' => 'Video Tutorial JavaScript Modern',
                'description' => 'Video tutorial lengkap tentang JavaScript modern termasuk ES6+, async/await, dan best practices. Durasi 8 jam dengan quality HD.',
                'price' => 120000,
                'original_price' => 150000,
                'digital_file_name' => 'javascript-modern-tutorial.mp4',
                'digital_file_size' => '2.1 GB',
                'digital_instructions' => "1. Download file video\n2. Buka dengan VLC atau media player lainnya\n3. Tonton secara berurutan\n4. Praktikkan setiap konsep yang diajarkan",
                'digital_download_limit' => 3,
                'is_featured' => true,
                'product_details' => [
                    'duration' => '8 jam',
                    'quality' => 'HD 1080p',
                    'language' => 'Bahasa Indonesia',
                    'level' => 'Intermediate to Advanced',
                ],
                'specifications' => [
                    'chapters' => '25 episode',
                    'exercises' => '30+ latihan',
                    'projects' => '5 proyek real-world',
                    'certificate' => 'Sertifikat penyelesaian',
                ],
            ],
        ];

        foreach ($digitalProducts as $productData) {
            $productDetails = $productData['product_details'];
            $specifications = $productData['specifications'];
            unset($productData['product_details'], $productData['specifications']);

            Product::create([
                ...$productData,
                'category_id' => $digitalCategory->id,
                'is_digital' => true,
                'stock' => 999999, // Unlimited for digital products
                'is_active' => true,
                'product_details' => $productDetails,
                'specifications' => $specifications,
            ]);
        }

        $this->command->info('Digital products seeded successfully!');
    }
}
