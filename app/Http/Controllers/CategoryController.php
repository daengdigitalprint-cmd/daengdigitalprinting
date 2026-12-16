<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends Controller
{
    public function index(): Response
    {
        $categories = Category::active()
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

        return Inertia::render('Categories/Index', [
            'categories' => $categories,
        ]);
    }

    public function show(Category $category): Response
    {
        $category->load(['products' => function ($query) {
            $query->active();
        }]);

        return Inertia::render('Categories/Show', [
            'category' => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'description' => $category->description,
                'image' => $category->image ? asset('storage/' . $category->image) : '/images/placeholder-category.svg',
                'products' => $category->products->map(function ($product) {
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'slug' => $product->slug,
                        'description' => $product->excerpt(),
                        'price' => $product->sellingPrice(),
                        'image' => $product->image ? asset('storage/' . $product->image) : null,
                        'stock' => $product->availableStock() ?? 0,
                    ];
                }),
            ],
        ])->withViewData([
            'meta' => [
                'title' => $category->name . ' Makassar - Cetak ' . $category->name . ' Murah - ' . config('app.name'),
                'description' => \Illuminate\Support\Str::limit(trim(strip_tags($category->description ?? '')) ?: 'Cetak ' . $category->name . ' di Makassar dengan harga terjangkau. Pesan online, ambil di toko atau kirim ke alamat Anda.', 157),
                'image' => $category->image ? asset('storage/' . $category->image) : asset('images/placeholder-category.svg'),
                'url' => route('categories.show', $category->slug),
            ]
        ]);
    }

    public function popular(): Response
    {
        $categories = Category::active()
            ->popular()
            ->take(4)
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

        return Inertia::render('Categories/Popular', [
            'categories' => $categories,
        ]);
    }
} 