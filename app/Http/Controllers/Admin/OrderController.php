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
    public function index(Request $request): Response
    {
        $query = Order::with(['user', 'items.product'])->latest();

        if ($request->filled('search')) {
            // Batasi panjang dan amankan wildcard LIKE (% dan _)
            $search = addcslashes(mb_substr(trim((string) $request->search), 0, 100), '%_\\');
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($q2) use ($search) {
                    $q2->where('name', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%');
                })
                ->orWhere('guest_name', 'like', '%' . $search . '%')
                ->orWhere('guest_email', 'like', '%' . $search . '%')
                ->orWhere('order_number', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment')) {
            $query->where('payment_method', $request->payment);
        }

        if ($request->filled('date')) {
            try {
                $query->whereDate('created_at', \Illuminate\Support\Carbon::parse((string) $request->date)->toDateString());
            } catch (\Throwable $e) {
                // tanggal tidak valid: abaikan filter
            }
        }

        $orders = $query->paginate(15)
            ->withQueryString()
            ->through(function ($order) {
                return [
                    'id' => $order->order_number,
                    'customer' => $order->user?->name ?? $order->guest_name ?? 'Tamu',
                    'email' => $order->user?->email ?? $order->guest_email ?? '-',
                    'phone' => $order->shipping_address['phone'] ?? $order->guest_phone ?? '-',
                    'total' => $order->total,
                    'status' => $order->status,
                    'payment_method' => $order->payment_method,
                    'created_at' => $order->created_at->toISOString(),
                    'items' => $order->items->map(function ($item) {
                        return [
                            'name' => $item->product?->name ?? 'Produk dihapus',
                            'quantity' => $item->quantity,
                            'price' => $item->price,
                        ];
                    }),
                ];
            });

        return Inertia::render('Admin/Orders/Index', [
            'orders' => $orders,
            'filters' => [
                'search' => (string) $request->input('search', ''),
                'status' => (string) $request->input('status', ''),
                'payment' => (string) $request->input('payment', ''),
                'date' => (string) $request->input('date', ''),
            ],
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
            'customer' => $order->user?->name ?? $order->guest_name ?? 'Tamu',
            'email' => $order->user?->email ?? $order->guest_email ?? '-',
            'phone' => $order->shipping_address['phone'] ?? $order->guest_phone ?? '-',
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
            // Data asli saja (sebelumnya resi & estimasi dikarang dari ID/tanggal)
            'shipping_info' => [
                'tracking_number' => $order->tracking_number,
                'shipping_method' => data_get($order->shipping_method, 'name'),
            ],
        ];

        return Inertia::render('Admin/Orders/Show', [
            'order' => $orderData,
        ]);
    }

    public function updateStatus(Request $request, string $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,completed,cancelled',
            'tracking_number' => ['nullable', 'string', 'max:64', 'regex:/^[A-Za-z0-9\-\s]+$/'],
        ], [
            'tracking_number.max' => 'Nomor resi maksimal 64 karakter.',
            'tracking_number.regex' => 'Nomor resi hanya boleh berisi huruf, angka, spasi dan tanda minus.',
        ]);

        $order = Order::where('order_number', $id)->firstOrFail();
        $tracking = trim((string) ($validated['tracking_number'] ?? ''));
        $order->update([
            'status' => $validated['status'],
            'tracking_number' => $tracking !== '' ? strtoupper($tracking) : null,
        ]);

        return redirect()->route('admin.orders.show', $id)
            ->with('success', 'Status pesanan berhasil diperbarui');
    }
} 