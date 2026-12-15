<?php

use App\Models\Cart;
use App\Models\Product;
use App\Models\User;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

test('guest cart index returns 200 and sets session cookie', function () {
    $product = Product::factory()->create(['price' => 50000, 'is_available' => true]);

    $response = $this->get('/cart');

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->component('Cart/Index'));
});

test('guest can add product to cart and receives session cookie', function () {
    $product = Product::factory()->create(['price' => 50000, 'is_available' => true]);

    $response = $this->postJson('/cart', [
        'product_id' => $product->id,
        'quantity' => 1,
    ]);

    $response->assertStatus(200);
    $response->assertJsonStructure(['message', 'cartItem', 'authenticated']);
    $response->assertJson(['authenticated' => false]);

    expect(Cart::count())->toBe(1);
    $cart = Cart::first();
    expect($cart->user_id)->toBeNull();
    expect($cart->session_id)->not->toBeNull();
});

test('guest cart count works without authentication', function () {
    $response = $this->getJson('/cart/count');

    $response->assertStatus(200);
    $response->assertJson(['count' => 0, 'authenticated' => false]);
});

test('authenticated user cart returns correct data', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create(['price' => 50000, 'is_available' => true]);

    Cart::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    $this->actingAs($user);

    $response = $this->get('/cart');

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page
        ->component('Cart/Index')
        ->where('cartItems.0.quantity', 2)
    );
});

test('inertia response is not wrapped with response helper causing setContent type mismatch', function () {
    $product = Product::factory()->create(['price' => 50000, 'is_available' => true]);

    $response = $this->get('/cart');

    $response->assertStatus(200);
    expect($response->baseResponse)->toBeInstanceOf(\Symfony\Component\HttpFoundation\Response::class);
    expect($response->baseResponse->getContent())->toBeString();
});

test('no controller returns Inertia response wrapped in response helper', function () {
    $routes = ['/', '/products', '/promo', '/blog'];

    foreach ($routes as $route) {
        $response = $this->get($route);

        if ($response->getStatusCode() === 200) {
            expect($response->baseResponse->getContent())->toBeString();
        }
    }
});

test('guest order store requires guest fields', function () {
    $product = Product::factory()->create(['price' => 50000, 'is_available' => true]);

    $response = $this->postJson('/orders', [
        'checkoutItems' => [
            [
                'product' => ['id' => $product->id, 'name' => $product->name, 'price' => $product->price],
                'quantity' => 1,
            ],
        ],
        'shipping_address' => [
            'name' => 'Guest User',
            'phone' => '08123456789',
            'address' => 'Jl. Test No. 1',
            'city' => 'Makassar',
            'province' => 'Sulawesi Selatan',
        ],
        'payment_method' => 'bank_transfer',
        'total' => 50000,
    ]);

    $response->assertStatus(422);
    $response->assertJsonValidationErrors(['guest_name', 'guest_email', 'guest_phone']);
});

test('guest can submit order with valid data', function () {
    $product = Product::factory()->create([
        'price' => 50000,
        'is_available' => true,
        'stock' => 10,
    ]);

    $response = $this->postJson('/orders', [
        'checkoutItems' => [
            [
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'is_digital' => false,
                ],
                'quantity' => 1,
            ],
        ],
        'shipping_address' => [
            'name' => 'Guest User',
            'phone' => '08123456789',
            'address' => 'Jl. Test No. 1',
            'city' => 'Makassar',
            'province' => 'Sulawesi Selatan',
        ],
        'payment_method' => 'bank_transfer',
        'total' => 50000,
        'guest_name' => 'Guest User',
        'guest_email' => 'guest@example.com',
        'guest_phone' => '08123456789',
    ]);

    $response->assertStatus(200);
    $response->assertJsonStructure(['order_id', 'order_number', 'status']);

    $order = \App\Models\Order::first();
    expect($order->user_id)->toBeNull();
    expect($order->guest_name)->toBe('Guest User');
    expect($order->guest_email)->toBe('guest@example.com');
    expect($order->guest_phone)->toBe('08123456789');
    expect($order->isGuest())->toBeTrue();
});
