<?php

use App\Models\BankAccount;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\StoreCourier;
use App\Models\User;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

function freeCourier(array $extra = []): StoreCourier
{
    return StoreCourier::create(array_merge([
        'name' => 'Kurir Daeng', 'code' => 'daeng', 'base_price' => 10000, 'price_per_kg' => 0,
        'min_weight' => 0, 'max_weight' => 50, 'estimated_days' => '1', 'is_active' => true,
        'free_shipping' => true, 'free_shipping_min_order' => 50000, 'free_shipping_city' => 'Makassar',
    ], $extra));
}

test('admin turns on free shipping with a minimum order and city', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();

    $this->actingAs($admin)->post('/admin/store-couriers', [
        'name' => 'Kurir Daeng', 'code' => 'daeng', 'base_price' => 10000, 'price_per_kg' => 0,
        'min_weight' => 0, 'max_weight' => 50, 'estimated_days' => '1', 'is_active' => '1', 'sort_order' => 0,
        'free_shipping' => '1', 'free_shipping_min_order' => '50000', 'free_shipping_city' => ' Makassar ',
    ])->assertSessionHasNoErrors();

    $courier = StoreCourier::firstWhere('code', 'daeng');
    expect($courier->free_shipping)->toBeTrue()
        ->and($courier->free_shipping_min_order)->toBe(50000)
        ->and($courier->free_shipping_city)->toBe('Makassar');
});

test('shipping is free only when the minimum order and city are met', function () {
    freeCourier();
    $methods = fn (int $subtotal, string $city) => collect($this->postJson('/api/store-couriers/shipping-methods', ['weight' => 1, 'city' => $city, 'subtotal' => $subtotal])->json('methods'))->firstWhere('id', 'store_daeng');

    $free = $methods(60000, 'Kota Makassar');
    expect($free['price'])->toBe(0)->and($free['original_price'])->toEqual(10000)->and($free['free_shipping'])->toBeTrue()
        ->and($free)->not->toHaveKey('free_shipping_min_order');

    $short = $methods(40000, 'Kota Makassar');
    expect((int) $short['price'])->toBe(10000)->and($short['note'])->toContain('min. belanja Rp 50.000');

    expect((int) $methods(60000, 'Kota Jakarta')['price'])->toBe(10000);
});

test('an order cannot keep free shipping when it no longer meets the conditions', function () {
    freeCourier();
    $category = Category::create(['name' => 'Cetak', 'slug' => 'cetak', 'is_active' => true]);
    $product = Product::create(['name' => 'Spanduk', 'description' => 'x', 'price' => 30000, 'stock' => 100, 'category_id' => $category->id, 'is_active' => true, 'weight' => 100]);
    $account = BankAccount::create(['bank_name' => 'Bank BRI', 'account_number' => '0123456789012', 'account_name' => 'Toko Asli', 'is_active' => true]);

    // Tarif gratis diminta dengan subtotal palsu Rp 60.000 dari browser
    $quote = collect($this->postJson('/api/store-couriers/shipping-methods', ['weight' => 1, 'city' => 'Kota Makassar', 'subtotal' => 60000])->json('methods'))->firstWhere('id', 'store_daeng');
    $payload = fn (int $qty, string $city) => [
        'checkoutItems' => [['product' => ['id' => $product->id], 'quantity' => $qty]],
        'shipping_address' => ['name' => 'Uji', 'phone' => '081200000000', 'address' => 'Jl. Uji 1', 'city' => $city],
        'guest_name' => 'Uji', 'guest_phone' => '081200000000', 'guest_email' => '',
        'payment_method' => 'bank_transfer', 'bankAccount' => ['id' => $account->id],
        'shipping_method' => ['id' => 'store_daeng', 'quote_id' => $quote['quote_id']],
    ];

    // Isi pesanan hanya Rp 30.000 -> ditolak
    $this->postJson('/checkout/store', $payload(1, 'Kota Makassar'))->assertStatus(422);
    // Alamat di luar Makassar -> ditolak
    $this->postJson('/checkout/store', $payload(2, 'Kota Jakarta'))->assertStatus(422);
    expect(Order::count())->toBe(0);

    // Memenuhi syarat -> ongkir Rp 0
    $this->postJson('/checkout/store', $payload(2, 'Kota Makassar'))->assertRedirectContains('/confirmation');
    expect(Order::latest('id')->first()->total)->toBe(60000);
});

test('product cards get the free shipping offer, refreshed when couriers change', function () {
    expect(StoreCourier::freeShippingOffer())->toBeNull();

    $courier = freeCourier(['free_shipping_city' => null]);
    expect(StoreCourier::freeShippingOffer())->toBe(['min_order' => 50000, 'city' => null]);

    $courier->update(['is_active' => false]);
    expect(StoreCourier::freeShippingOffer())->toBeNull();

    $courier->update(['is_active' => true]);
    $this->get('/')->assertInertia(fn ($page) => $page->where('freeShipping.min_order', 50000));
});
