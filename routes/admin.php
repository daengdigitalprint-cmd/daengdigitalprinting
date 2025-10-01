<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PromoController;
use App\Http\Controllers\Admin\FlashSaleController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\ShippingSettingsController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BankAccountController;
use App\Http\Controllers\Admin\DigitalProductController;
use App\Http\Controllers\Admin\StoreCourierController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BlogController;
use Illuminate\Support\Facades\Route;

// Admin Auth Routes (Public)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
});

// Admin Protected Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Products
    Route::resource('products', ProductController::class);
    
    // Test route untuk debug
    Route::post('products/{id}/test-update', [ProductController::class, 'testUpdate'])->name('products.test-update');
    
    // Debug route untuk storage
    Route::get('products/debug/storage', [ProductController::class, 'debugStorage'])->name('products.debug-storage');
    
    // Debug route untuk check file spesifik
    Route::get('products/debug/file/{filename}', [ProductController::class, 'checkFile'])->name('products.debug-file');

    // Orders
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{id}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');

    // Categories
    Route::resource('categories', CategoryController::class);

    // Promos
    Route::resource('promos', PromoController::class);

    // Flash Sales
    Route::resource('flash-sales', FlashSaleController::class);

    // Store Couriers
    Route::resource('store-couriers', StoreCourierController::class);
    Route::patch('store-couriers/{storeCourier}/toggle-status', [StoreCourierController::class, 'toggleStatus'])->name('store-couriers.toggle-status');

    // Settings
    Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('settings/whatsapp', [SettingsController::class, 'updateWhatsApp'])->name('settings.whatsapp');
    Route::post('settings/app', [SettingsController::class, 'updateApp'])->name('settings.app');
    
    // Shipping Settings
    Route::get('settings/shipping', [ShippingSettingsController::class, 'index'])->name('settings.shipping');
    Route::get('settings/shipping/config', [ShippingSettingsController::class, 'getSettings'])->name('settings.shipping.config');
    Route::post('settings/shipping', [ShippingSettingsController::class, 'saveSettings'])->name('settings.shipping.save');
    Route::post('settings/shipping/test', [ShippingSettingsController::class, 'testConnection'])->name('settings.shipping.test');
    Route::get('settings/shipping/provinces', [ShippingSettingsController::class, 'getProvinces'])->name('settings.shipping.provinces');
    Route::post('settings/shipping/cities', [ShippingSettingsController::class, 'getCities'])->name('settings.shipping.cities');
    Route::post('settings/shipping/calculate', [ShippingSettingsController::class, 'calculateShipping'])->name('settings.shipping.calculate');

    // Sliders
    Route::resource('sliders', SliderController::class);

    // Banners
    Route::resource('banners', BannerController::class);

    // Bank Accounts
    Route::resource('bank-accounts', BankAccountController::class);
    Route::get('bank-accounts/api/active', [BankAccountController::class, 'getActiveAccounts'])->name('bank-accounts.active');

    // Digital Products
    Route::resource('digital-products', DigitalProductController::class);
    Route::get('digital-products/{id}/download-stats', [DigitalProductController::class, 'downloadStats'])->name('digital-products.download-stats');
    
    // Test route untuk debug
    Route::post('digital-products/{id}/test-update', [DigitalProductController::class, 'testUpdate'])->name('digital-products.test-update');

    // Blog Management
    Route::resource('blogs', BlogController::class);
    Route::patch('blogs/{blog}/toggle-featured', [BlogController::class, 'toggleFeatured'])->name('blogs.toggle-featured');
    Route::patch('blogs/{blog}/update-status', [BlogController::class, 'updateStatus'])->name('blogs.update-status');
}); 