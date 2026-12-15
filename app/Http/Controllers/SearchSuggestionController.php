<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Saran untuk kolom cari di header HP: kategori populer saat kolom kosong,
 * kategori dan produk yang cocok saat pembeli mengetik.
 */
class SearchSuggestionController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $q = trim(mb_substr((string) $request->query('q', ''), 0, 60));

        if (mb_strlen($q) < 2) {
            return response()->json(['popular' => $this->popularCategories()]);
        }

        $like = '%' . addcslashes($q, '%_\\') . '%';

        $categories = Category::active()
            ->where('name', 'like', $like)
            ->orderBy('name')
            ->limit(3)
            ->get(['id', 'name', 'slug'])
            ->map(fn (Category $c) => ['name' => $c->name, 'url' => '/categories/' . $c->slug]);

        $products = Product::active()
            ->where('name', 'like', $like)
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->limit(6)
            ->get(['id', 'name', 'slug', 'price', 'image', 'is_digital'])
            ->map(fn (Product $p) => [
                'name' => $p->name,
                'price' => (float) $p->price,
                'image' => $p->image_url,
                'url' => ($p->is_digital ? '/digital-products/' : '/products/') . $p->slug,
            ]);

        return response()->json(['categories' => $categories, 'products' => $products]);
    }

    private function popularCategories(): array
    {
        return Cache::remember('search_popular_categories', 600, fn () => Category::active()
            ->withCount(['products' => fn ($query) => $query->active()])
            ->orderByDesc('products_count')
            ->orderBy('name')
            ->limit(6)
            ->get(['id', 'name', 'slug'])
            ->filter(fn (Category $c) => $c->products_count > 0)
            ->map(fn (Category $c) => ['name' => $c->name, 'url' => '/categories/' . $c->slug])
            ->values()
            ->all());
    }
}
