<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        // Get first user as author
        $author = User::first();
        if (!$author) {
            $author = User::factory()->create([
                'name' => 'Admin',
                'email' => 'admin@example.com',
            ]);
        }

        // Get or create categories
        $categories = [
            ['name' => 'Teknologi', 'slug' => 'teknologi'],
            ['name' => 'Bisnis', 'slug' => 'bisnis'],
            ['name' => 'Kesehatan', 'slug' => 'kesehatan'],
            ['name' => 'Olahraga', 'slug' => 'olahraga'],
        ];

        foreach ($categories as $categoryData) {
            Category::firstOrCreate(
                ['slug' => $categoryData['slug']],
                $categoryData + ['description' => 'Kategori ' . $categoryData['name']]
            );
        }

        $techCategory = Category::where('slug', 'teknologi')->first();
        $businessCategory = Category::where('slug', 'bisnis')->first();
        $healthCategory = Category::where('slug', 'kesehatan')->first();
        $sportsCategory = Category::where('slug', 'olahraga')->first();

        // Sample blogs with meta_keywords
        $blogs = [
            [
                'title' => 'Cara Membuat Desain Banner yang Menarik dan Efektif',
                'slug' => 'cara-membuat-desain-banner-yang-menarik-dan-efektif',
                'excerpt' => 'Pelajari tips dan trik untuk membuat desain banner yang eye-catching dan efektif untuk bisnis Anda.',
                'content' => '<p>Banner adalah salah satu elemen penting dalam marketing visual. Dalam artikel ini, kita akan membahas berbagai teknik dan strategi untuk membuat banner yang tidak hanya menarik secara visual, tetapi juga efektif dalam menyampaikan pesan.</p><h2>Prinsip Dasar Desain Banner</h2><p>Sebelum mulai mendesain, penting untuk memahami prinsip-prinsip dasar seperti hierarki visual, kontras warna, dan tipografi yang tepat.</p>',
                'meta_keywords' => 'desain, banner, marketing, visual, bisnis, kreatif',
                'category_id' => $businessCategory->id,
                'author_id' => $author->id,
                'status' => 'published',
                'published_at' => Carbon::now()->subDays(1),
                'view_count' => 150,
            ],
            [
                'title' => 'Tips Kesehatan Mental di Era Digital',
                'slug' => 'tips-kesehatan-mental-di-era-digital',
                'excerpt' => 'Bagaimana menjaga kesehatan mental di tengah pesatnya perkembangan teknologi digital.',
                'content' => '<p>Era digital membawa banyak kemudahan, namun juga tantangan baru untuk kesehatan mental kita. Artikel ini membahas strategi praktis untuk menjaga keseimbangan hidup di dunia yang semakin terhubung.</p><h2>Dampak Teknologi pada Mental</h2><p>Penggunaan media sosial yang berlebihan dapat mempengaruhi mood dan self-esteem. Penting untuk mengenali tanda-tandanya.</p>',
                'meta_keywords' => 'kesehatan, mental, digital, teknologi, wellbeing, stress',
                'category_id' => $healthCategory->id,
                'author_id' => $author->id,
                'status' => 'published',
                'published_at' => Carbon::now()->subDays(2),
                'view_count' => 89,
            ],
            [
                'title' => 'Perkembangan AI dalam Industri Kreatif',
                'slug' => 'perkembangan-ai-dalam-industri-kreatif',
                'excerpt' => 'Eksplorasi bagaimana kecerdasan buatan mengubah landscape industri kreatif modern.',
                'content' => '<p>Artificial Intelligence (AI) telah merevolusi berbagai aspek kehidupan, termasuk industri kreatif. Dari desain grafis hingga penulisan konten, AI membuka peluang baru sekaligus tantangan.</p><h2>AI dalam Desain</h2><p>Tools AI seperti DALL-E dan Midjourney memungkinkan creator untuk menghasilkan visual yang menakjubkan dengan cepat.</p>',
                'meta_keywords' => 'AI, teknologi, kreatif, desain, inovasi, digital',
                'category_id' => $techCategory->id,
                'author_id' => $author->id,
                'status' => 'published',
                'published_at' => Carbon::now()->subDays(3),
                'view_count' => 234,
            ],
            [
                'title' => 'Strategi Marketing Digital untuk UMKM',
                'slug' => 'strategi-marketing-digital-untuk-umkm',
                'excerpt' => 'Panduan lengkap marketing digital yang efektif dan terjangkau untuk usaha kecil menengah.',
                'content' => '<p>UMKM perlu memanfaatkan digital marketing untuk berkompetisi di era modern. Artikel ini memberikan strategi praktis yang dapat diterapkan dengan budget terbatas.</p><h2>Social Media Marketing</h2><p>Platform seperti Instagram dan TikTok menjadi kunci sukses UMKM dalam menjangkau target audience.</p>',
                'meta_keywords' => 'marketing, digital, UMKM, bisnis, sosial media, strategi',
                'category_id' => $businessCategory->id,
                'author_id' => $author->id,
                'status' => 'published',
                'published_at' => Carbon::now()->subDays(4),
                'view_count' => 178,
            ],
            [
                'title' => 'Olahraga Ringan untuk Pekerja Kantoran',
                'slug' => 'olahraga-ringan-untuk-pekerja-kantoran',
                'excerpt' => 'Gerakan sederhana yang bisa dilakukan di kantor untuk menjaga kesehatan tubuh.',
                'content' => '<p>Pekerja kantoran sering mengalami masalah kesehatan akibat duduk terlalu lama. Artikel ini menyajikan solusi olahraga ringan yang praktis.</p><h2>Stretching di Meja Kerja</h2><p>Gerakan peregangan sederhana dapat membantu mengurangi ketegangan otot dan meningkatkan sirkulasi darah.</p>',
                'meta_keywords' => 'olahraga, kesehatan, kantor, pekerja, fitness, stretching',
                'category_id' => $sportsCategory->id,
                'author_id' => $author->id,
                'status' => 'published',
                'published_at' => Carbon::now()->subDays(5),
                'view_count' => 92,
            ],
        ];

        foreach ($blogs as $blogData) {
            Blog::firstOrCreate(
                ['slug' => $blogData['slug']],
                $blogData
            );
        }
    }
}