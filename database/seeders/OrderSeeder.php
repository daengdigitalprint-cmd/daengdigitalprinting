<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Product;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $products = Product::all();

        if ($users->isEmpty() || $products->isEmpty()) {
            return;
        }

        $orders = [
            [
                'user_id' => $users->first()->id,
                'order_number' => 'ORD-001',
                'total_amount' => 1250000,
                'status' => 'pending',
                'payment_method' => 'Bank Transfer',
                'shipping_address' => 'Jl. Sudirman No. 123, Jakarta Pusat',
                'shipping_city' => 'Jakarta Pusat',
                'shipping_postal_code' => '12190',
                'shipping_phone' => '081234567890',
                'notes' => 'Tolong dibungkus dengan rapi',
                'items' => [
                    [
                        'product_id' => $products->first()->id,
                        'quantity' => 1,
                        'price' => 1250000,
                    ]
                ]
            ],
            [
                'user_id' => $users->first()->id,
                'order_number' => 'ORD-002',
                'total_amount' => 890000,
                'status' => 'completed',
                'payment_method' => 'Credit Card',
                'shipping_address' => 'Jl. Thamrin No. 45, Jakarta Pusat',
                'shipping_city' => 'Jakarta Pusat',
                'shipping_postal_code' => '10350',
                'shipping_phone' => '081234567891',
                'notes' => null,
                'items' => [
                    [
                        'product_id' => $products->skip(1)->first()->id,
                        'quantity' => 1,
                        'price' => 890000,
                    ]
                ]
            ],
            [
                'user_id' => $users->first()->id,
                'order_number' => 'ORD-003',
                'total_amount' => 2100000,
                'status' => 'processing',
                'payment_method' => 'E-Wallet',
                'shipping_address' => 'Jl. Gatot Subroto No. 67, Jakarta Selatan',
                'shipping_city' => 'Jakarta Selatan',
                'shipping_postal_code' => '12930',
                'shipping_phone' => '081234567892',
                'notes' => 'Kirim pada pagi hari',
                'items' => [
                    [
                        'product_id' => $products->skip(2)->first()->id,
                        'quantity' => 5,
                        'price' => 165000,
                    ],
                    [
                        'product_id' => $products->skip(3)->first()->id,
                        'quantity' => 1,
                        'price' => 1935000,
                    ]
                ]
            ],
            [
                'user_id' => $users->first()->id,
                'order_number' => 'ORD-004',
                'total_amount' => 750000,
                'status' => 'shipped',
                'payment_method' => 'Bank Transfer',
                'shipping_address' => 'Jl. Sudirman No. 89, Jakarta Pusat',
                'shipping_city' => 'Jakarta Pusat',
                'shipping_postal_code' => '12190',
                'shipping_phone' => '081234567893',
                'notes' => null,
                'items' => [
                    [
                        'product_id' => $products->skip(2)->first()->id,
                        'quantity' => 10,
                        'price' => 330000,
                    ],
                    [
                        'product_id' => $products->skip(1)->first()->id,
                        'quantity' => 1,
                        'price' => 420000,
                    ]
                ]
            ],
        ];

        foreach ($orders as $orderData) {
            $items = $orderData['items'];
            unset($orderData['items']);
            
            $order = Order::create($orderData);
            
            foreach ($items as $itemData) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $itemData['product_id'],
                    'quantity' => $itemData['quantity'],
                    'price' => $itemData['price'],
                ]);
            }
        }
    }
}
