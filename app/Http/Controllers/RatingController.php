<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Order;
use App\Models\Rating;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    public function show($orderId)
    {
        $user = Auth::user();
        
        $order = Order::with(['items.product', 'rating'])
            ->where('id', $orderId)
            ->where('user_id', $user->id)
            ->whereIn('status', ['delivered', 'completed'])
            ->first();

        if (!$order) {
            abort(404, 'Pesanan tidak ditemukan atau belum selesai');
        }

        // Jika sudah ada rating, redirect ke halaman order
        if ($order->rating) {
            return redirect()->route('orders.show', $order->id);
        }

        $orderDetails = [
            'id' => $order->id,
            'order_number' => $order->order_number,
            'total' => $order->total,
            'created_at' => $order->created_at->format('Y-m-d H:i:s'),
            'items' => $order->items->map(function ($item) {
                return [
                    'id' => $item->id,
                    'product_name' => $item->product->name,
                    'product_image' => $item->product->image ? asset('storage/' . $item->product->image) : '/images/placeholder-product.svg',
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'subtotal' => $item->quantity * $item->price,
                ];
            }),
        ];

        return Inertia::render('Rating/Show', [
            'order' => $orderDetails
        ]);
    }

    public function store(Request $request, $orderId)
    {
        $user = Auth::user();
        
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
            'is_anonymous' => 'boolean'
        ]);

        $order = Order::where('id', $orderId)
            ->where('user_id', $user->id)
            ->whereIn('status', ['delivered', 'completed'])
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan tidak ditemukan atau belum selesai'
            ], 404);
        }

        // Cek apakah sudah ada rating
        if ($order->rating) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan ini sudah dinilai'
            ], 400);
        }

        try {
            Rating::create([
                'user_id' => $user->id,
                'order_id' => $order->id,
                'rating' => $request->rating,
                'comment' => $request->comment,
                'is_anonymous' => $request->is_anonymous ?? false,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Penilaian berhasil disimpan'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan penilaian'
            ], 500);
        }
    }
}
