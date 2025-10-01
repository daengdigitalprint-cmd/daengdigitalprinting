<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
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
// BUILD ASSETS ROUTES - HIGHEST PRIORITY - MUST BE FIRST
// ============================================================================

// Specific routes for the exact files that are failing
Route::get('build/assets/app-Cijgvrkk.css', [AssetController::class, 'serveAsset'])
    ->defaults('file', 'app-Cijgvrkk.css')
    ->name('assets.app.css');

Route::get('build/assets/app-bgMWC41-.js', [AssetController::class, 'serveAsset'])
    ->defaults('file', 'app-bgMWC41-.js')
    ->name('assets.app.js');

// Generic asset serving routes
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

Route::get('/', [HomeController::class, 'index'])->name('home');

// Product routes
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/featured', [ProductController::class, 'featured'])->name('products.featured');
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');

// API routes for infinite scroll
Route::get('/api/products', [App\Http\Controllers\Api\ProductController::class, 'index'])->name('api.products.index');

// API routes for shipping (public)
Route::get('/api/shipping/provinces', [ShippingController::class, 'getProvinces']);
Route::get('/api/shipping/cities', [ShippingController::class, 'getCities']);
Route::get('/api/shipping/districts', [ShippingController::class, 'getDistricts']);
Route::get('/api/shipping/subdistricts', [ShippingController::class, 'getSubdistricts']);
Route::post('/api/shipping/calculate', [ShippingController::class, 'calculateShipping']);
Route::get('/api/shipping/couriers', [ShippingController::class, 'getCouriers']);

// Category routes
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/popular', [CategoryController::class, 'popular'])->name('categories.popular');
Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])->name('categories.show');

// Promo routes
Route::get('/promo', [PromoController::class, 'index'])->name('promo.index');

// Digital Product routes
Route::get('/digital-products', [DigitalProductController::class, 'index'])->name('digital-products.index');
Route::get('/digital-products/{product:slug}', [DigitalProductController::class, 'show'])->name('digital-products.show');

// Static Pages routes
Route::get('/about-us', [StaticPageController::class, 'aboutUs'])->name('about-us');
Route::get('/how-to-order', [StaticPageController::class, 'howToOrder'])->name('how-to-order');
Route::get('/shipping-info', [StaticPageController::class, 'shipping'])->name('shipping-info');
Route::get('/faqs', [StaticPageController::class, 'faqs'])->name('faqs');
Route::get('/privacy-policy', [StaticPageController::class, 'privacyPolicy'])->name('privacy-policy');

// Banner Wisuda Makassar route
Route::get('/banner-wisuda-makassar', function () {
    return Inertia::render('BannerWisudaMakassar');
})->name('banner-wisuda-makassar');

// Cetak Spanduk Online Makassar route
Route::get('/cetak-spanduk-online-makassar', function () {
    return Inertia::render('CetakSpandukOnlineMakassar');
})->name('cetak-spanduk-online-makassar');

// Cetak Brosur Murah Makassar route
Route::get('/cetak-brosur-murah-makassar', function () {
    return Inertia::render('CetakBrosurMurahMakassar');
})->name('cetak-brosur-murah-makassar');

// Checkout routes (public access)
Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout.index');
Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout.index.post');
Route::post('/checkout/validate-voucher', [OrderController::class, 'validateVoucher'])->name('checkout.validate-voucher');

// Voucher routes (public access)
Route::get('/checkout/vouchers', [OrderController::class, 'vouchers'])->name('checkout.vouchers');

// Cart routes (public access for viewing, auth required for actions)
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');

// Cart routes (requires authentication)
Route::middleware(['ajax.auth'])->group(function () {
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::put('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');
    
    // Order routes
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/confirmation', [OrderController::class, 'confirmation'])->name('orders.confirmation');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::post('/orders/{order}/mark-delivered', [OrderController::class, 'markAsDelivered'])->name('orders.mark-delivered');
    
    // Rating routes
    Route::get('/rating/{order}', [App\Http\Controllers\RatingController::class, 'show'])->name('rating.show');
    Route::post('/rating/{order}', [App\Http\Controllers\RatingController::class, 'store'])->name('rating.store');
    
    // Transaction routes
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    
    // Help routes
    Route::get('/help', [HelpController::class, 'index'])->name('help.index');
    
    // Order tracking routes
    Route::get('/orders/tracking', [OrderController::class, 'tracking'])->name('orders.tracking');
    Route::post('/orders/search', [OrderController::class, 'searchOrder'])->name('orders.search');
    
    // Shipping pages
    Route::get('/shipping/options', function () {
        return Inertia::render('Shipping/Options');
    })->name('shipping.options.page');
    
    // Shipping routes
    Route::get('/shipping/provinces', [ShippingController::class, 'getProvinces'])->name('shipping.provinces');
    Route::get('/shipping/cities', [ShippingController::class, 'getCities'])->name('shipping.cities');
    Route::post('/shipping/calculate', [ShippingController::class, 'calculateShipping'])->name('shipping.calculate');
    Route::get('/shipping/options', [ShippingController::class, 'getShippingOptions'])->name('shipping.options');
    Route::post('/shipping/track', [ShippingController::class, 'trackShipment'])->name('shipping.track');
    

    
    // Payment routes
    Route::post('/checkout/store', [OrderController::class, 'store'])->name('checkout.store');
    
    // Digital Product routes (requires authentication)
    Route::get('/digital-products/download/{product}', [DigitalProductController::class, 'download'])->name('digital.download');
    Route::get('/digital-products/download-history', [DigitalProductController::class, 'downloadHistory'])->name('digital.download-history');
    
    // Payment confirmation routes
    Route::get('/payment', [OrderController::class, 'payment'])->name('payment.index');
    Route::post('/payment', [OrderController::class, 'payment'])->name('payment.index.post');
    Route::get('/payment/confirmation', [PaymentController::class, 'confirmation'])->name('payment.confirmation');
    
    // Account routes
    Route::get('/account', [AccountController::class, 'index'])->name('account.index');
    Route::post('/profile/update-photo', [AccountController::class, 'updatePhoto'])->name('profile.update-photo');
    Route::put('/profile/update', [AccountController::class, 'updateProfile'])->name('profile.update');
    
    // Address routes
    Route::post('/addresses', [AddressController::class, 'store'])->name('addresses.store');
    Route::put('/addresses/{address}', [AddressController::class, 'update'])->name('addresses.update');
    Route::delete('/addresses/{address}', [AddressController::class, 'destroy'])->name('addresses.destroy');
    
    // Product likes
    Route::post('/products/{product}/like', [ProductLikeController::class, 'toggle'])->name('products.like');
    Route::get('/liked-products', [ProductLikeController::class, 'index'])->name('liked-products.index');
});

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

// SEO Sitemap routes
Route::get('/sitemap.xml', [App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap.index');
Route::get('/sitemap-pages.xml', [App\Http\Controllers\SitemapController::class, 'pages'])->name('sitemap.pages');
Route::get('/sitemap-products.xml', [App\Http\Controllers\SitemapController::class, 'products'])->name('sitemap.products');
Route::get('/sitemap-categories.xml', [App\Http\Controllers\SitemapController::class, 'categories'])->name('sitemap.categories');
Route::get('/sitemap-blogs.xml', [App\Http\Controllers\SitemapController::class, 'blogs'])->name('sitemap.blogs');
Route::get('/sitemap-blog-categories.xml', [App\Http\Controllers\SitemapController::class, 'blogCategories'])->name('sitemap.blog-categories');
Route::get('/sitemap-digital-products.xml', [App\Http\Controllers\SitemapController::class, 'digitalProducts'])->name('sitemap.digital-products');
Route::get('/sitemap-promos.xml', [App\Http\Controllers\SitemapController::class, 'promos'])->name('sitemap.promos');

// Robots.txt route
Route::get('/robots.txt', [App\Http\Controllers\SitemapController::class, 'robots'])->name('robots.txt');

// ============================================================================
// FALLBACK ROUTES - MUST BE LAST
// ============================================================================

// Fallback route for any missed asset requests
Route::fallback(function () {
    $path = request()->path();
    
    // Check if this is an asset request
    if (str_starts_with($path, 'build/assets/')) {
        $file = str_replace('build/assets/', '', $path);
        $assetPath = public_path("build/assets/{$file}");
        
        if (file_exists($assetPath)) {
            $extension = pathinfo($file, PATHINFO_EXTENSION);
            $mimeTypes = [
                'css' => 'text/css; charset=utf-8',
                'js' => 'application/javascript; charset=utf-8',
                'svg' => 'image/svg+xml',
                'woff' => 'font/woff',
                'woff2' => 'font/woff2',
            ];
            
            $mimeType = $mimeTypes[$extension] ?? 'application/octet-stream';
            
            return response()->file($assetPath, [
                'Content-Type' => $mimeType,
                'Cache-Control' => 'public, max-age=31536000',
                'X-Asset-Served-By' => 'Laravel-Fallback'
            ]);
        }
    }
    
    // Default 404 for non-asset requests - redirect to custom 404 page
    return redirect()->route('404');
});


