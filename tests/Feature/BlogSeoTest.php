<?php

use App\Models\Blog;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

function seoBlog(array $extra = []): Blog
{
    return Blog::create(array_merge([
        'title' => 'Cetak Banner Wisuda di Makassar', 'slug' => 'cetak-banner-wisuda',
        'excerpt' => 'Ringkasan', 'content' => '<h2>Isi</h2><p>Teks</p>', 'status' => 'published',
        'published_at' => now()->subDay(), 'author_id' => User::factory()->create()->id,
    ], $extra));
}

test('blog index lists only categories that have articles', function () {
    $banner = Category::create(['name' => 'Banner', 'slug' => 'banner', 'is_active' => true]);
    Category::create(['name' => 'Kosong', 'slug' => 'kosong', 'is_active' => true]);
    seoBlog(['category_id' => $banner->id]);

    $this->get('/blog')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->has('categories', 1)->where('categories.0.slug', 'banner'));
});

test('article page sends ISO dates and related products', function () {
    $banner = Category::create(['name' => 'Banner', 'slug' => 'banner', 'is_active' => true]);
    Product::create(['name' => 'Banner Wisuda', 'slug' => 'banner-wisuda', 'description' => 'x', 'price' => 50000, 'stock' => 10, 'category_id' => $banner->id, 'is_active' => true, 'weight' => 100]);
    $blog = seoBlog(['category_id' => $banner->id]);

    $this->get('/blog/cetak-banner-wisuda')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('relatedProducts', 1)
            ->where('relatedProducts.0.slug', 'banner-wisuda')
            ->where('blog.published_at', $blog->published_at->toIso8601String()));
});

test('tag pages are noindex', function () {
    seoBlog(['meta_keywords' => 'Banner, Wisuda']);

    $this->get('/blog/tag/Banner')->assertOk()->assertSee('content="noindex, follow"', false);
});
