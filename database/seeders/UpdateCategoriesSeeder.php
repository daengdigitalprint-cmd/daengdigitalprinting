<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class UpdateCategoriesSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing field templates first
        \App\Models\ProductFieldTemplate::query()->delete();
        
        // Clear existing categories
        Category::query()->delete();

        // Create new categories
        $categories = [
            [
                'name' => 'Fashion',
                'slug' => 'fashion',
                'description' => 'Pakaian, aksesoris, dan produk fashion lainnya',
                'is_active' => true,
            ],
            [
                'name' => 'Elektronik',
                'slug' => 'elektronik',
                'description' => 'Gadget, komputer, dan perangkat elektronik',
                'is_active' => true,
            ],
            [
                'name' => 'Kesehatan',
                'slug' => 'kesehatan',
                'description' => 'Obat-obatan, suplemen, dan produk kesehatan',
                'is_active' => true,
            ],
            [
                'name' => 'Sport',
                'slug' => 'sport',
                'description' => 'Perlengkapan olahraga dan fitness',
                'is_active' => true,
            ],
            [
                'name' => 'Makanan',
                'slug' => 'makanan',
                'description' => 'Makanan, minuman, dan produk kuliner',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
