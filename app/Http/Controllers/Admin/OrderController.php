<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OrderController extends Controller
{
    public function index(): Response
    {
        $orders = Order::with(['user', 'items.product'])
            ->latest()
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->order_number,
                    'customer' => $order->user->name,
                    'email' => $order->user->email,
                    'phone' => $order->shipping_address['phone'] ?? '-',
                    'total' => $order->total,
                    'status' => $order->status,
                    'payment_method' => $order->payment_method,
                    'created_at' => $order->created_at->toISOString(),
                    'items' => $order->items->map(function ($item) {
                        return [
                            'name' => $item->product->name,
                            'quantity' => $item->quantity,
                            'price' => $item->price,
                        ];
                    }),
                ];
            });

        return Inertia::render('Admin/Orders/Index', [
            'orders' => $orders,
        ]);
    }

    public function show(string $id): Response
    {
        $order = Order::with(['user', 'items.product'])
            ->where('order_number', $id)
            ->firstOrFail();

        // Determine payment status based on payment method and order status
        $paymentStatus = 'pending';
        if ($order->payment_method === 'cod') {
            $paymentStatus = 'pending'; // COD - bayar saat terima
        } elseif ($order->payment_method === 'bank_transfer') {
            // For bank transfer, assume paid if order is processing or shipped
            if (in_array($order->status, ['processing', 'shipped', 'completed'])) {
                $paymentStatus = 'paid';
            } else {
                $paymentStatus = 'pending';
            }
        } elseif (in_array($order->payment_method, ['e_wallet', 'credit_card'])) {
            // For digital payments, assume paid if order is not pending
            if ($order->status !== 'pending') {
                $paymentStatus = 'paid';
            } else {
                $paymentStatus = 'pending';
            }
        }

        $orderData = [
            'id' => $order->order_number,
            'customer' => $order->user->name,
            'email' => $order->user->email,
            'phone' => $order->shipping_address['phone'] ?? '-',
            'address' => $order->shipping_address,
            'total' => $order->total,
            'status' => $order->status,
            'payment_method' => $order->payment_method,
            'payment_status' => $paymentStatus,
            'created_at' => $order->created_at->toISOString(),
            'shipping_address' => $order->shipping_address,
            'items' => $order->items->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->product->name,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'image' => $item->product->image 
                        ? (str_starts_with($item->product->image, 'http') 
                            ? $item->product->image 
                            : asset('storage/' . $item->product->image))
                        : asset('images/placeholder-product.svg'),
                ];
            }),
            'shipping_info' => [
                'tracking_number' => 'JNE' . str_pad($order->id, 9, '0', STR_PAD_LEFT),
                'shipping_method' => $order->shipping_method['name'] ?? 'JNE Regular',
                'estimated_delivery' => $order->created_at->addDays(3)->format('Y-m-d'),
            ],
        ];

        return Inertia::render('Admin/Orders/Show', [
            'order' => $orderData,
        ]);
    }

    public function updateStatus(Request $request, string $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipped,completed,cancelled',
        ]);

        $order = Order::where('order_number', $id)->firstOrFail();
        $order->update(['status' => $validated['status']]);

        return redirect()->route('admin.orders.show', $id)
            ->with('success', 'Status pesanan berhasil diperbarui');
    }
} 