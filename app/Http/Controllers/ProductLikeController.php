<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Product;
use App\Models\ProductLike;
use Illuminate\Support\Facades\Auth;

class ProductLikeController extends Controller
{
    public function toggle(Request $request, $productId)
    {
        $user = Auth::user();
        $product = Product::findOrFail($productId);
        
        $existingLike = ProductLike::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->first();
        
        if ($existingLike) {
            // Unlike
            $existingLike->delete();
            $message = 'Produk dihapus dari favorit';
        } else {
            // Like
            ProductLike::create([
                'user_id' => $user->id,
                'product_id' => $productId,
            ]);
            $message = 'Produk ditambahkan ke favorit';
        }
        
        // Redirect back dengan flash message
        return redirect()->back()->with('success', $message);
    }

    public function index()
    {
        $user = Auth::user();
        
        $likedProducts = $user->likedProducts()
            ->with('category')
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'description' => $product->description,
                    'price' => $product->price,
                    'original_price' => $product->original_price,
                    'stock' => $product->stock,
                    'image' => $product->image ? asset('storage/' . $product->image) : '/images/placeholder-product.svg',
                    'category' => [
                        'id' => $product->category->id,
                        'name' => $product->category->name,
                        'slug' => $product->category->slug,
                    ],
                ];
            });

        return Inertia::render('LikedProducts/Index', [
            'likedProducts' => $likedProducts,
        ]);
    }
}
