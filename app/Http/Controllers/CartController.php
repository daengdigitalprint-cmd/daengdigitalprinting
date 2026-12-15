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

    public function index(Request $request): Response|JsonResponse|RedirectResponse
    {
        $cartItems = $this->getCartQuery($request)->get();

        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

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
            'quantity' => 'required|integer|min:1',
        ]);

        $matchConditions = $this->getCartMatchConditions($request);
        $matchConditions['product_id'] = $request->product_id;

        $cartItem = Cart::updateOrCreate(
            $matchConditions,
            ['quantity' => $request->quantity]
        );

        $response = response()->json([
            'message' => 'Produk berhasil ditambahkan ke keranjang',
            'cartItem' => $cartItem->load('product'),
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
            'quantity' => 'required|integer|min:1',
        ]);

        $cart->update([
            'quantity' => $request->quantity,
        ]);

        return response()->json([
            'message' => 'Jumlah produk berhasil diupdate',
            'cartItem' => $cart->load('product'),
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
            $count = Cart::where('user_id', Auth::id())->sum('quantity');
            return response()->json([
                'count' => $count,
                'authenticated' => true,
            ]);
        }

        $sessionId = $request->header('X-Session-Id') ?: $request->cookie('guest_session_id');
        $count = $sessionId ? Cart::forSession($sessionId)->sum('quantity') : 0;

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
                $existingItem->update(['quantity' => $existingItem->quantity + $item->quantity]);
                $item->delete();
            } else {
                $item->update(['user_id' => Auth::id(), 'session_id' => null]);
            }
        }

        return response()->json([
            'message' => 'Keranjang berhasil digabung',
            'count' => Cart::where('user_id', Auth::id())->sum('quantity'),
        ])->withoutCookie('guest_session_id');
    }
}
