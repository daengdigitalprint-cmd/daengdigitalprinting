<?php

use App\Models\Category;
use App\Models\MarketplaceReview;
use App\Models\Product;
use Inertia\Testing\AssertableInertia as Assert;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

test('shopee reviews are imported, masked and shown apart from site ratings', function () {
    $category = Category::create(['name' => 'Spanduk', 'slug' => 'spanduk', 'is_active' => true]);
    $product = Product::create([
        'name' => 'Spanduk', 'slug' => 'spanduk', 'description' => 'x', 'price' => 20000, 'stock' => 1,
        'category_id' => $category->id, 'is_active' => true, 'shopee_link' => 'https://shopee.co.id/product/1/2',
    ]);

    $file = tempnam(sys_get_temp_dir(), 'rev');
    file_put_contents($file, json_encode([[
        'product_id' => $product->id, 'rating' => 4.9, 'count' => 119,
        'reviews' => [
            ['author' => 'annisamusfira22', 'date' => '2024-02-22 21:46', 'variation' => 'Cetak Saja', 'stars' => 5, 'comment' => 'Bagus'],
            ['author' => 'u*****h', 'date' => '2026-02-19 12:42', 'variation' => '', 'stars' => 3, 'comment' => 'Lumayan'],
            ['author' => 'tanpa', 'date' => '2026-02-19 12:42', 'stars' => 5, 'comment' => ''],
        ],
    ]]));

    $this->artisan('reviews:import-marketplace', ['file' => $file])->assertSuccessful();
    $this->artisan('reviews:import-marketplace', ['file' => $file])->assertSuccessful(); // tidak dobel
    unlink($file);

    expect(MarketplaceReview::count())->toBe(2)
        ->and(MarketplaceReview::pluck('reviewer')->sort()->values()->all())->toBe(['a*****2', 'u*****h']);

    $this->get('/products/spanduk')->assertInertia(fn (Assert $page) => $page
        ->where('product.rating', 0)
        ->where('product.reviewCount', 0)
        ->where('product.marketplaceReviews.source', 'Shopee')
        ->where('product.marketplaceReviews.rating', 4.9)
        ->where('product.marketplaceReviews.count', 119)
        ->has('product.marketplaceReviews.items', 2)
    );
});

test('products without shopee ratings have no marketplace block', function () {
    $category = Category::create(['name' => 'Spanduk', 'slug' => 'spanduk', 'is_active' => true]);
    Product::create(['name' => 'Baru', 'slug' => 'baru', 'description' => 'x', 'price' => 1, 'stock' => 1, 'category_id' => $category->id, 'is_active' => true]);

    $this->get('/products/baru')->assertInertia(fn (Assert $page) => $page->where('product.marketplaceReviews', null));
});
