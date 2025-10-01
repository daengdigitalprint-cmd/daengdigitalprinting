<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Str;

class UpdateProductSlugsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = Product::whereNull('slug')->get();
        
        foreach ($products as $product) {
            $product->update(['slug' => Str::slug($product->name) . '-' . $product->id]);
        }
        
        $this->command->info('Updated ' . $products->count() . ' products with slugs');
    }
} 