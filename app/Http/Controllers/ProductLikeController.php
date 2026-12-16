<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductLike;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ProductLikeController extends Controller
{
    public function toggle(Request $request, $productId)
    {
        $user = Auth::user();
        $product = Product::findOrFail($productId);

        $existingLike = ProductLike::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->first();

        if ($existingLike) {
            // Menghapus favorit selalu boleh, termasuk produk yang sudah nonaktif
            $existingLike->delete();
            $message = 'Produk dihapus dari favorit';
        } else {
            // Produk nonaktif tidak bisa ditambahkan ke favorit
            abort_unless($product->is_active, 404);

            ProductLike::firstOrCreate([
                'user_id' => $user->id,
                'product_id' => $product->id,
            ]);
            $message = 'Produk ditambahkan ke favorit';
        }

        return redirect()->back()->with('success', $message);
    }

    public function index()
    {
        $user = Auth::user();

        // Hanya produk aktif, yang terakhir disukai di atas
        $likedProducts = $user->likedProducts()
            ->where('products.is_active', true)
            ->with('category:id,name,slug')
            ->orderByPivot('created_at', 'desc')
            ->get()
            ->map(function ($product) {
                $price = (float) $product->sellingPrice();
                $originalPrice = (float) ($product->strikePrice() ?? 0);

                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'price' => $price,
                    // Harga coret hanya jika memang lebih mahal dari harga jual
                    'original_price' => $originalPrice > $price ? $originalPrice : null,
                    'stock' => (int) $product->availableStock(),
                    'is_digital' => (bool) $product->is_digital,
                    'image' => $product->image ? asset('storage/' . $product->image) : '/images/placeholder-product.svg',
                    'category_name' => $product->category?->name,
                ];
            });

        return Inertia::render('LikedProducts/Index', [
            'likedProducts' => $likedProducts,
        ])->withViewData([
            'meta' => [
                'title' => 'Produk Favorit - ' . config('app.name'),
                'description' => 'Daftar produk favorit Anda di ' . config('app.name') . '.',
                'url' => route('liked-products.index'),
                'robots' => 'noindex, nofollow',
            ],
        ]);
    }
}
