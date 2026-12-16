<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // Integer & dibatasi: per_page maksimal 50 agar tidak bisa memuat seluruh tabel
        $page = max(1, (int) $request->get('page', 1));
        $perPage = min(50, max(1, (int) $request->get('per_page', 10)));
        $excludeFeatured = filter_var($request->get('exclude_featured', false), FILTER_VALIDATE_BOOLEAN);

        $query = Product::with('category')
            ->where('is_active', true);

        // Exclude featured products if requested
        if ($excludeFeatured) {
            $query->where('is_featured', false);
        }

        $products = $query->orderBy('id', 'asc') // Gunakan urutan yang konsisten
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'description' => $product->excerpt(),
                    'price' => $product->sellingPrice(),
                    'image' => $product->image ? asset('storage/' . $product->image) : asset('images/placeholder-product.svg'),
                    'stock' => $product->availableStock() ?? 0,
                    'category' => [
                        'id' => $product->category?->id,
                        'name' => $product->category?->name,
                    ],
                ];
            });

        return response()->json([
            'products' => $products,
            'has_more' => $products->count() === $perPage,
        ]);
    }
}
