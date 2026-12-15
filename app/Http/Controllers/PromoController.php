<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Product;
use App\Models\Category;

class PromoController extends Controller
{
    public function index()
    {
        // Ambil produk yang memiliki original_price (potongan harga)
        $promoProducts = Product::with('category')
            ->active()
            ->whereNotNull('original_price')
            ->where('original_price', '>', 0)
            ->get()
            ->map(function ($product) {
                $discountPercentage = round((($product->original_price - $product->price) / $product->original_price) * 100);
                $user = auth()->user();
                $isLiked = $user ? $user->likedProducts()->where('product_id', $product->id)->exists() : false;
                
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'price' => $product->price,
                    'originalPrice' => $product->original_price,
                    'discount' => $discountPercentage,
                    'rating' => null, // Rating akan diambil dari review produk nanti
                    'soldCount' => null, // Sold count akan diambil dari data penjualan nanti
                    'location' => '', // Kosongkan location
                    'image' => $product->image ? asset('storage/' . $product->image) : '/images/placeholder-product.svg',
                    'image_url' => $product->image_url,
                    'badge' => 'DISKON ' . $discountPercentage . '%',
                    'badgeColor' => $discountPercentage >= 50 ? 'bg-red-500' : ($discountPercentage >= 30 ? 'bg-orange-500' : 'bg-green-500'),
                    'stock' => $product->stock,
                    'isLiked' => $isLiked,
                ];
            });

        return Inertia::render('Promo/Index', [
            'promoProducts' => $promoProducts,
        ])->withViewData([
            'meta' => [
                'title' => 'Promo & Diskon - ' . config('app.name'),
                'description' => 'Dapatkan promo dan diskon menarik untuk produk percetakan digital di ' . config('app.name') . '. Harga spesial untuk cetak spanduk, banner, brosur, dan lainnya!',
                'url' => url()->current(),
            ]
        ]);
    }
}