<?php

use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

function makeProduct(array $attrs = []): Product
{
    $category = Category::query()->first() ?? Category::create(['name' => 'Cetak', 'slug' => 'cetak', 'is_active' => true]);

    return Product::create(array_merge([
        'name' => 'Brosur ' . uniqid(),
        'description' => 'Brosur A5',
        'price' => 1500,
        'stock' => 100,
        'category_id' => $category->id,
        'is_active' => true,
    ], $attrs));
}

test('made-to-order product can be added beyond its stock number', function () {
    $product = makeProduct(['stock' => 5, 'made_to_order' => true]);

    $this->postJson('/cart', ['product_id' => $product->id, 'quantity' => 500])
        ->assertOk()
        ->assertJsonPath('cartItem.quantity', 500)
        ->assertJsonPath('cartItem.status', 'available');
});

test('stock-tracked product is still capped at its stock', function () {
    $product = makeProduct(['stock' => 100]);

    $this->postJson('/cart', ['product_id' => $product->id, 'quantity' => 500])
        ->assertOk()
        ->assertJsonPath('cartItem.quantity', 100);
});

test('made-to-order product with zero stock is still buyable', function () {
    $product = makeProduct(['stock' => 0, 'made_to_order' => true]);

    $this->postJson('/cart', ['product_id' => $product->id, 'quantity' => 10])
        ->assertOk()
        ->assertJsonPath('cartItem.quantity', 10);
});

test('cart count counts products, not pieces', function () {
    $a = makeProduct(['made_to_order' => true]);
    $b = makeProduct();

    $r1 = $this->postJson('/cart', ['product_id' => $a->id, 'quantity' => 100]);
    $cookie = $r1->getCookie('guest_session_id', false)->getValue();
    $this->withHeader('X-Session-Id', $cookie)->postJson('/cart', ['product_id' => $b->id, 'quantity' => 1])->assertOk();

    $this->withHeader('X-Session-Id', $cookie)->getJson('/cart/count')->assertJson(['count' => 2]);
});

test('availableStock and tracksStock follow the flag', function () {
    expect(makeProduct(['stock' => 7])->availableStock())->toBe(7)
        ->and(makeProduct(['stock' => 7, 'made_to_order' => true])->availableStock())->toBe(Product::MADE_TO_ORDER_LIMIT)
        ->and(makeProduct(['made_to_order' => true])->tracksStock())->toBeFalse()
        ->and(makeProduct()->tracksStock())->toBeTrue();
});

test('cancelling an order restocks tracked products but leaves made-to-order stock alone', function () {
    $tracked = makeProduct(['stock' => 10]);
    $mto = makeProduct(['stock' => 0, 'made_to_order' => true]);

    $order = \App\Models\Order::create([
        'order_number' => 'TEST-' . uniqid(),
        'guest_name' => 'Uji',
        'guest_phone' => '080000000000',
        'total' => 10000,
        'status' => 'pending',
        'payment_method' => 'bank_transfer',
        'shipping_address' => [],
    ]);
    $order->items()->create(['product_id' => $tracked->id, 'quantity' => 3, 'price' => 1500]);
    $order->items()->create(['product_id' => $mto->id, 'quantity' => 500, 'price' => 1500]);

    $order->update(['status' => 'cancelled']);

    expect($tracked->fresh()->stock)->toBe(13)
        ->and($mto->fresh()->stock)->toBe(0);
});

test('admin can switch a product to made-to-order without sending stock, and back', function () {
    $admin = \App\Models\User::factory()->create(['is_admin' => true]);
    $product = makeProduct(['stock' => 40]);
    $base = [
        '_method' => 'PUT',
        'name' => $product->name,
        'description' => 'Brosur A5',
        'category_id' => $product->category_id,
        'price' => 1500,
        'original_price' => '',
        'weight' => '',
        'shopee_link' => '',
        'status' => 'active',
        'is_featured' => '0',
    ];

    $this->actingAs($admin)->post("/admin/products/{$product->id}", $base + ['made_to_order' => '1'])
        ->assertSessionHasNoErrors();
    expect($product->fresh()->made_to_order)->toBeTrue()->and($product->fresh()->stock)->toBe(40);

    // Kembali ke stok biasa: stok wajib diisi
    $this->actingAs($admin)->post("/admin/products/{$product->id}", $base + ['made_to_order' => '0'])
        ->assertSessionHasErrors('stock');
    $this->actingAs($admin)->post("/admin/products/{$product->id}", $base + ['made_to_order' => '0', 'stock' => '250'])
        ->assertSessionHasNoErrors();
    expect($product->fresh()->made_to_order)->toBeFalse()->and($product->fresh()->stock)->toBe(250);
});
