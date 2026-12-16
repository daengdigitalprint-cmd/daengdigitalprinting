<?php

use App\Models\StoreCourier;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

function courierAdmin(): User
{
    $user = User::factory()->create();
    $user->forceFill(['is_admin' => true])->save();

    return $user;
}

function courierFields(array $extra = []): array
{
    return array_merge([
        'name' => 'Kurir Daeng',
        'code' => 'daeng',
        'description' => 'Antar dalam kota',
        'base_price' => 10000,
        'price_per_kg' => 2000,
        'min_weight' => 0.1,
        'max_weight' => 20,
        'estimated_days' => '1',
        'is_active' => '1',
        'sort_order' => 0,
    ], $extra);
}

test('admin uploads a courier icon when creating a courier', function () {
    Storage::fake('public');

    $this->actingAs(courierAdmin())
        ->post('/admin/store-couriers', courierFields(['logo_file' => UploadedFile::fake()->image('kurir.png', 200, 200)]))
        ->assertRedirect('/admin/store-couriers')
        ->assertSessionHasNoErrors();

    $courier = StoreCourier::firstWhere('code', 'daeng');
    expect($courier->logo)->toStartWith('/storage/couriers/');
    Storage::disk('public')->assertExists(substr($courier->logo, strlen('/storage/')));
});

test('replacing or removing the icon deletes the old file; saving without changes keeps it', function () {
    Storage::fake('public');
    $admin = courierAdmin();
    $this->actingAs($admin)->post('/admin/store-couriers', courierFields(['logo_file' => UploadedFile::fake()->image('a.png')]));
    $courier = StoreCourier::firstWhere('code', 'daeng');
    $first = substr($courier->logo, strlen('/storage/'));

    // Simpan tanpa ganti ikon (form edit mengirim POST + _method=put)
    $this->actingAs($admin)->post("/admin/store-couriers/{$courier->id}", courierFields(['_method' => 'put', 'remove_logo' => '0', 'name' => 'Kurir Baru']))
        ->assertSessionHasNoErrors();
    expect($courier->fresh()->logo)->toBe('/storage/' . $first)->and($courier->fresh()->name)->toBe('Kurir Baru');

    $this->actingAs($admin)->post("/admin/store-couriers/{$courier->id}", courierFields(['_method' => 'put', 'logo_file' => UploadedFile::fake()->image('b.webp')]))
        ->assertSessionHasNoErrors();
    $second = substr($courier->fresh()->logo, strlen('/storage/'));
    Storage::disk('public')->assertMissing($first);
    Storage::disk('public')->assertExists($second);

    $this->actingAs($admin)->post("/admin/store-couriers/{$courier->id}", courierFields(['_method' => 'put', 'remove_logo' => '1']))
        ->assertSessionHasNoErrors();
    expect($courier->fresh()->logo)->toBeNull();
    Storage::disk('public')->assertMissing($second);
});

test('icons must be small PNG, JPG or WEBP images; SVG and scripts in the URL are refused', function () {
    Storage::fake('public');
    $admin = courierAdmin();

    $this->actingAs($admin)->post('/admin/store-couriers', courierFields(['logo_file' => UploadedFile::fake()->create('x.svg', 5, 'image/svg+xml')]))
        ->assertSessionHasErrors('logo_file');
    $this->actingAs($admin)->post('/admin/store-couriers', courierFields(['logo_file' => UploadedFile::fake()->image('big.png')->size(2048)]))
        ->assertSessionHasErrors('logo_file');
    $this->actingAs($admin)->post('/admin/store-couriers', courierFields(['logo' => 'javascript:alert(1)']))
        ->assertSessionHasErrors('logo');
    expect(StoreCourier::count())->toBe(0);
});

test('checkout shipping options include the courier icon', function () {
    StoreCourier::create(courierFields(['is_active' => true, 'logo' => '/storage/couriers/a.png']));

    $methods = app(\App\Services\StoreCourierService::class)->getShippingMethods(1);
    expect($methods[0]['logo'])->toBe('/storage/couriers/a.png');
});
