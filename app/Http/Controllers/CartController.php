<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Inertia\Inertia;
use Inertia\Response;

class CartController extends Controller
{
    /**
     * Cookie ID keranjang tamu. Sengaja TIDAK HttpOnly dan tidak dienkripsi
     * (lihat bootstrap/app.php) karena useCart.ts membaca nilai yang sama dari
     * document.cookie dan mengirimnya lewat header X-Session-Id. Kalau server
     * dan browser memakai ID berbeda, keranjang tamu terpecah.
     */
    public static function guestCookie(string $sessionId): \Symfony\Component\HttpFoundation\Cookie
    {
        return Cookie::make('guest_session_id', $sessionId, 60 * 24 * 30, '/', null, null, false, false, 'lax');
    }

    private function getGuestSessionId(Request $request): string
    {
        $sessionId = $request->header('X-Session-Id') ?: $request->cookie('guest_session_id');

        if (!$sessionId || !preg_match('/^[A-Za-z0-9]{16,64}$/', $sessionId)) {
            // Kosong atau format tidak valid (mis. nilai cookie terenkripsi versi lama)
            $sessionId = bin2hex(random_bytes(16));
        }

        return $sessionId;
    }

    private function getCartQuery(Request $request)
    {
        if (Auth::check()) {
            return Cart::with('product')->where('user_id', Auth::id());
        }

        $sessionId = $this->getGuestSessionId($request);
        return Cart::with('product')->forSession($sessionId);
    }

    private function getCartMatchConditions(Request $request): array
    {
        if (Auth::check()) {
            return ['user_id' => Auth::id()];
        }

        return ['user_id' => null, 'session_id' => $this->getGuestSessionId($request)];
    }

    private function isCartOwner(Cart $cart, Request $request): bool
    {
        if (Auth::check()) {
            return $cart->user_id === Auth::id();
        }

        $sessionId = $request->header('X-Session-Id') ?: $request->cookie('guest_session_id');
        return is_null($cart->user_id) && $cart->session_id === $sessionId;
    }

    /**
     * Hanya kolom produk yang dipakai keranjang & checkout. Sebelumnya seluruh
     * model produk ikut terkirim (deskripsi, spesifikasi, digital_file_path, dll).
     */
    private function formatItem(Cart $item): array
    {
        $product = $item->product;
        $max = $this->maxQuantity($product);

        // Status ketersediaan, supaya item yang tidak bisa dibeli ditandai di
        // keranjang dan tidak ikut checkout (sebelumnya baru ditolak saat
        // pesanan dibuat).
        $status = match (true) {
            !$product->is_active => 'inactive',
            $max < 1 => 'out_of_stock',
            $item->quantity > $max => 'exceeds_stock',
            default => 'available',
        };

        return [
            'id' => $item->id,
            'product_id' => $item->product_id,
            'quantity' => $item->quantity,
            'status' => $status,
            'max_quantity' => $max,
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                // Harga jual saat ini (termasuk flash sale yang sedang berjalan)
                'price' => $product->sellingPrice(),
                'original_price' => $product->strikePrice(),
                // Produk digital tidak punya stok fisik
                'stock' => $product->availableStock(),
                'made_to_order' => (bool) $product->made_to_order,
                'weight' => $product->weight,
                'image' => $product->image_url,
                'image_url' => $product->image_url,
                'is_active' => (bool) $product->is_active,
                'is_digital' => (bool) $product->is_digital,
                'digital_file_name' => $product->digital_file_name,
                'digital_file_size' => $product->digital_file_size,
            ],
        ];
    }

    /** Produk unggulan/terbaru yang tersedia, untuk keranjang kosong */
    private function recommendations(): array
    {
        return Product::active()
            ->where(fn ($q) => $q->where('is_digital', true)->orWhere('made_to_order', true)->orWhere('stock', '>', 0))
            ->orderByDesc('is_featured')->latest('id')
            ->take(6)
            ->get()
            ->map(fn (Product $p) => [
                'id' => $p->id,
                'name' => $p->name,
                'slug' => $p->slug,
                'price' => $p->sellingPrice(),
                'original_price' => $p->strikePrice(),
                'image' => $p->image_url,
                'stock' => (int) $p->availableStock(),
                'is_digital' => (bool) $p->is_digital,
            ])
            ->all();
    }

    /**
     * Jumlah maksimum yang boleh ada di keranjang untuk produk ini.
     * Produk digital tidak dibatasi stok fisik.
     */
    private function maxQuantity(Product $product): int
    {
        // Produk digital cukup dibeli sekali (file yang sama)
        return $product->is_digital ? 1 : $product->availableStock();
    }

    private const QUANTITY_MESSAGES = [
        'product_id.required' => 'Produk belum dipilih.',
        'product_id.exists' => 'Produk tidak ditemukan.',
        'quantity.required' => 'Jumlah wajib diisi.',
        'quantity.integer' => 'Jumlah harus berupa angka bulat.',
        'quantity.min' => 'Jumlah minimal 1.',
        'quantity.max' => 'Jumlah maksimal 9999.',
    ];

    public function index(Request $request): Response|JsonResponse|RedirectResponse
    {
        $cartItems = $this->getCartQuery($request)->get()
            ->filter(fn (Cart $item) => $item->product !== null)
            ->values();

        $cartItems = $cartItems->map(fn (Cart $item) => $this->formatItem($item))->all();

        // Total hanya dari item yang bisa dibeli
        $total = collect($cartItems)
            ->where('status', 'available')
            ->sum(fn ($item) => $item['quantity'] * $item['product']['price']);

        $sessionId = null;
        if (!Auth::check()) {
            $sessionId = $this->getGuestSessionId($request);
        }

        if ($request->expectsJson() || $request->wantsJson() || $request->header('Accept') === 'application/json') {
            $response = response()->json([
                'cartItems' => $cartItems,
                'total' => $total,
                'authenticated' => Auth::check(),
            ]);

            if ($sessionId && !Auth::check()) {
                $response->withCookie(self::guestCookie($sessionId));
            }

            return $response;
        }

        $inertiaResponse = Inertia::render('Cart/Index', [
            'cartItems' => $cartItems,
            'total' => $total,
            'authenticated' => Auth::check(),
            // Saran produk saat keranjang kosong (juga bila dikosongkan di halaman ini)
            'recommendations' => fn () => $this->recommendations(),
        ])->withViewData([
            'meta' => [
                'title' => 'Keranjang Belanja - ' . config('app.name'),
                'description' => 'Keranjang belanja Anda di ' . config('app.name') . '.',
                'url' => route('cart.index'),
                'robots' => 'noindex, nofollow',
            ],
        ]);

        if ($sessionId && !Auth::check()) {
            Cookie::queue(self::guestCookie($sessionId));
        }

        return $inertiaResponse;
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1|max:9999',
        ], self::QUANTITY_MESSAGES);

        $product = Product::findOrFail($request->product_id);
        if (!$product->is_active) {
            return response()->json(['message' => 'Produk ini sedang tidak tersedia'], 422);
        }

        $max = $this->maxQuantity($product);
        if ($max < 1) {
            return response()->json(['message' => 'Stok produk ini sedang habis'], 422);
        }

        $matchConditions = $this->getCartMatchConditions($request);
        $matchConditions['product_id'] = $product->id;

        // Produk yang sudah ada di keranjang: jumlahnya DITAMBAH, bukan ditimpa.
        $cartItem = Cart::firstOrNew($matchConditions);
        $requested = ($cartItem->exists ? $cartItem->quantity : 0) + (int) $request->quantity;
        $cartItem->quantity = min($requested, $max);
        $cartItem->save();

        $message = $requested > $max
            ? "Jumlah disesuaikan dengan stok tersedia ({$max})"
            : 'Produk berhasil ditambahkan ke keranjang';

        $response = response()->json([
            'message' => $message,
            'cartItem' => $this->formatItem($cartItem->load('product')),
            'authenticated' => Auth::check(),
        ]);

        if (!Auth::check()) {
            $response->withCookie(self::guestCookie($matchConditions['session_id']));
        }

        return $response;
    }

    public function update(Request $request, Cart $cart): JsonResponse
    {
        if (!$this->isCartOwner($cart, $request)) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses ke item ini',
            ], 403);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1|max:9999',
        ], self::QUANTITY_MESSAGES);

        $max = ($cart->product && $cart->product->is_active) ? $this->maxQuantity($cart->product) : 0;
        if ((int) $request->quantity > $max) {
            return response()->json([
                'message' => match (true) {
                    !$cart->product || !$cart->product->is_active => 'Produk ini sedang tidak tersedia',
                    $cart->product->is_digital => 'Produk digital cukup dibeli 1',
                    $max > 0 => "Stok tersedia hanya {$max}",
                    default => 'Stok produk ini sedang habis',
                },
            ], 422);
        }

        $cart->update([
            'quantity' => $request->quantity,
        ]);

        return response()->json([
            'message' => 'Jumlah produk berhasil diupdate',
            'cartItem' => $this->formatItem($cart->load('product')),
            'authenticated' => Auth::check(),
        ]);
    }

    public function destroy(Request $request, Cart $cart): JsonResponse
    {
        if (!$this->isCartOwner($cart, $request)) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses ke item ini',
            ], 403);
        }

        $cart->delete();

        return response()->json([
            'message' => 'Produk berhasil dihapus dari keranjang',
            'authenticated' => Auth::check(),
        ]);
    }

    public function count(Request $request): JsonResponse
    {
        if (Auth::check()) {
            // Jumlah produk (baris), bukan total lembar/pcs
            $count = Cart::where('user_id', Auth::id())->has('product')->count();
            return response()->json([
                'count' => $count,
                'authenticated' => true,
            ]);
        }

        $sessionId = $request->header('X-Session-Id') ?: $request->cookie('guest_session_id');
        // Item yang produknya sudah dihapus tidak tampil di keranjang, jadi tidak dihitung
        $count = $sessionId ? Cart::forSession($sessionId)->has('product')->count() : 0;

        return response()->json([
            'count' => $count,
            'authenticated' => false,
        ]);
    }

    public function mergeGuestCart(Request $request): JsonResponse
    {
        if (!Auth::check()) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $sessionId = $request->cookie('guest_session_id');
        if (!$sessionId) {
            return response()->json(['message' => 'Tidak ada keranjang tamu']);
        }

        $guestItems = Cart::forSession($sessionId)->get();

        foreach ($guestItems as $item) {
            $existingItem = Cart::where('user_id', Auth::id())
                ->where('product_id', $item->product_id)
                ->first();

            if ($existingItem) {
                $merged = $existingItem->quantity + $item->quantity;
                if ($item->product) {
                    $merged = max(1, min($merged, $this->maxQuantity($item->product)));
                }
                $existingItem->update(['quantity' => $merged]);
                $item->delete();
            } else {
                $item->update(['user_id' => Auth::id(), 'session_id' => null]);
            }
        }

        return response()->json([
            'message' => 'Keranjang berhasil digabung',
            'count' => (int) Cart::where('user_id', Auth::id())->has('product')->sum('quantity'),
        ])->withoutCookie('guest_session_id');
    }
}
