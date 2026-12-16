<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\ProductLikeController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\ShippingController;
use App\Http\Controllers\DigitalProductController;
use App\Http\Controllers\StaticPageController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\NotFoundController;

// ============================================================================
// BUILD ASSETS ROUTES
// ============================================================================

Route::prefix('build/assets')->group(function () {
    Route::get('{file}', [AssetController::class, 'serveAsset'])
        ->where('file', '.*')
        ->name('assets.serve');
});

// ============================================================================
// PUBLIC ROUTES
// ============================================================================

// Custom 404 page route
Route::get('/404', [NotFoundController::class, 'index'])->name('404');

// Sitemap & SEO routes
Route::get('/sitemap.xml', [App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap.index');
Route::get('/sitemap-pages.xml', [App\Http\Controllers\SitemapController::class, 'pages'])->name('sitemap.pages');
Route::get('/sitemap-products.xml', [App\Http\Controllers\SitemapController::class, 'products'])->name('sitemap.products');
Route::get('/sitemap-categories.xml', [App\Http\Controllers\SitemapController::class, 'categories'])->name('sitemap.categories');
Route::get('/sitemap-blogs.xml', [App\Http\Controllers\SitemapController::class, 'blogs'])->name('sitemap.blogs');
Route::get('/sitemap-blog-categories.xml', [App\Http\Controllers\SitemapController::class, 'blogCategories'])->name('sitemap.blog-categories');
Route::get('/sitemap-digital-products.xml', [App\Http\Controllers\SitemapController::class, 'digitalProducts'])->name('sitemap.digital-products');
Route::get('/sitemap-promos.xml', [App\Http\Controllers\SitemapController::class, 'promos'])->name('sitemap.promos');
Route::get('/robots.txt', [App\Http\Controllers\SitemapController::class, 'robots'])->name('robots.txt');

Route::get('/', [HomeController::class, 'index'])->name('home');

// Product routes
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/featured', [ProductController::class, 'featured'])->name('products.featured');
Route::get('/api/search/suggest', \App\Http\Controllers\SearchSuggestionController::class)->middleware('throttle:60,1')->name('search.suggest');
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');

// /api/products (infinite scroll) didefinisikan di routes/api.php

// API routes for shipping (public). Memanggil API ongkir berbayar, jadi dibatasi
// 60 request/menit per IP agar kuota tidak bisa dihabiskan orang lain.
Route::middleware('throttle:60,1')->group(function () {
    Route::get('/api/shipping/provinces', [ShippingController::class, 'getProvinces']);
    Route::get('/api/shipping/cities', [ShippingController::class, 'getCities']);
    Route::get('/api/shipping/districts', [ShippingController::class, 'getDistricts']);
    Route::get('/api/shipping/subdistricts', [ShippingController::class, 'getSubdistricts']);
    Route::post('/api/shipping/calculate', [ShippingController::class, 'calculateShipping']);
    Route::get('/api/shipping/couriers', [ShippingController::class, 'getCouriers']);
    Route::get('/api/shipping/provider', [ShippingController::class, 'getShippingProvider']);

    // api.co.id shipping routes
    Route::post('/api/shipping/calculate-apicoid', [ShippingController::class, 'calculateShippingApiCoId']);
    Route::get('/api/shipping/villages', [ShippingController::class, 'searchVillages']);

    // Tarif kurir toko (butuh sesi untuk penawaran ongkir)
    Route::post('/api/store-couriers/shipping-methods', [\App\Http\Controllers\Api\StoreCourierController::class, 'getShippingMethods']);
});

// Category routes
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/popular', [CategoryController::class, 'popular'])->name('categories.popular');
Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])->name('categories.show');

// Promo routes
Route::get('/promo', [PromoController::class, 'index'])->name('promo.index');

// Digital Product routes
Route::get('/digital-products', [DigitalProductController::class, 'index'])->name('digital-products.index');
// "download-history" dan "download" bukan slug produk (rute itu didaftarkan di bawah)
Route::get('/digital-products/{product:slug}', [DigitalProductController::class, 'show'])
    ->where('product', '(?!download-history$|download$)[^/]+')
    ->name('digital-products.show');
// Unduh file: pemilik akun atau tamu yang sudah terverifikasi (lihat Order::scopeAccessibleBy)
Route::get('/digital-products/download/{product}', [DigitalProductController::class, 'download'])
    ->whereNumber('product')
    ->middleware('throttle:30,1')
    ->name('digital.download');

// Static Pages routes
Route::get('/about-us', [StaticPageController::class, 'aboutUs'])->name('about-us');
Route::get('/how-to-order', [StaticPageController::class, 'howToOrder'])->name('how-to-order');
Route::get('/shipping-info', [StaticPageController::class, 'shipping'])->name('shipping-info');
Route::get('/faqs', [StaticPageController::class, 'faqs'])->name('faqs');
// Pusat bantuan terbuka untuk semua pembeli, termasuk tamu
Route::get('/help', [HelpController::class, 'index'])->name('help.index');
Route::get('/privacy-policy', [StaticPageController::class, 'privacyPolicy'])->name('privacy-policy');
Route::get('/syarat-ketentuan', [StaticPageController::class, 'terms'])->name('terms');
Route::get('/kebijakan-refund', [StaticPageController::class, 'refundPolicy'])->name('refund-policy');
// Alamat pendek/umum yang sering diketik atau ditautkan
Route::permanentRedirect('/terms', '/syarat-ketentuan');
Route::permanentRedirect('/kebijakan-privasi', '/privacy-policy');
Route::permanentRedirect('/privacy', '/privacy-policy');
Route::permanentRedirect('/refund', '/kebijakan-refund');

// Banner Wisuda Makassar route
Route::get('/banner-wisuda-makassar', [StaticPageController::class, 'bannerWisudaMakassar'])->name('banner-wisuda-makassar');

// Banner Wedding Makassar route
Route::get('/banner-wedding-makassar', [StaticPageController::class, 'bannerWeddingMakassar'])->name('banner-wedding-makassar');

// Halaman layanan lokal (isi di App\Support\ServiceLandings)
foreach (array_keys(\App\Support\ServiceLandings::all()) as $serviceSlug) {
    Route::get('/' . $serviceSlug, [StaticPageController::class, 'service'])
        ->defaults('slug', $serviceSlug)
        ->name('service.' . $serviceSlug);
}

// Cetak Spanduk Online Makassar route
Route::get('/cetak-spanduk-online-makassar', [StaticPageController::class, 'cetakSpandukOnlineMakassar'])->name('cetak-spanduk-online-makassar');

// Cetak Brosur Murah Makassar route
Route::get('/cetak-brosur-murah-makassar', [StaticPageController::class, 'cetakBrosurMurahMakassar'])->name('cetak-brosur-murah-makassar');

// Checkout routes (public access)
Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout.index');
Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout.index.post');
Route::post('/checkout/validate-voucher', [OrderController::class, 'validateVoucher'])->name('checkout.validate-voucher');
Route::post('/checkout/items', [OrderController::class, 'checkoutItems'])->middleware('throttle:60,1')->name('checkout.items');

// Voucher routes (public access)
Route::get('/checkout/vouchers', [OrderController::class, 'vouchers'])->name('checkout.vouchers');

// Cart routes (public access - supports both guest and authenticated)
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');
Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
Route::put('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');

// Cart merge (authenticated - called after login to merge guest cart)
Route::post('/cart/merge', [CartController::class, 'mergeGuestCart'])->name('cart.merge')->middleware('auth');

// Guest order tracking (public - no auth required)
Route::get('/orders/tracking', [OrderController::class, 'tracking'])->name('orders.tracking');
Route::post('/orders/search', [OrderController::class, 'searchOrder'])->name('orders.search')->middleware('throttle:10,1');

// Detail pesanan & pembayaran: bisa diakses user login (pemilik) maupun tamu
// (session tamu yang sama, atau sudah diverifikasi lewat /orders/search).
// Kepemilikan dicek di controller.
Route::get('/orders/{order}', [OrderController::class, 'show'])->whereNumber('order')->name('orders.show');
Route::get('/orders/{order}/confirmation', [OrderController::class, 'confirmation'])->whereNumber('order')->name('orders.confirmation');
// Konfirmasi diterima: pemilik atau tamu yang berhak (dicek di controller)
Route::post('/orders/{order}/mark-delivered', [OrderController::class, 'markAsDelivered'])->whereNumber('order')->middleware('throttle:20,1')->name('orders.mark-delivered');
Route::post('/midtrans/create-transaction', [App\Http\Controllers\MidtransController::class, 'createTransaction'])->name('midtrans.create-transaction')->middleware('throttle:20,1');
Route::get('/midtrans/finish', [App\Http\Controllers\MidtransController::class, 'finish'])->name('midtrans.finish');
Route::get('/midtrans/unfinish', [App\Http\Controllers\MidtransController::class, 'unfinish'])->name('midtrans.unfinish');
Route::get('/midtrans/error', [App\Http\Controllers\MidtransController::class, 'error'])->name('midtrans.error');

// Order store (public - guest checkout)
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::post('/checkout/store', [OrderController::class, 'store'])->name('checkout.store');

// Authenticated user routes
Route::middleware(['ajax.auth'])->group(function () {
    // Order routes (authenticated)
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    
    // Rating routes
    Route::get('/rating/{order}', [App\Http\Controllers\RatingController::class, 'show'])->name('rating.show');
    Route::post('/rating/{order}', [App\Http\Controllers\RatingController::class, 'store'])->name('rating.store');
    
    // Transaction routes
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    
    // Help routes
    
    // Shipping routes
    Route::get('/shipping/provinces', [ShippingController::class, 'getProvinces'])->name('shipping.provinces');
    Route::get('/shipping/cities', [ShippingController::class, 'getCities'])->name('shipping.cities');
    Route::post('/shipping/calculate', [ShippingController::class, 'calculateShipping'])->name('shipping.calculate');
    
    // Digital Product routes (requires authentication)
    Route::get('/digital-products/download-history', [DigitalProductController::class, 'downloadHistory'])->name('digital.download-history');
    
    // Halaman pembayaran lama (metode bayar palsu, tanpa pesanan nyata).
    // Pembayaran sekarang lewat checkout, lalu halaman konfirmasi pesanan.
    Route::redirect('/payment', '/checkout')->name('payment.index');
    Route::redirect('/payment/confirmation', '/orders')->name('payment.confirmation');
    
    // Account routes
    Route::get('/account', [AccountController::class, 'index'])->name('account.index');
    Route::post('/profile/update-photo', [AccountController::class, 'updatePhoto'])->name('profile.update-photo');
    Route::put('/profile/update', [AccountController::class, 'updateProfile'])->name('profile.update');
    
    // Address routes
    Route::post('/addresses', [AddressController::class, 'store'])->name('addresses.store');
    Route::put('/addresses/{address}', [AddressController::class, 'update'])->name('addresses.update');
    Route::delete('/addresses/{address}', [AddressController::class, 'destroy'])->name('addresses.destroy');
    Route::patch('/addresses/{address}/primary', [AddressController::class, 'setPrimary'])->name('addresses.primary');
    
    // Product likes
    Route::post('/products/{product}/like', [ProductLikeController::class, 'toggle'])->whereNumber('product')->middleware('throttle:30,1')->name('products.like');
    Route::get('/liked-products', [ProductLikeController::class, 'index'])->name('liked-products.index');

    // Midtrans Payment (authenticated)
});

// Midtrans Notification Webhook (public - no auth required)
Route::post('/midtrans/notification', [App\Http\Controllers\MidtransController::class, 'notification'])->name('midtrans.notification');

// Settings routes (requires authentication)
Route::middleware(['auth'])->group(function () {
    Route::get('/settings', function () {
        return Inertia::render('Settings/Profile');
    })->name('settings.profile');
    
    Route::get('/settings/password', function () {
        return Inertia::render('Settings/Password');
    })->name('settings.password');
    
    Route::get('/settings/appearance', function () {
        return Inertia::render('Settings/Appearance');
    })->name('settings.appearance');
});

// Auth routes
require __DIR__.'/auth.php';

// Blog routes
require __DIR__.'/blog.php';

// Admin routes
require __DIR__.'/admin.php';

// No content here, just removing the duplicates

// URL yang tidak dikenal: tampilkan halaman 404 langsung dengan status 404
// (bukan redirect 302 ke /404 yang menjawab 200 / soft 404).
Route::fallback([NotFoundController::class, 'index']);


