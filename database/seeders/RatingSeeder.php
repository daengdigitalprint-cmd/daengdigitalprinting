<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Rating;
use App\Models\Order;
use App\Models\User;

class RatingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get delivered orders
        $deliveredOrders = Order::where('status', 'delivered')->get();
        $user = User::first();

        if ($deliveredOrders->count() > 0 && $user) {
            foreach ($deliveredOrders as $order) {
                // Create rating for each delivered order
                Rating::create([
                    'user_id' => $user->id,
                    'order_id' => $order->id,
                    'rating' => rand(4, 5), // Random rating 4-5
                    'comment' => $this->getRandomComment(),
                    'is_anonymous' => rand(0, 1), // Random anonymous
                ]);
            }
        }
    }

    private function getRandomComment()
    {
        $comments = [
            'Produk sangat bagus, pengiriman cepat!',
            'Kualitas produk sesuai ekspektasi',
            'Barang sampai dengan kondisi baik',
            'Pelayanan sangat memuaskan',
            'Produk original dan berkualitas',
            'Pengiriman tepat waktu',
            'Kemasan rapi dan aman',
            'Harga sangat terjangkau',
            'Produk sesuai deskripsi',
            'Sangat puas dengan pembelian ini'
        ];

        return $comments[array_rand($comments)];
    }
}
