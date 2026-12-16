<?php

use App\Models\BankAccount;
use App\Support\Payments;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

function sandboxKeys(): void
{
    config([
        'midtrans.server_key' => 'SB-Mid-server-test',
        'midtrans.client_key' => 'SB-Mid-client-test',
        'midtrans.is_production' => false,
    ]);
}

test('sandbox Midtrans is offered locally but not on the live site', function () {
    sandboxKeys();
    expect(Payments::midtransAvailable())->toBeTrue();

    app()->detectEnvironment(fn () => 'production');
    expect(Payments::midtransAvailable())->toBeFalse();

    config(['midtrans.is_production' => true]);
    expect(Payments::midtransAvailable())->toBeTrue();
});

test('template bank accounts are never offered', function () {
    $template = collect(config('store.placeholder_bank_accounts'))->last();
    BankAccount::create(['bank_name' => 'Bank BRI', 'account_number' => $template, 'account_name' => 'PT. TokoKu Indonesia', 'is_active' => true]);
    expect(Payments::hasManualTransfer())->toBeFalse();

    BankAccount::create(['bank_name' => 'Bank BRI', 'account_number' => '0123456789012', 'account_name' => 'Toko Asli', 'is_active' => true]);
    expect(Payments::hasManualTransfer())->toBeTrue();
});

test('setup issues list sandbox keys, missing bank account and WhatsApp on the live site', function () {
    sandboxKeys();
    config(['store.contact.whatsapp' => '6281234567890']);
    app()->detectEnvironment(fn () => 'production');

    $messages = collect(Payments::setupIssues())->pluck('message')->implode(' ');
    expect($messages)->toContain('sandbox')->toContain('rekening')->toContain('WhatsApp');
});

test('store pickup is offered only for the store city', function () {
    $mks = $this->postJson('/api/store-couriers/shipping-methods', ['weight' => 1, 'city' => 'Kota Makassar'])->assertOk()->json('methods');
    expect(collect($mks)->firstWhere('id', 'pickup'))->not->toBeNull()
        ->and(collect($mks)->firstWhere('id', 'pickup')['price'])->toBe(0)
        ->and(collect($mks)->firstWhere('id', 'pickup')['quote_id'])->not->toBeEmpty();

    $other = $this->postJson('/api/store-couriers/shipping-methods', ['weight' => 1, 'city' => 'Kota Bandung'])->assertOk()->json('methods');
    expect(collect($other)->firstWhere('id', 'pickup'))->toBeNull();
});

test('guest can order without email using store pickup; sandbox Midtrans is refused on the live site', function () {
    $category = \App\Models\Category::create(['name' => 'Cetak', 'slug' => 'cetak', 'is_active' => true]);
    $product = \App\Models\Product::create(['name' => 'Brosur', 'description' => 'A5', 'price' => 1500, 'stock' => 100, 'category_id' => $category->id, 'is_active' => true, 'weight' => 10]);
    $account = BankAccount::create(['bank_name' => 'Bank BRI', 'account_number' => '0123456789012', 'account_name' => 'Toko Asli', 'is_active' => true]);

    $quote = collect($this->postJson('/api/store-couriers/shipping-methods', ['weight' => 0.1, 'city' => 'Kota Makassar'])->json('methods'))->firstWhere('id', 'pickup');

    $payload = fn (string $method) => [
        'checkoutItems' => [['product' => ['id' => $product->id], 'quantity' => 10]],
        'shipping_address' => ['name' => 'Uji', 'phone' => '081200000000', 'address' => 'Jl. Uji 1', 'city' => 'Kota Makassar'],
        'guest_name' => 'Uji',
        'guest_phone' => '081200000000',
        'guest_email' => '',
        'payment_method' => $method,
        'midtrans_payment_type' => $method === 'midtrans' ? 'qris' : null,
        'bankAccount' => ['id' => $account->id],
        'shipping_method' => ['id' => 'pickup', 'quote_id' => $quote['quote_id']],
    ];

    $this->postJson('/checkout/store', $payload('bank_transfer'))->assertRedirectContains('/confirmation');
    $order = \App\Models\Order::latest('id')->first();
    expect($order->guest_email)->toBeNull()
        ->and($order->total)->toBe(15000)
        ->and($order->shipping_method['name'])->toBe('Ambil di toko');

    // Midtrans tidak tersedia (di situs live: kunci sandbox) -> pesanan Midtrans ditolak
    config(['midtrans.server_key' => '', 'midtrans.client_key' => '']);
    expect(Payments::midtransAvailable())->toBeFalse();
    $this->postJson('/checkout/store', $payload('midtrans'))->assertStatus(422);
    expect(\App\Models\Order::count())->toBe(1);
});

test('test mode lets the owner try sandbox Midtrans on the live site, clearly marked', function () {
    sandboxKeys();
    app()->detectEnvironment(fn () => 'production');
    expect(Payments::midtransAvailable())->toBeFalse()
        ->and(Payments::testMode())->toBeFalse();

    config(['midtrans.sandbox_on_live' => true]);
    expect(Payments::midtransAvailable())->toBeTrue()
        ->and(Payments::testMode())->toBeTrue()
        ->and(collect(Payments::setupIssues())->pluck('message')->first())->toContain('Mode uji coba');

    // Dengan kunci production, mode uji coba tidak berlaku lagi
    config(['midtrans.is_production' => true]);
    expect(Payments::testMode())->toBeFalse();
});
