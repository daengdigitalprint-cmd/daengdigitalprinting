<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class CartController extends Controller
{
    public function index(): Response|JsonResponse|RedirectResponse
    {
        // Check if user is authenticated
        if (Auth::check()) {
            // Get cart items for authenticated user
            $cartItems = Cart::with('product')
                ->where('user_id', Auth::id())
                ->get();

            $total = $cartItems->sum(function ($item) {
                return $item->quantity * $item->product->price;
            });
        } else {
            // For guest users, return empty cart
            $cartItems = collect([]);
            $total = 0;
        }

        // Check if request expects JSON
        if (request()->expectsJson() || request()->wantsJson() || request()->header('Accept') === 'application/json') {
            return response()->json([
                'cartItems' => $cartItems,
                'total' => $total,
                'authenticated' => Auth::check(),
            ]);
        }

        return Inertia::render('Cart/Index', [
            'cartItems' => $cartItems,
            'total' => $total,
            'authenticated' => Auth::check(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        // Ensure user is authenticated
        if (!Auth::check()) {
            return response()->json([
                'message' => 'Silakan login terlebih dahulu untuk menambahkan produk ke keranjang',
                'authenticated' => false
            ], 401);
        }

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem = Cart::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
            ],
            [
                'quantity' => $request->quantity,
            ]
        );

        return response()->json([
            'message' => 'Produk berhasil ditambahkan ke keranjang',
            'cartItem' => $cartItem->load('product'),
            'authenticated' => true
        ]);
    }

    public function update(Request $request, Cart $cart): JsonResponse
    {
        // Ensure user is authenticated
        if (!Auth::check()) {
            return response()->json([
                'message' => 'Silakan login terlebih dahulu',
                'authenticated' => false
            ], 401);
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
            'authenticated' => true
        ]);
    }

    public function destroy(Cart $cart): JsonResponse
    {
        // Ensure user is authenticated
        if (!Auth::check()) {
            return response()->json([
                'message' => 'Silakan login terlebih dahulu',
                'authenticated' => false
            ], 401);
        }

        $cart->delete();

        return response()->json([
            'message' => 'Produk berhasil dihapus dari keranjang',
            'authenticated' => true
        ]);
    }

    public function count(): JsonResponse
    {
        // Check if user is authenticated
        if (Auth::check()) {
            $count = Cart::where('user_id', Auth::id())->sum('quantity');
            return response()->json([
                'count' => $count,
                'authenticated' => true
            ]);
        }

        // For guest users, return 0 count
        return response()->json([
            'count' => 0,
            'authenticated' => false
        ]);
    }
} 