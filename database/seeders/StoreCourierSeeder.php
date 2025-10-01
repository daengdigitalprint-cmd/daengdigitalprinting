<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StoreCourier;

class StoreCourierSeeder extends Seeder
{
    public function run(): void
    {
        $couriers = [
            [
                'name' => 'Kurir Toko',
                'code' => 'store_courier',
                'description' => 'Pengiriman menggunakan kurir internal toko',
                'base_price' => 8000,
                'price_per_kg' => 2000,
                'min_weight' => 0.1,
                'max_weight' => 50,
                'estimated_days' => '1-2',
                'is_active' => true,
                'sort_order' => 1,
                'notes' => 'Pengiriman area tertentu dengan kurir internal'
            ],
            [
                'name' => 'Gosend',
                'code' => 'gosend',
                'description' => 'Pengiriman cepat dengan GoSend',
                'base_price' => 15000,
                'price_per_kg' => 3000,
                'min_weight' => 0.1,
                'max_weight' => 20,
                'estimated_days' => '1',
                'is_active' => true,
                'sort_order' => 2,
                'notes' => 'Pengiriman same day untuk area tertentu'
            ],
            [
                'name' => 'GrabExpress',
                'code' => 'grab_express',
                'description' => 'Pengiriman dengan GrabExpress',
                'base_price' => 12000,
                'price_per_kg' => 2500,
                'min_weight' => 0.1,
                'max_weight' => 25,
                'estimated_days' => '1-2',
                'is_active' => true,
                'sort_order' => 3,
                'notes' => 'Pengiriman cepat dengan GrabExpress'
            ],
            [
                'name' => 'Maxim',
                'code' => 'maxim',
                'description' => 'Pengiriman dengan Maxim',
                'base_price' => 10000,
                'price_per_kg' => 2000,
                'min_weight' => 0.1,
                'max_weight' => 30,
                'estimated_days' => '1-2',
                'is_active' => true,
                'sort_order' => 4,
                'notes' => 'Pengiriman ekonomis dengan Maxim'
            ]
        ];

        foreach ($couriers as $courier) {
            StoreCourier::updateOrCreate(
                ['code' => $courier['code']],
                $courier
            );
        }
    }
}
