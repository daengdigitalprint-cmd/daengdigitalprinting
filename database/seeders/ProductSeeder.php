<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Fashion', 'Elektronik', 'Kesehatan', 'Sport', 'Makanan'
        ];

        $products = [
            'Fashion' => [
                ['name' => 'Kaos Polos Pria', 'price' => 75000, 'stock' => 50, 'featured' => true],
                ['name' => 'Celana Jeans Wanita', 'price' => 120000, 'stock' => 30, 'featured' => false],
                ['name' => 'Jaket Hoodie', 'price' => 150000, 'stock' => 20, 'featured' => true],
                ['name' => 'Kemeja Batik', 'price' => 99000, 'stock' => 25, 'featured' => false],
            ],
            'Elektronik' => [
                ['name' => 'Smartphone Android', 'price' => 2500000, 'stock' => 15, 'featured' => true],
                ['name' => 'Laptop 14 inch', 'price' => 4500000, 'stock' => 10, 'featured' => true],
                ['name' => 'Headphone Bluetooth', 'price' => 350000, 'stock' => 40, 'featured' => false],
                ['name' => 'Smartwatch', 'price' => 800000, 'stock' => 18, 'featured' => false],
            ],
            'Kesehatan' => [
                ['name' => 'Vitamin C 1000mg', 'price' => 35000, 'stock' => 100, 'featured' => true],
                ['name' => 'Masker Medis', 'price' => 25000, 'stock' => 200, 'featured' => false],
                ['name' => 'Hand Sanitizer', 'price' => 15000, 'stock' => 80, 'featured' => false],
                ['name' => 'Obat Batuk', 'price' => 18000, 'stock' => 60, 'featured' => false],
            ],
            'Sport' => [
                ['name' => 'Bola Sepak', 'price' => 120000, 'stock' => 25, 'featured' => false],
                ['name' => 'Raket Badminton', 'price' => 95000, 'stock' => 30, 'featured' => false],
                ['name' => 'Sepatu Lari', 'price' => 300000, 'stock' => 20, 'featured' => true],
                ['name' => 'Matras Yoga', 'price' => 70000, 'stock' => 40, 'featured' => false],
            ],
            'Makanan' => [
                ['name' => 'Keripik Kentang', 'price' => 18000, 'stock' => 100, 'featured' => false],
                ['name' => 'Coklat Batang', 'price' => 12000, 'stock' => 80, 'featured' => false],
                ['name' => 'Susu UHT', 'price' => 9000, 'stock' => 60, 'featured' => false],
                ['name' => 'Biskuit Gandum', 'price' => 15000, 'stock' => 70, 'featured' => false],
            ],
        ];

        foreach ($categories as $catName) {
            $category = Category::where('name', $catName)->first();
            if (!$category) continue;
            foreach ($products[$catName] as $prod) {
                Product::create([
                    'name' => $prod['name'],
                    'slug' => Str::slug($prod['name']),
                    'description' => $prod['name'] . ' berkualitas',
                    'category_id' => $category->id,
                    'price' => $prod['price'],
                    'stock' => $prod['stock'],
                    'is_active' => true,
                    'is_featured' => $prod['featured'],
                    'image' => null,
                    'images' => [],
                    'product_details' => [],
                    'specifications' => [],
                ]);
            }
        }
    }
} 