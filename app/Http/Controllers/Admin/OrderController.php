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

        if ($request->input('status') === 'to_process') {
            // Sudah dibayar, belum dikirim
            $query->paid()->whereIn('status', ['pending', 'processing']);
        } elseif ($request->input('status') === 'awaiting_payment') {
            $query->where('status', 'pending')->whereNull('paid_at');
        } elseif ($request->filled('status')) {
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

        // Status bayar dari data pembayaran (paid_at diisi Midtrans/konfirmasi admin)
        $isPaid = (bool) $order->paid_at
            || in_array($order->status, ['processing', 'shipped', 'delivered', 'completed'], true);
        $paymentStatus = $isPaid ? 'paid' : ($order->status === 'cancelled' ? 'cancelled' : 'pending');

        $subtotal = (int) $order->items->sum(fn ($item) => $item->price * $item->quantity);
        $shippingCost = (int) data_get($order->shipping_method, 'price', 0);
        $discount = (int) data_get($order->voucher_data, 'discount', 0);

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
            'paid_at' => $order->paid_at?->toISOString(),
            'payment_deadline' => $order->paymentDeadline()?->toISOString(),
            'notes' => $order->notes,
            'summary' => [
                'subtotal' => $subtotal,
                'shipping' => $shippingCost,
                'discount' => $discount,
                'voucher_code' => data_get($order->voucher_data, 'code'),
            ],
            'created_at' => $order->created_at->toISOString(),
            'shipping_address' => $order->shipping_address,
            'items' => $order->items->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->product?->name ?? 'Produk dihapus',
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'image' => $item->product?->image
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