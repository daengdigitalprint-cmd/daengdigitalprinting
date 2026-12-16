<?php

use App\Models\BankAccount;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\StoreCourier;
use App\Models\User;
use App\Services\ApiCoIdShippingService;
use App\Support\Payments;
use Illuminate\Support\Facades\Http;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

function areaCourier(array $extra = []): StoreCourier
{
    return StoreCourier::create(array_merge([
        'name' => 'Daeng Kurir', 'code' => 'daeng', 'base_price' => 10000, 'price_per_kg' => 0,
        'min_weight' => 0, 'max_weight' => 50, 'estimated_days' => '1', 'is_active' => true,
        'service_area' => 'Makassar',
    ], $extra));
}

test('admin sets the service area of a store courier', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();

    $this->actingAs($admin)->post('/admin/store-couriers', [
        'name' => 'Daeng Kurir', 'code' => 'daeng', 'base_price' => 10000, 'price_per_kg' => 0,
        'min_weight' => 0, 'max_weight' => 50, 'estimated_days' => '1', 'is_active' => '1', 'sort_order' => 0,
        'service_area' => ' Makassar ',
    ])->assertSessionHasNoErrors();

    expect(StoreCourier::firstWhere('code', 'daeng')->service_area)->toBe('Makassar');
});

test('store couriers are only offered inside their service area', function () {
    areaCourier();
    areaCourier(['name' => 'Kurir Nasional', 'code' => 'nasional', 'service_area' => null]);
    $ids = fn (string $city) => collect($this->postJson('/api/store-couriers/shipping-methods', ['weight' => 1, 'city' => $city])->json('methods'))->pluck('id')->all();

    expect($ids('Kota Makassar'))->toContain('store_daeng', 'store_nasional')
        ->and($ids('Kota Jakarta Pusat'))->toContain('store_nasional')->not->toContain('store_daeng');
});

test('an order outside the service area is refused even with a valid quote', function () {
    areaCourier();
    $category = Category::create(['name' => 'Cetak', 'slug' => 'cetak', 'is_active' => true]);
    $product = Product::create(['name' => 'Spanduk', 'description' => 'x', 'price' => 30000, 'stock' => 100, 'category_id' => $category->id, 'is_active' => true, 'weight' => 100]);
    $account = BankAccount::create(['bank_name' => 'Bank BRI', 'account_number' => '0123456789012', 'account_name' => 'Toko Asli', 'is_active' => true]);

    // Tarif diminta untuk Makassar, lalu alamat pesanan diganti ke Jakarta
    $quote = collect($this->postJson('/api/store-couriers/shipping-methods', ['weight' => 1, 'city' => 'Kota Makassar'])->json('methods'))->firstWhere('id', 'store_daeng');
    $payload = fn (string $city) => [
        'checkoutItems' => [['product' => ['id' => $product->id], 'quantity' => 1]],
        'shipping_address' => ['name' => 'Uji', 'phone' => '081200000000', 'address' => 'Jl. Uji 1', 'city' => $city],
        'guest_name' => 'Uji', 'guest_phone' => '081200000000', 'guest_email' => '',
        'payment_method' => 'bank_transfer', 'bankAccount' => ['id' => $account->id],
        'shipping_method' => ['id' => 'store_daeng', 'quote_id' => $quote['quote_id']],
    ];

    $this->postJson('/checkout/store', $payload('Kota Jakarta Pusat'))->assertStatus(422);
    expect(Order::count())->toBe(0);

    $this->postJson('/checkout/store', $payload('Kota Makassar'))->assertRedirectContains('/confirmation');
    expect(Order::count())->toBe(1);
});

test('an exhausted api.co.id quota stops further calls and warns the admin', function () {
    config(['shipping.api_co_id_api_key' => 'test-key', 'shipping.api_co_id_enabled' => true]);
    Http::fake(['*/courier/v2/rates*' => Http::response([
        'current_tier' => 'free', 'error' => 'quota_exceeded', 'hit_limit' => 50, 'hits_used' => 50,
        'reset_at' => now()->addDays(5)->toIso8601String(),
    ], 429)]);

    $service = app(ApiCoIdShippingService::class);
    $first = $service->calculateCost('7371121005', '3171011001', 1);
    expect($first['success'])->toBeFalse()->and($first['unavailable'])->toBeTrue()->and($first['message'])->toContain('Kuota');

    $second = $service->calculateCost('7371121005', '3171011002', 1);
    expect($second['unavailable'])->toBeTrue();
    Http::assertSentCount(1);

    $issues = collect(Payments::setupIssues())->pluck('message')->implode(' ');
    expect($issues)->toContain('Kuota ongkir api.co.id habis')->toContain('50 dari 50');
});

test('api.co.id courier v2 rates become checkout options, cached per district', function () {
    config(['shipping.api_co_id_api_key' => 'test-key', 'shipping.api_co_id_enabled' => true]);
    Http::fake(['*/courier/v2/rates*' => Http::response(['is_success' => true, 'message' => 'Success', 'data' => [
        'quote_id' => 'q_1',
        'rates' => [
            ['courier_code' => 'jne', 'courier_name' => 'JNE Express', 'courier_image' => 'https://kurir.api.co.id/couriers/jne.png', 'service_code' => 'REG23', 'service_name' => 'REG', 'etd' => '2-3', 'normal_price' => 31000, 'price' => 26100, 'handling_fee' => 500],
            ['courier_code' => 'jne', 'courier_name' => 'JNE Express', 'service_code' => 'YES23', 'service_name' => 'YES', 'etd' => '1', 'normal_price' => 0, 'price' => 40000, 'handling_fee' => 0],
            ['courier_code' => 'x', 'courier_name' => 'Nol', 'service_code' => 'Z', 'service_name' => 'Z', 'etd' => '', 'price' => 0, 'handling_fee' => 0],
        ],
    ]])]);

    $service = app(ApiCoIdShippingService::class);
    $result = $service->calculateCost('7371121005', '3171011001', 1);

    expect($result['success'])->toBeTrue()->and($result['costs'])->toHaveCount(2);
    expect($result['costs'][0])->toMatchArray([
        'courier_code' => 'jne', 'service' => 'REG23', 'description' => 'JNE Express REG',
        'price' => 26600, 'normal_price' => 31000, 'etd' => '2-3 hari', 'logo' => 'https://kurir.api.co.id/couriers/jne.png',
    ]);
    Http::assertSent(fn ($request) => str_contains($request->url(), '/courier/v2/rates')
        && $request['origin_district_code'] === '737112' && $request['destination_district_code'] === '317101');

    // Desa lain di kecamatan yang sama: dari cache, tanpa panggilan baru
    $service->calculateCost('7371121005', '3171011099', 1);
    Http::assertSentCount(1);

    // Checkout: nama tarif berisi kurir + layanan
    $quotes = $this->postJson('/api/shipping/calculate-apicoid', ['origin_village_code' => '7371121005', 'destination_village_code' => '3171011001', 'weight' => 1])->json('costs');
    expect($quotes[0]['quote_id'])->toBeString();
    expect(session('shipping_quotes')[$quotes[0]['quote_id']]['name'])->toBe('JNE Express REG');
});
