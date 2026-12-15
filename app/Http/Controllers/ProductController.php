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
                'description' => $product->description,
                'price' => $product->price,
                'image' => $product->image ? asset('storage/' . $product->image) : null,
                'stock' => $product->stock,
                'category' => [
                    'id' => $product->category->id,
                    'name' => $product->category->name,
                ],
            ];
        });
        
        $categories = Category::all();
        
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

        // Load product with category and format data
        $product->load('category');
        
        // Get ratings for this product
        $ratings = \App\Models\Rating::whereHas('order', function ($query) use ($product) {
            $query->whereHas('items', function ($itemQuery) use ($product) {
                $itemQuery->where('product_id', $product->id);
            });
        })->with('user')->get();

        $averageRating = $ratings->avg('rating') ?? 0;
        $ratingCount = $ratings->count();

        $formattedProduct = [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'description' => $product->description,
            'price' => $product->price,
            'original_price' => $product->original_price,
            'discount' => $product->original_price && $product->price < $product->original_price 
                ? round((($product->original_price - $product->price) / $product->original_price) * 100)
                : 0,
            'image' => $product->image ? asset('storage/' . $product->image) : '/images/placeholder-product.svg',
            'images' => $product->images ? collect($product->images)->map(function ($image) {
                return asset('storage/' . $image);
            })->toArray() : [],
            'rating' => round($averageRating, 1),
            'reviewCount' => $ratingCount,
            'stock' => $product->stock,
            'category' => $product->category ? $product->category->name : 'Uncategorized',
            'category_slug' => $product->category?->slug,
            'brand' => $product->product_details['brand'] ?? config('app.name'),
            'weight' => $product->product_details['weight'] ?? '1 kg',
            'dimensions' => $product->product_details['dimensions'] ?? '10 x 10 x 10 cm',
            'warranty' => $product->product_details['warranty'] ?? '1 tahun',
            'seller' => config('store.seller'),
            'productDetails' => $product->product_details ?? [],
            'specifications' => $product->specifications ?? [],
            'shopee_link' => $product->shopee_link,
            'reviews' => $ratings->map(function ($rating) {
                return [
                    'id' => $rating->id,
                    'user' => $rating->is_anonymous ? 'Anonymous' : ($rating->user->name ?? 'User'),
                    'rating' => $rating->rating,
                    'comment' => $rating->comment,
                    'date' => $rating->created_at->format('d M Y'),
                    'date_iso' => $rating->created_at->toDateString(),
                ];
            })->toArray()
        ];

        // Get related products from same category
        $relatedProducts = Product::with('category')
            ->active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get()
            ->map(function ($relatedProduct) {
                /** @var User|null $user */
                $user = Auth::user();
                $isLiked = false;
                if ($user) {
                    $isLiked = $user->likedProducts()->where('product_id', $relatedProduct->id)->exists();
                }
                
                return [
                    'id' => $relatedProduct->id,
                    'name' => $relatedProduct->name,
                    'slug' => $relatedProduct->slug,
                    'description' => $relatedProduct->description,
                    'price' => $relatedProduct->price,
                    'original_price' => $relatedProduct->original_price,
                    'image' => $relatedProduct->image ? asset('storage/' . $relatedProduct->image) : '/images/placeholder-product.svg',
                    'stock' => $relatedProduct->stock,
                    'isLiked' => $isLiked,
                    'category' => [
                        'id' => $relatedProduct->category->id,
                        'name' => $relatedProduct->category->name,
                        'slug' => $relatedProduct->category->slug,
                    ],
                ];
            });

        return Inertia::render('Products/Show', [
            'product' => $formattedProduct,
            'relatedProducts' => $relatedProducts,
            'whatsapp' => [
                'number' => \App\Helpers\WhatsAppHelper::getWhatsAppNumber(),
                'business_name' => \App\Helpers\WhatsAppHelper::getBusinessName(),
                'product_inquiry_url' => \App\Helpers\WhatsAppHelper::generateProductInquiryUrl($product, 1)
            ]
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