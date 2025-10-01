<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\FlashSale;
use App\Models\Product;

class FlashSaleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil beberapa produk untuk dijadikan flash sale
        $products = Product::take(4)->get();
        
        if ($products->count() >= 4) {
            $flashSales = [
                [
                    'product_id' => $products[0]->id,
                    'discount_price' => 393000, // Harga diskon untuk LEGO
                    'start_at' => now(),
                    'end_at' => now()->addDays(7),
                    'is_active' => true,
                ],
                [
                    'product_id' => $products[1]->id,
                    'discount_price' => 11129000, // Harga diskon untuk iPhone
                    'start_at' => now(),
                    'end_at' => now()->addDays(5),
                    'is_active' => true,
                ],
                [
                    'product_id' => $products[2]->id,
                    'discount_price' => 5499000, // Harga diskon untuk Hair Straightener
                    'start_at' => now(),
                    'end_at' => now()->addDays(3),
                    'is_active' => true,
                ],
                [
                    'product_id' => $products[3]->id,
                    'discount_price' => 26500, // Harga diskon untuk Deodorant
                    'start_at' => now(),
                    'end_at' => now()->addDays(2),
                    'is_active' => true,
                ],
            ];

            foreach ($flashSales as $flashSale) {
                FlashSale::create($flashSale);
            }
        }
    }
} 