<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\FlashSale;
use App\Models\Slider;
use App\Models\Banner;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(): Response
    {
        $user = Auth::user();
        $likedProductIds = $user
            ? $user->likedProducts()->pluck('products.id')->toArray()
            : [];

        $featuredProducts = Product::with('category')
            ->active()
            ->where('is_featured', true)
            ->take(8)
            ->get()
            ->map(function ($product) use ($likedProductIds) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'description' => $product->excerpt(),
                    'price' => $product->sellingPrice(),
                    'original_price' => $product->strikePrice(),
                    'image' => $product->image ? asset('storage/' . $product->image) : null,
                    'stock' => $product->stock,
                    'isLiked' => in_array($product->id, $likedProductIds),
                    'category' => [
                        'id' => $product->category?->id,
                        'name' => $product->category?->name,
                    ],
                ];
            });

        $additionalProducts = Product::with('category')
            ->active()
            ->where('is_featured', false)
            ->orderBy('id', 'asc')
            ->take(10)
            ->get()
            ->map(function ($product) use ($likedProductIds) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'description' => $product->excerpt(),
                    'price' => $product->sellingPrice(),
                    'original_price' => $product->strikePrice(),
                    'image' => $product->image ? asset('storage/' . $product->image) : null,
                    'stock' => $product->stock,
                    'isLiked' => in_array($product->id, $likedProductIds),
                    'category' => [
                        'id' => $product->category?->id,
                        'name' => $product->category?->name,
                    ],
                ];
            });

        $popularCategories = Category::active()
            ->popular()
            ->take(8)
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'description' => $category->description,
                    'image' => $category->image ? asset('storage/' . $category->image) : '/images/placeholder-category.svg',
                ];
            });

        // Flash sale yang sedang berjalan, yang paling cepat berakhir di depan.
        // Hanya yang harga flash-nya benar-benar lebih murah (lihat FlashSale::running).
        $flashSales = FlashSale::running()
            ->with('product')
            ->orderBy('end_at')
            ->get()
            ->unique('product_id')
            ->take(10)
            ->values()
            ->map(function ($flashSale) {
                $product = $flashSale->product;
                $salePrice = (int) $flashSale->discount_price;
                $normalPrice = max((int) $product->price, (int) $product->original_price);
                $stock = $product->is_digital ? null : (int) $product->stock;

                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'originalPrice' => $normalPrice,
                    'salePrice' => $salePrice,
                    'discount' => (int) round((($normalPrice - $salePrice) / $normalPrice) * 100),
                    'image' => $product->image ? asset('storage/' . $product->image) : asset('images/placeholder-product.svg'),
                    // Stok asli; label "Sisa X" hanya bila memang tinggal sedikit
                    'stockLeft' => $stock,
                    'lowStock' => $stock !== null && $stock > 0 && $stock <= 20,
                    'soldOut' => $stock === 0,
                    'endAt' => $flashSale->end_at->toIso8601String(),
                ];
            });

        $sliders = Slider::active()->ordered()->take(5)->get()->map(function ($slider) {
            return [
                'id' => $slider->id,
                'title' => $slider->title,
                'image' => $slider->image ? asset('storage/' . $slider->image) : null,
            ];
        });

        $banners = Banner::active()->ordered()->get()->map(function ($banner) {
            return [
                'id' => $banner->id,
                'title' => $banner->title,
                'description' => $banner->description,
                'image' => $banner->image ? asset('storage/' . $banner->image) : null,
                'type' => $banner->type,
                'position' => $banner->position,
                'button_text' => $banner->button_text,
                'button_url' => $banner->button_url,
                'badge_text' => $banner->badge_text,
                'badge_position' => $banner->badge_position,
                'gradient_from' => $banner->gradient_from,
                'gradient_to' => $banner->gradient_to,
                'is_active' => $banner->is_active,
                'sort_order' => $banner->sort_order,
            ];
        });

        $digitalProducts = Product::with('category')
            ->active()
            ->digital()
            ->take(6)
            ->get()
            ->map(function ($product) use ($likedProductIds) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'description' => $product->excerpt(),
                    'price' => $product->sellingPrice(),
                    'original_price' => $product->strikePrice(),
                    'image' => $product->image ? asset('storage/' . $product->image) : null,
                    'stock' => $product->stock,
                    'isLiked' => in_array($product->id, $likedProductIds),
                    'is_digital' => $product->is_digital,
                    'digital_file_name' => $product->digital_file_name,
                    'digital_file_size' => $product->digital_file_size,
                    'digital_instructions' => $product->digital_instructions,
                    'category' => [
                        'id' => $product->category?->id,
                        'name' => $product->category?->name,
                    ],
                ];
            });

        return Inertia::render('Home', [
            'featuredProducts' => $featuredProducts,
            'additionalProducts' => $additionalProducts,
            'popularCategories' => $popularCategories,
            'flashSales' => $flashSales,
            'sliders' => $sliders,
            'banners' => $banners,
            'digitalProducts' => $digitalProducts,
        ])->withViewData([
            'meta' => [
                'title' => 'Daeng Digital Printing - Percetakan Murah Makassar',
                'description' => 'Percetakan murah Makassar untuk semua kebutuhan Anda! Cetak spanduk, banner, brosur, dan media promosi lainnya dengan kualitas terbaik dan harga terjangkau.',
                'image' => asset('images/logo.png'),
                'url' => url('/'),
            ]
        ]);
    }
}
