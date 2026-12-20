<?php

use App\Models\Category;
use App\Models\McpToken;
use App\Models\Product;
use App\Models\User;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

function mcpAdminToken(bool $admin = true): string
{
    $user = User::factory()->create();
    $user->forceFill(['is_admin' => $admin])->save();

    return McpToken::issue($user, 'test')[1];
}

function mcpCall($test, string $token, string $method, array $params = [], int $id = 1)
{
    return $test->withToken($token)->postJson('/api/mcp', ['jsonrpc' => '2.0', 'id' => $id, 'method' => $method, 'params' => $params]);
}

test('mcp requires an admin token', function () {
    $this->postJson('/api/mcp', ['jsonrpc' => '2.0', 'id' => 1, 'method' => 'tools/list'])->assertStatus(401);
    $this->withToken('salah')->postJson('/api/mcp', ['jsonrpc' => '2.0', 'id' => 1, 'method' => 'tools/list'])->assertStatus(401);
    mcpCall($this, mcpAdminToken(false), 'tools/list')->assertStatus(401);
});

test('mcp handshake lists the product tools', function () {
    $token = mcpAdminToken();

    mcpCall($this, $token, 'initialize', ['protocolVersion' => '2025-06-18', 'capabilities' => (object) [], 'clientInfo' => ['name' => 't', 'version' => '1']])
        ->assertOk()->assertJsonPath('result.protocolVersion', '2025-06-18')->assertJsonPath('result.capabilities.tools.listChanged', false);
    $this->withToken($token)->postJson('/api/mcp', ['jsonrpc' => '2.0', 'method' => 'notifications/initialized'])->assertStatus(202);

    $names = collect(mcpCall($this, $token, 'tools/list')->json('result.tools'))->pluck('name')->all();
    expect($names)->toBe(['daftar_kategori', 'daftar_produk', 'baca_produk', 'buat_produk', 'ubah_produk', 'ubah_stok', 'ubah_status_produk']);
});

test('mcp creates a draft product, updates it and changes stock and status', function () {
    $token = mcpAdminToken();
    $category = Category::create(['name' => 'Banner', 'slug' => 'banner', 'is_active' => true]);
    Product::create(['name' => 'Banner Wisuda', 'slug' => 'banner-wisuda', 'description' => 'x', 'price' => 1, 'stock' => 1, 'category_id' => $category->id, 'is_active' => true]);

    $create = mcpCall($this, $token, 'tools/call', ['name' => 'buat_produk', 'arguments' => [
        'nama' => 'Banner Wisuda', 'kategori_id' => $category->id, 'harga' => 50000, 'harga_coret' => 65000,
        'deskripsi' => '<p>Banner wisuda flexi.</p>', 'stok' => 10, 'berat_gram' => 300,
    ]])->assertOk()->assertJsonPath('result.isError', false);

    $id = $create->json('result.structuredContent.produk.id');
    $product = Product::find($id);
    expect($product->slug)->toBe('banner-wisuda-2')
        ->and($product->is_active)->toBeFalse()
        ->and((int) $product->original_price)->toBe(65000)
        ->and((int) $product->weight)->toBe(300);

    mcpCall($this, $token, 'tools/call', ['name' => 'ubah_produk', 'arguments' => ['id' => $id, 'harga' => 45000]])
        ->assertJsonPath('result.structuredContent.diubah', ['harga']);
    mcpCall($this, $token, 'tools/call', ['name' => 'ubah_stok', 'arguments' => ['id' => $id, 'selisih' => -4]]);
    mcpCall($this, $token, 'tools/call', ['name' => 'ubah_status_produk', 'arguments' => ['id' => $id, 'aktif' => true]]);

    $product->refresh();
    expect((int) $product->price)->toBe(45000)->and((int) $product->stock)->toBe(6)->and($product->is_active)->toBeTrue();

    $list = mcpCall($this, $token, 'tools/call', ['name' => 'daftar_produk', 'arguments' => ['cari' => 'wisuda', 'status' => 'aktif']]);
    expect($list->json('result.structuredContent.total_produk'))->toBe(2);
});

test('mcp tool errors are reported to the model, not as server errors', function () {
    $token = mcpAdminToken();
    $category = Category::create(['name' => 'Banner', 'slug' => 'banner', 'is_active' => true]);

    mcpCall($this, $token, 'tools/call', ['name' => 'buat_produk', 'arguments' => ['nama' => 'X', 'kategori_id' => $category->id, 'harga' => 50000, 'harga_coret' => 40000, 'deskripsi' => 'x']])
        ->assertOk()->assertJsonPath('result.isError', true);
    mcpCall($this, $token, 'tools/call', ['name' => 'ubah_stok', 'arguments' => ['id' => 999, 'stok' => 1]])
        ->assertJsonPath('result.isError', true);
    mcpCall($this, $token, 'tools/call', ['name' => 'buat_produk', 'arguments' => ['nama' => 'X']])
        ->assertJsonPath('result.isError', true);
    mcpCall($this, $token, 'tools/call', ['name' => 'hapus_produk', 'arguments' => ['id' => 1]])
        ->assertJsonPath('error.code', -32602);
    expect(Product::count())->toBe(0);
});
