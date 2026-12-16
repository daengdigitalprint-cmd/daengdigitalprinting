<?php

namespace App\Http\Controllers;

use App\Support\ResponsiveImage;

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
                    'image_srcset' => $product->image_srcset,
                    'stock' => $product->availableStock() ?? 0,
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
                    'image_srcset' => $product->image_srcset,
                    'stock' => $product->availableStock() ?? 0,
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

        $flashSales = FlashSale::storefrontCards();

        $sliders = Slider::active()->ordered()->take(5)->get()->map(function ($slider) {
            return [
                'id' => $slider->id,
                'title' => $slider->title,
                'image' => $slider->image ? asset('storage/' . $slider->image) : null,
                'srcset' => ResponsiveImage::srcset($slider->image, [800, 1600]),
                'link' => self::safeLink($slider->button_url),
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
                    'image_srcset' => $product->image_srcset,
                    'stock' => $product->availableStock() ?? 0,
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
            'storeAddress' => config('store.contact.address'),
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

    /**
     * Hanya tautan di situs ini (/promo) atau http(s) yang dipakai untuk banner.
     */
    private static function safeLink(?string $url): ?string
    {
        $url = trim((string) $url);
        if ($url === '' || $url === '#') {
            return null;
        }
        if (str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
            return $url;
        }

        return preg_match('#^https?://#i', $url) ? $url : null;
    }
}
