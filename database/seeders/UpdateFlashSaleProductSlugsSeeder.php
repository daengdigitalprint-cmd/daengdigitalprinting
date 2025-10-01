<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\FlashSale;
use App\Models\Product;
use Illuminate\Support\Str;

class UpdateFlashSaleProductSlugsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Update products that don't have slugs
        $products = Product::whereNull('slug')->get();
        
        foreach ($products as $product) {
            $product->update(['slug' => Str::slug($product->name) . '-' . $product->id]);
        }
        
        $this->command->info('Updated ' . $products->count() . ' products with slugs');
        
        // Check flash sale products
        $flashSales = FlashSale::with('product')->get();
        
        foreach ($flashSales as $flashSale) {
            if ($flashSale->product && !$flashSale->product->slug) {
                $flashSale->product->update(['slug' => Str::slug($flashSale->product->name) . '-' . $flashSale->product->id]);
                $this->command->info('Updated slug for product: ' . $flashSale->product->name);
            }
        }
    }
} 