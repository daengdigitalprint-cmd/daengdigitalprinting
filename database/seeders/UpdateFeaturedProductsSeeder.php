<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class UpdateFeaturedProductsSeeder extends Seeder
{
    public function run(): void
    {
        // Buat kategori baru jika belum ada
        $categories = [
            'Banner' => [
                ['name' => 'Banner Vinyl 3x1m', 'price' => 150000, 'stock' => 50, 'featured' => true],
                ['name' => 'Banner Flexy 2x1m', 'price' => 120000, 'stock' => 30, 'featured' => true],
                ['name' => 'Banner Backdrop 3x2m', 'price' => 250000, 'stock' => 20, 'featured' => false],
            ],
            'Sticker' => [
                ['name' => 'Sticker Vinyl Outdoor', 'price' => 25000, 'stock' => 100, 'featured' => true],
                ['name' => 'Sticker Vinyl Indoor', 'price' => 20000, 'stock' => 80, 'featured' => true],
                ['name' => 'Sticker Transparan', 'price' => 30000, 'stock' => 60, 'featured' => false],
                ['name' => 'Sticker Reflektif', 'price' => 45000, 'stock' => 40, 'featured' => false],
            ],
            'Brosur' => [
                ['name' => 'Brosur A4 Full Color', 'price' => 1500, 'stock' => 500, 'featured' => true],
                ['name' => 'Brosur A5 Full Color', 'price' => 1000, 'stock' => 400, 'featured' => false],
                ['name' => 'Brosur A4 Black White', 'price' => 800, 'stock' => 300, 'featured' => false],
            ],
            'Kalender' => [
                ['name' => 'Kalender Dinding A3', 'price' => 25000, 'stock' => 100, 'featured' => true],
                ['name' => 'Kalender Meja A4', 'price' => 15000, 'stock' => 80, 'featured' => false],
                ['name' => 'Kalender Saku A5', 'price' => 8000, 'stock' => 120, 'featured' => false],
            ],
            'X-Banner' => [
                ['name' => 'X-Banner 60x160cm', 'price' => 80000, 'stock' => 25, 'featured' => true],
                ['name' => 'X-Banner 80x200cm', 'price' => 120000, 'stock' => 20, 'featured' => false],
                ['name' => 'X-Banner 100x200cm', 'price' => 150000, 'stock' => 15, 'featured' => false],
            ],
        ];

        foreach ($categories as $categoryName => $products) {
            // Buat atau ambil kategori
            $category = Category::firstOrCreate(
                ['name' => $categoryName],
                [
                    'slug' => \Illuminate\Support\Str::slug($categoryName),
                    'description' => 'Produk ' . $categoryName . ' berkualitas tinggi',
                    'is_active' => true,
                ]
            );

            // Buat produk untuk setiap kategori
            foreach ($products as $productData) {
                $product = Product::firstOrCreate(
                    ['name' => $productData['name']],
                    [
                        'slug' => \Illuminate\Support\Str::slug($productData['name']),
                        'description' => $productData['name'] . ' - Produk berkualitas dengan hasil cetak yang tajam dan tahan lama',
                        'category_id' => $category->id,
                        'price' => $productData['price'],
                        'stock' => $productData['stock'],
                        'is_active' => true,
                        'is_featured' => $productData['featured'],
                        'image' => null,
                        'images' => [],
                        'product_details' => [],
                        'specifications' => [],
                    ]
                );

                // Update featured status jika produk sudah ada
                if ($product->exists) {
                    $product->update(['is_featured' => $productData['featured']]);
                }

                $this->command->info("Product: {$productData['name']} - Featured: " . ($productData['featured'] ? 'Yes' : 'No'));
            }
        }

        $this->command->info('All products and categories created/updated successfully!');
        
        // Tampilkan statistik
        $totalProducts = Product::count();
        $featuredProducts = Product::where('is_featured', true)->count();
        $activeProducts = Product::where('is_active', true)->count();
        
        $this->command->info("Total Products: {$totalProducts}");
        $this->command->info("Featured Products: {$featuredProducts}");
        $this->command->info("Active Products: {$activeProducts}");
    }
}
