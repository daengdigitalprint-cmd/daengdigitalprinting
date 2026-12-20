<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/products', [ProductController::class, 'index']);

// /api/store-couriers/shipping-methods dipindah ke routes/web.php: butuh sesi
// untuk menyimpan penawaran ongkir (App\Support\ShippingQuotes). 
// Server MCP kelola produk (Claude). Akses dengan token admin: php artisan mcp:token
Route::post('/mcp', [App\Http\Controllers\Api\McpController::class, 'handle'])
    ->middleware('throttle:120,1')
    ->name('mcp');
Route::get('/mcp', fn () => response()->json(['error' => 'Gunakan POST (MCP Streamable HTTP).'], 405)->header('Allow', 'POST'));
