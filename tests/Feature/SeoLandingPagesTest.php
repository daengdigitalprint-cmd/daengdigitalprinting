<?php

use App\Models\Category;
use App\Models\Product;
use Inertia\Testing\AssertableInertia as Assert;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

function landingProduct(string $name, Category $category, bool $active = true): Product
{
    return Product::create([
        'name' => $name,
        'description' => $name,
        'price' => 80000,
        'stock' => 10,
        'category_id' => $category->id,
        'is_active' => $active,
        'weight' => 100,
    ]);
}

test('the wedding banner page shows wedding products when there are any', function () {
    $category = Category::create(['name' => 'Banner', 'slug' => 'banner', 'is_active' => true]);
    landingProduct('Backdrop Pelaminan Wedding', $category);
    landingProduct('Banner Wisuda Netflix', $category);
    landingProduct('Banner Wedding Lama', $category, active: false);

    $this->get('/banner-wedding-makassar')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('BannerWeddingMakassar')
            ->has('products', 1)
            ->where('products.0.name', 'Backdrop Pelaminan Wedding')
            ->where('productsTitle', 'Produk Banner untuk Acara Pernikahan'));
});

test('without wedding products it falls back to general banners, never graduation banners', function () {
    $category = Category::create(['name' => 'Banner', 'slug' => 'banner', 'is_active' => true]);
    landingProduct('Banner Promosi Toko', $category);
    landingProduct('Banner Wisuda Netflix', $category);

    $this->get('/banner-wedding-makassar')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('products', 1)
            ->where('products.0.name', 'Banner Promosi Toko')
            ->where('productsTitle', 'Pilihan Banner & Spanduk'));
});

test('the graduation banner page lists graduation products', function () {
    $category = Category::create(['name' => 'X-Banner', 'slug' => 'x-banner', 'is_active' => true]);
    landingProduct('X-Banner Wisuda Upin Ipin', $category);
    landingProduct('Brosur A5', $category);

    $this->get('/banner-wisuda-makassar')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('BannerWisudaMakassar')
            ->has('products', 1)
            ->where('products.0.name', 'X-Banner Wisuda Upin Ipin'));
});

test('the sitemap lists the wedding banner page', function () {
    $this->get('/sitemap-pages.xml')
        ->assertOk()
        ->assertSee(route('banner-wedding-makassar'), false);
});

test('every service page renders with its own products and is in the sitemap', function () {
    $category = Category::create(['name' => 'Sticker', 'slug' => 'sticker', 'is_active' => true]);
    landingProduct('Cetak Stiker Label Bulat Chromo Makassar', $category);
    landingProduct('Buat Kartu Nama Makassar', $category);

    $this->get('/cetak-stiker-makassar')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('ServiceLanding')
            ->where('slug', 'cetak-stiker-makassar')
            ->where('page.name', 'Cetak Stiker Makassar')
            ->missing('page.terms')
            ->has('products', 1)
            ->where('products.0.name', 'Cetak Stiker Label Bulat Chromo Makassar')
            ->where('minPrice', 80000));

    $sitemap = $this->get('/sitemap-pages.xml')->assertOk();
    foreach (array_keys(\App\Support\ServiceLandings::all()) as $slug) {
        $this->get('/' . $slug)->assertOk();
        $sitemap->assertSee(route('service.' . $slug), false);
    }
});

test('the birthday banner page falls back to general banners, never graduation banners', function () {
    $category = Category::create(['name' => 'Banner', 'slug' => 'banner', 'is_active' => true]);
    landingProduct('Banner Promosi Toko', $category);
    landingProduct('Banner Wisuda Netflix', $category);

    $this->get('/banner-ulang-tahun-makassar')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('products', 1)
            ->where('products.0.name', 'Banner Promosi Toko')
            ->where('minPrice', null));
});

test('the blog draft seeder creates hidden drafts once', function () {
    \App\Models\User::factory()->create();

    $this->seed(\Database\Seeders\SeoBlogDraftsSeeder::class);
    $this->seed(\Database\Seeders\SeoBlogDraftsSeeder::class);

    expect(\App\Models\Blog::count())->toBe(4)
        ->and(\App\Models\Blog::where('status', 'draft')->count())->toBe(4)
        ->and(\App\Models\Blog::published()->count())->toBe(0);
    $this->get('/blog/cara-menyiapkan-file-desain-siap-cetak')->assertNotFound();
});
