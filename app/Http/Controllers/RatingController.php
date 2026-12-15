<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\FormatsOrderDetails;
use App\Models\Order;
use App\Models\Rating;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class RatingController extends Controller
{
    use FormatsOrderDetails;

    public function show($orderId)
    {
        $order = Order::with(['items.product', 'rating'])
            ->where('id', $orderId)
            ->where('user_id', Auth::id())
            ->whereIn('status', ['delivered', 'completed'])
            ->first();

        if (!$order) {
            abort(404, 'Pesanan tidak ditemukan atau belum selesai');
        }

        // Sudah dinilai: penilaiannya tampil di halaman detail pesanan
        if ($order->rating) {
            return redirect()->route('orders.show', $order->id);
        }

        $orderDetails = [
            'id' => $order->id,
            'order_number' => $order->order_number,
            'total' => (int) $order->total,
            // Tanggal sudah jadi (WITA): new Date('Y-m-d H:i:s') gagal di Safari
            'created_at_label' => $this->localDateLabel($order->created_at),
            'delivered_at_label' => $this->localDateLabel($order->delivered_at),
            'items' => $order->items->map(fn ($item) => [
                'id' => $item->id,
                'product_name' => $item->product?->name ?? 'Produk tidak tersedia',
                'product_image' => $item->product?->image ? asset('storage/' . $item->product->image) : '/images/placeholder-product.svg',
                'quantity' => (int) $item->quantity,
            ])->values(),
        ];

        return Inertia::render('Rating/Show', [
            'order' => $orderDetails,
            'commentMaxLength' => Rating::COMMENT_MAX_LENGTH,
        ])->withViewData([
            'meta' => [
                'title' => 'Beri Penilaian Pesanan ' . $order->order_number . ' - ' . config('app.name'),
                'description' => 'Bagikan pengalaman Anda berbelanja di ' . config('app.name') . '.',
                'url' => route('rating.show', $order->id),
                'robots' => 'noindex, nofollow',
            ],
        ]);
    }

    public function store(Request $request, $orderId)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:' . Rating::COMMENT_MAX_LENGTH,
            'is_anonymous' => 'boolean',
        ], [
            'rating.required' => 'Pilih jumlah bintang terlebih dahulu.',
            'rating.min' => 'Pilih 1 sampai 5 bintang.',
            'rating.max' => 'Pilih 1 sampai 5 bintang.',
            'comment.max' => 'Komentar maksimal ' . Rating::COMMENT_MAX_LENGTH . ' karakter.',
        ]);

        $order = Order::where('id', $orderId)
            ->where('user_id', Auth::id())
            ->whereIn('status', ['delivered', 'completed'])
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan tidak ditemukan atau belum selesai.',
            ], 404);
        }

        if ($order->rating()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan ini sudah dinilai.',
                'redirect' => route('orders.show', $order->id, false),
            ], 409);
        }

        $comment = trim((string) ($validated['comment'] ?? ''));

        try {
            Rating::create([
                'user_id' => Auth::id(),
                'order_id' => $order->id,
                'rating' => $validated['rating'],
                'comment' => $comment !== '' ? $comment : null,
                'is_anonymous' => (bool) ($validated['is_anonymous'] ?? false),
            ]);
        } catch (QueryException $e) {
            // Kiriman ganda (klik dua kali): unik per user + pesanan
            if ($order->rating()->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan ini sudah dinilai.',
                    'redirect' => route('orders.show', $order->id, false),
                ], 409);
            }

            Log::error('Rating store failed: ' . $e->getMessage(), ['order_id' => $order->id]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan penilaian. Silakan coba lagi.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Terima kasih atas penilaian Anda.',
            'redirect' => route('orders.show', $order->id, false),
        ]);
    }
}
