<?php

namespace App\Http\Controllers;

use App\Models\FlashSale;
use App\Models\Product;
use App\Models\Promo;
use Inertia\Inertia;

class PromoController extends Controller
{
    public function index()
    {
        // 1. Flash sale yang sedang berjalan (sama dengan di beranda)
        $flashSales = FlashSale::storefrontCards(20);
        $flashProductIds = collect($flashSales)->pluck('id')->all();

        // 2. Produk lain yang dijual di bawah harga coretnya
        $products = Product::active()
            ->whereColumn('original_price', '>', 'price')
            ->whereNotIn('id', $flashProductIds)
            ->get()
            ->filter(fn (Product $product) => $product->strikePrice() !== null);

        // Status favorit dalam satu query (sebelumnya satu query per produk)
        $likedIds = auth()->check()
            ? auth()->user()->likedProducts()->whereIn('products.id', $products->pluck('id'))->pluck('products.id')->all()
            : [];

        $promoProducts = $products
            ->map(function (Product $product) use ($likedIds) {
                $strike = $product->strikePrice();
                $price = $product->sellingPrice();

                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'price' => $price,
                    'originalPrice' => $strike,
                    'discount' => (int) round((($strike - $price) / $strike) * 100),
                    'image' => $product->image ? asset('storage/' . $product->image) : '/images/placeholder-product.svg',
                    'image_url' => $product->image_url,
                    'stock' => $product->is_digital ? null : (int) $product->stock,
                    'isLiked' => in_array($product->id, $likedIds, true),
                ];
            })
            ->sortByDesc('discount')
            ->values();

        // 3. Voucher yang masih bisa dipakai, untuk ditampilkan dan disalin
        $vouchers = Promo::active()
            ->where(fn ($q) => $q->whereNull('usage_limit')->orWhereColumn('used_count', '<', 'usage_limit'))
            ->orderBy('min_purchase')
            ->get()
            ->map(fn (Promo $voucher) => [
                'id' => $voucher->id,
                'code' => $voucher->code,
                'name' => $voucher->name,
                'description' => $voucher->description,
                'type' => $voucher->type,
                'value' => (int) $voucher->value,
                'min_purchase' => (int) $voucher->min_purchase,
                'max_discount' => $voucher->max_discount ? (int) $voucher->max_discount : null,
                'end_date' => $voucher->end_date?->format('Y-m-d'),
            ])
            ->values();

        return Inertia::render('Promo/Index', [
            'flashSales' => $flashSales,
            'promoProducts' => $promoProducts,
            'vouchers' => $vouchers,
        ])->withViewData([
            'meta' => [
                'title' => 'Promo & Diskon - ' . config('app.name'),
                'description' => 'Dapatkan promo dan diskon menarik untuk produk percetakan digital di ' . config('app.name') . '. Harga spesial untuk cetak spanduk, banner, brosur, dan lainnya!',
                'url' => url()->current(),
            ]
        ]);
    }
}
