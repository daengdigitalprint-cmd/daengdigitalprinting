<?php

/**
 * Script untuk regenerate Ziggy routes
 * Jalankan script ini di hosting untuk memperbaiki masalah route
 */

// Load Laravel
require_once __DIR__ . '/vendor/autoload.php';

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Detect environment and set appropriate URL
$isLocalhost = in_array($_SERVER['HTTP_HOST'] ?? '', ['localhost', '127.0.0.1', 'toko.test']) || 
               strpos($_SERVER['HTTP_HOST'] ?? '', '.test') !== false ||
               strpos($_SERVER['HTTP_HOST'] ?? '', '.local') !== false;

if ($isLocalhost) {
    $appUrl = 'https://toko.test';
    echo "Detected localhost environment, using URL: {$appUrl}\n";
} else {
    $appUrl = 'https://daengdigitalprinting.com';
    echo "Detected production environment, using URL: {$appUrl}\n";
}

// Set environment variables
putenv('APP_ENV=' . ($isLocalhost ? 'local' : 'production'));
putenv('APP_URL=' . $appUrl);

// Clear caches
echo "Clearing caches...\n";
Artisan::call('config:clear');
Artisan::call('route:clear');
Artisan::call('cache:clear');
Artisan::call('view:clear');

echo "Caches cleared successfully!\n";

// Skip ziggy:generate command since it has issues
echo "Skipping ziggy:generate due to configuration issues...\n";

// Create manual ziggy.js with all necessary routes
echo "Creating manual ziggy.js...\n";
$ziggyContent = "const Ziggy = " . json_encode([
    'url' => $appUrl,
    'port' => null,
    'defaults' => [],
    'routes' => [
        // Admin routes
        'admin.dashboard' => ['uri' => 'admin', 'methods' => ['GET', 'HEAD']],
        'admin.login' => ['uri' => 'admin/login', 'methods' => ['GET', 'HEAD']],
        'admin.logout' => ['uri' => 'admin/logout', 'methods' => ['POST']],
        
        // Banner routes
        'admin.banners.index' => ['uri' => 'admin/banners', 'methods' => ['GET', 'HEAD']],
        'admin.banners.create' => ['uri' => 'admin/banners/create', 'methods' => ['GET', 'HEAD']],
        'admin.banners.store' => ['uri' => 'admin/banners', 'methods' => ['POST']],
        'admin.banners.show' => ['uri' => 'admin/banners/{banner}', 'methods' => ['GET', 'HEAD'], 'parameters' => ['banner']],
        'admin.banners.edit' => ['uri' => 'admin/banners/{banner}/edit', 'methods' => ['GET', 'HEAD'], 'parameters' => ['banner']],
        'admin.banners.update' => ['uri' => 'admin/banners/{banner}', 'methods' => ['PUT', 'PATCH'], 'parameters' => ['banner']],
        'admin.banners.destroy' => ['uri' => 'admin/banners/{banner}', 'methods' => ['DELETE'], 'parameters' => ['banner']],
        
        // Product routes
        'admin.products.index' => ['uri' => 'admin/products', 'methods' => ['GET', 'HEAD']],
        'admin.products.create' => ['uri' => 'admin/products/create', 'methods' => ['GET', 'HEAD']],
        'admin.products.store' => ['uri' => 'admin/products', 'methods' => ['POST']],
        'admin.products.show' => ['uri' => 'admin/products/{product}', 'methods' => ['GET', 'HEAD'], 'parameters' => ['product']],
        'admin.products.edit' => ['uri' => 'admin/products/{product}/edit', 'methods' => ['GET', 'HEAD'], 'parameters' => ['product']],
        'admin.products.update' => ['uri' => 'admin/products/{product}', 'methods' => ['PUT', 'PATCH'], 'parameters' => ['product']],
        'admin.products.destroy' => ['uri' => 'admin/products/{product}', 'methods' => ['DELETE'], 'parameters' => ['product']],
        
        // Order routes
        'admin.orders.index' => ['uri' => 'admin/orders', 'methods' => ['GET', 'HEAD']],
        'admin.orders.show' => ['uri' => 'admin/orders/{id}', 'methods' => ['GET', 'HEAD'], 'parameters' => ['id']],
        'admin.orders.update-status' => ['uri' => 'admin/orders/{id}/status', 'methods' => ['PATCH'], 'parameters' => ['id']],
        
        // Category routes
        'admin.categories.index' => ['uri' => 'admin/categories', 'methods' => ['GET', 'HEAD']],
        'admin.categories.create' => ['uri' => 'admin/categories/create', 'methods' => ['GET', 'HEAD']],
        'admin.categories.store' => ['uri' => 'admin/categories', 'methods' => ['POST']],
        'admin.categories.show' => ['uri' => 'admin/categories/{category}', 'methods' => ['GET', 'HEAD'], 'parameters' => ['category']],
        'admin.categories.edit' => ['uri' => 'admin/categories/{category}/edit', 'methods' => ['GET', 'HEAD'], 'parameters' => ['category']],
        'admin.categories.update' => ['uri' => 'admin/categories/{category}', 'methods' => ['PUT', 'PATCH'], 'parameters' => ['category']],
        'admin.categories.destroy' => ['uri' => 'admin/categories/{category}', 'methods' => ['DELETE'], 'parameters' => ['category']],
        
        // Other admin routes
        'admin.promos.index' => ['uri' => 'admin/promos', 'methods' => ['GET', 'HEAD']],
        'admin.flash-sales.index' => ['uri' => 'admin/flash-sales', 'methods' => ['GET', 'HEAD']],
        'admin.digital-products.index' => ['uri' => 'admin/digital-products', 'methods' => ['GET', 'HEAD']],
        'admin.blogs.index' => ['uri' => 'admin/blogs', 'methods' => ['GET', 'HEAD']],
        'admin.sliders.index' => ['uri' => 'admin/sliders', 'methods' => ['GET', 'HEAD']],
        'admin.settings.index' => ['uri' => 'admin/settings', 'methods' => ['GET', 'HEAD']],
        'admin.bank-accounts.index' => ['uri' => 'admin/bank-accounts', 'methods' => ['GET', 'HEAD']],
        'admin.store-couriers.index' => ['uri' => 'admin/store-couriers', 'methods' => ['GET', 'HEAD']],
        
        // Web routes
        'home' => ['uri' => '/', 'methods' => ['GET', 'HEAD']],
        'products.index' => ['uri' => 'products', 'methods' => ['GET', 'HEAD']],
        'categories.index' => ['uri' => 'categories', 'methods' => ['GET', 'HEAD']],
        'cart.index' => ['uri' => 'cart', 'methods' => ['GET', 'HEAD']],
        'checkout.index' => ['uri' => 'checkout', 'methods' => ['GET', 'HEAD']],
        'orders.index' => ['uri' => 'orders', 'methods' => ['GET', 'HEAD']],
        'login' => ['uri' => 'login', 'methods' => ['GET', 'HEAD']],
        'register' => ['uri' => 'register', 'methods' => ['GET', 'HEAD']],
        'logout' => ['uri' => 'logout', 'methods' => ['POST']],
    ]
]) . ";\n\n";

// Add JavaScript code for browser compatibility
$ziggyContent .= "if (typeof window !== 'undefined' && typeof window.Ziggy !== 'undefined') {\n";
$ziggyContent .= "  Object.assign(Ziggy.routes, window.Ziggy.routes);\n";
$ziggyContent .= "}\n";
$ziggyContent .= "// Make Ziggy available globally\n";
$ziggyContent .= "if (typeof window !== 'undefined') {\n";
$ziggyContent .= "  window.Ziggy = Ziggy;\n";
$ziggyContent .= "}";

// Create the file
$result = file_put_contents(__DIR__ . '/public/ziggy.js', $ziggyContent);

if ($result !== false) {
    echo "Manual ziggy.js created successfully!\n";
    echo "File size: " . strlen($ziggyContent) . " bytes\n";
    echo "File location: " . __DIR__ . '/public/ziggy.js' . "\n";
    echo "Using URL: {$appUrl}\n";
} else {
    echo "Error: Failed to create ziggy.js file\n";
}

echo "Done! Please check public/ziggy.js file.\n";
