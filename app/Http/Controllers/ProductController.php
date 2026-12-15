<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Inertia\Inertia;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;

class ProductController extends Controller
{
    use \App\Http\Controllers\Concerns\FormatsOrderDetails;

    public function index(Request $request)
    {
        $query = Product::with('category')->active();
        
        // Search functionality
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        // Category filter
        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }
        
        $products = $query->paginate(12);
        
        // Transform products to include slug
        $products->getCollection()->transform(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'description' => $product->excerpt(),
                'price' => $product->price,
                'image' => $product->image ? asset('storage/' . $product->image) : null,
                'stock' => $product->stock,
                'category' => [
                    'id' => $product->category?->id,
                    'name' => $product->category?->name,
                ],
            ];
        });
        
        $categories = Category::active()->orderBy('name')->get(['id', 'name', 'slug']);
        
        return Inertia::render('Products/Index', [
            'products' => $products,
            'categories' => $categories,
            'filters' => $request->only(['search', 'category'])
        ])->withViewData([
            'meta' => [
                'title' => 'Produk Percetakan - ' . config('app.name'),
                'description' => 'Jelajahi produk percetakan digital kami. Cetak spanduk, banner, brosur, kartu nama, dan berbagai produk cetak lainnya dengan kualitas terbaik.',
                'url' => route('products.index'),
            ]
        ]);
    }

    public function show(Product $product)
    {
        // Produk nonaktif tidak boleh tampil (dan tidak diindeks) -> 404
        abort_unless($product->is_active, 404);

        // Produk digital punya halaman sendiri (tanpa stok/jumlah)
        if ($product->is_digital) {
            return redirect()->route('digital-products.show', $product->slug, 301);
        }

        // Load product with category and format data
        $product->load('category');
        
        // Get ratings for this product
        // Catatan: rating disimpan per order, jadi rating sebuah order dihitung
        // untuk setiap produk di order tersebut.
        $ratingQuery = \App\Models\Rating::whereHas('order.items', function ($itemQuery) use ($product) {
            $itemQuery->where('product_id', $product->id);
        });

        // Rata-rata & jumlah dihitung di database; hanya 20 ulasan terbaru yang dimuat
        $ratingStats = (clone $ratingQuery)->selectRaw('AVG(rating) as avg_rating, COUNT(*) as total')->first();
        $averageRating = (float) ($ratingStats->avg_rating ?? 0);
        $ratingCount = (int) ($ratingStats->total ?? 0);
        $ratings = $ratingQuery->with('user')->latest()->take(20)->get();

        $formattedProduct = [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'description' => $product->description,
            'price' => (int) $product->price,
            'original_price' => $product->original_price > $product->price ? (int) $product->original_price : null,
            'discount' => $product->original_price && $product->price < $product->original_price
                ? (int) round((($product->original_price - $product->price) / $product->original_price) * 100)
                : 0,
            'image' => $product->image ? asset('storage/' . $product->image) : '/images/placeholder-product.svg',
            'images' => $product->images ? collect($product->images)->map(function ($image) {
                return asset('storage/' . $image);
            })->toArray() : [],
            'rating' => round($averageRating, 1),
            'reviewCount' => $ratingCount,
            'stock' => $product->stock,
            'category' => $product->category ? $product->category?->name : 'Uncategorized',
            'category_slug' => $product->category?->slug,
            'brand' => $product->product_details['brand'] ?? config('app.name'),
            'weight' => $product->product_details['weight'] ?? '1 kg',
            'seller' => config('store.seller'),
            'productDetails' => $product->product_details ?? [],
            'specifications' => $product->specifications ?? [],
            'shopee_link' => $product->shopee_link,
            'reviews' => $ratings->map(function ($rating) {
                return [
                    'id' => $rating->id,
                    // Nama disingkat, bukan nama lengkap pembeli
                    'user' => $rating->displayName(),
                    'rating' => $rating->rating,
                    'comment' => $rating->comment,
                    'date' => $rating->created_at->format('d M Y'),
                    'date_iso' => $rating->created_at->toDateString(),
                ];
            })->toArray()
        ];

        // Produk terkait: dari kategori yang sama dulu; bila kurang dari 4
        // (mis. produk satu-satunya di kategorinya), isi dengan produk aktif
        // lain supaya bagian "Produk Terkait" tidak kosong.
        $relatedProducts = Product::with('category')
            ->active()
            ->where('is_digital', false)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        if ($relatedProducts->count() < 4) {
            $relatedProducts = $relatedProducts->concat(
                Product::with('category')
                    ->active()
                    ->where('is_digital', false)
                    ->whereNotIn('id', $relatedProducts->pluck('id')->push($product->id))
                    ->latest()
                    ->take(4 - $relatedProducts->count())
                    ->get()
            );
        }

        // Satu query untuk status "disukai" semua produk terkait (bukan satu query per produk)
        /** @var User|null $user */
        $user = Auth::user();
        $likedIds = $user
            ? $user->likedProducts()->whereIn('products.id', $relatedProducts->pluck('id'))->pluck('products.id')->all()
            : [];

        $relatedProducts = $relatedProducts
            ->map(function ($relatedProduct) use ($likedIds) {
                $isLiked = in_array($relatedProduct->id, $likedIds);

                return [
                    'id' => $relatedProduct->id,
                    'name' => $relatedProduct->name,
                    'slug' => $relatedProduct->slug,
                    'description' => $relatedProduct->excerpt(),
                    'price' => (int) $relatedProduct->price,
                    'original_price' => $relatedProduct->original_price > $relatedProduct->price ? (int) $relatedProduct->original_price : null,
                    'discount' => $relatedProduct->original_price > $relatedProduct->price && $relatedProduct->original_price > 0
                        ? (int) round((($relatedProduct->original_price - $relatedProduct->price) / $relatedProduct->original_price) * 100)
                        : 0,
                    'image' => $relatedProduct->image ? asset('storage/' . $relatedProduct->image) : '/images/placeholder-product.svg',
                    'stock' => $relatedProduct->stock,
                    'isLiked' => $isLiked,
                    'category' => [
                        'id' => $relatedProduct->category?->id,
                        'name' => $relatedProduct->category?->name,
                        'slug' => $relatedProduct->category?->slug,
                    ],
                ];
            });

        return Inertia::render('Products/Show', [
            'product' => $formattedProduct,
            'relatedProducts' => $relatedProducts,
            'isLiked' => $user ? $user->likedProducts()->where('products.id', $product->id)->exists() : false,
            // Null selama nomor toko belum diisi / masih nomor contoh -> tombol disembunyikan
            'whatsappNumber' => $this->storeWhatsappNumber(),
        ])->withViewData([
            'meta' => [
                'title' => $product->name . ' - ' . config('app.name'),
                'description' => Str::limit(trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $product->description)))), 157),
                'image' => $product->image ? asset('storage/' . $product->image) : asset('images/placeholder-product.svg'),
                'url' => route('products.show', $product->slug),
                'type' => 'product',
                'price' => $product->price,
            ]
        ]);
    }

    public function featured()
    {
        $products = Product::with('category')->take(8)->get();
        
        return Inertia::render('Products/Featured', [
            'products' => $products
        ]);
    }
} 