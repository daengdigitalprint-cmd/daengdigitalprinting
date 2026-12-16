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
        // Produk dengan potongan harga: harga asli lebih tinggi, atau flash sale berjalan
        $flashProductIds = \App\Models\FlashSale::runningByProduct()->keys();
        $promoProducts = Product::with('category')
            ->active()
            ->where(fn ($q) => $q->whereColumn('original_price', '>', 'price')
                ->orWhereIn('id', $flashProductIds))
            ->get()
            ->filter(fn ($product) => $product->strikePrice() !== null)
            ->values()
            ->map(function ($product) {
                $strike = $product->strikePrice();
                $discountPercentage = round((($strike - $product->sellingPrice()) / $strike) * 100);
                $user = auth()->user();
                $isLiked = $user ? $user->likedProducts()->where('product_id', $product->id)->exists() : false;
                
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'price' => $product->sellingPrice(),
                    'originalPrice' => $strike,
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