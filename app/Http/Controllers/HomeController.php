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
                    'description' => $product->description,
                    'price' => $product->price,
                    'original_price' => $product->original_price,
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
                    'description' => $product->description,
                    'price' => $product->price,
                    'original_price' => $product->original_price,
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

        $flashSales = FlashSale::with('product')
            ->where('is_active', true)
            // Lewati flash sale yang produknya sudah dihapus atau nonaktif
            ->whereHas('product', fn ($q) => $q->where('is_active', true))
            ->where('start_at', '<=', now())
            ->where('end_at', '>=', now())
            ->take(6)
            ->get()
            ->map(function ($flashSale) {
                $product = $flashSale->product;
                $originalPrice = $product->original_price ?: $product->price;
                $discountPrice = $flashSale->discount_price;
                $discountPercentage = $originalPrice > 0
                    ? max(0, round((($originalPrice - $discountPrice) / $originalPrice) * 100))
                    : 0;

                $stockPercentage = min(100, ($product->stock / 100) * 100);
                $statusColor = 'green';
                $status = 'Beli sekarang';

                if ($stockPercentage <= 20) {
                    $statusColor = 'red';
                    $status = 'Sisa ' . $product->stock . ' 🔥';
                } elseif ($stockPercentage <= 50) {
                    $statusColor = 'orange';
                    $status = 'Cepat habis';
                }

                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'model' => $product->description ?: $product->name,
                    'originalPrice' => $originalPrice,
                    'salePrice' => $discountPrice,
                    'discount' => $discountPercentage,
                    'image' => $product->image ? asset('storage/' . $product->image) : 'https://images.unsplash.com/photo-1498049794561-7780e7231661?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80',
                    'stock' => $stockPercentage,
                    'status' => $status,
                    'statusColor' => $statusColor,
                    'hasVideo' => false,
                    'endAt' => $flashSale->end_at,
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
                    'description' => $product->description,
                    'price' => $product->price,
                    'original_price' => $product->original_price,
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
