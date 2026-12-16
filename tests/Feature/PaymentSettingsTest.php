<?php

use App\Models\User;
use App\Support\Payments;
use Illuminate\Support\Facades\Http;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

/**
 * Arahkan .env ke file sementara supaya tes tidak pernah mengubah .env asli.
 */
function tempEnv(string $content): string
{
    $dir = sys_get_temp_dir() . '/toko-env-' . uniqid();
    mkdir($dir);
    file_put_contents($dir . '/.env', $content);
    app()->useEnvironmentPath($dir);

    return $dir . '/.env';
}

function paymentAdmin(): User
{
    $user = User::factory()->create();
    $user->forceFill(['is_admin' => true])->save();

    return $user;
}

beforeEach(function () {
    config([
        'midtrans.merchant_id' => 'G000',
        'midtrans.client_key' => 'SB-Mid-client-old',
        'midtrans.server_key' => 'SB-Mid-server-oldsecret1234',
        'midtrans.is_production' => false,
        'midtrans.enabled_channels' => 'qris,bca_va,echannel,bni_va,bri_va',
    ]);
});

test('only admins can open the payment settings page, and the server key is never sent', function () {
    $this->get('/admin/settings/payments')->assertRedirect();
    $this->actingAs(User::factory()->create())->get('/admin/settings/payments')->assertStatus(403);

    $response = $this->actingAs(paymentAdmin())->get('/admin/settings/payments')->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->component('Admin/Settings/Payments')
        ->where('form.client_key', 'SB-Mid-client-old')
        ->where('serverKeyHint', 'SB-Mid-server-••••1234')
        ->where('form.channels', ['qris', 'bca_va', 'echannel', 'bni_va', 'bri_va']));
    expect($response->getContent())->not->toContain('oldsecret');
});

test('admin saves keys and channels to .env; empty server key keeps the stored one', function () {
    $path = tempEnv("APP_NAME=Toko\nMIDTRANS_SERVER_KEY=\"SB-Mid-server-oldsecret1234\"\nMIDTRANS_IS_PRODUCTION=false\n");

    $this->actingAs(paymentAdmin())->post('/admin/settings/payments', [
        'merchant_id' => 'G123456789',
        'client_key' => 'Mid-client-abc',
        'server_key' => 'Mid-server-xyz',
        'is_production' => true,
        'sandbox_on_live' => true,
        'channels' => ['bri_va', 'qris'],
    ])->assertRedirect('/admin/settings/payments')->assertSessionHasNoErrors();

    $env = file_get_contents($path);
    expect($env)->toContain('APP_NAME=Toko')
        ->toContain('MIDTRANS_MERCHANT_ID="G123456789"')
        ->toContain('MIDTRANS_SERVER_KEY="Mid-server-xyz"')
        ->toContain('MIDTRANS_IS_PRODUCTION="true"')
        // Mode uji coba tidak berlaku untuk kunci production
        ->toContain('MIDTRANS_SANDBOX_ON_LIVE="false"')
        ->toContain('MIDTRANS_ENABLED_CHANNELS="qris,bri_va"');

    // Server key kosong = tidak diganti
    config(['midtrans.server_key' => 'SB-Mid-server-oldsecret1234']);
    $this->actingAs(paymentAdmin())->post('/admin/settings/payments', [
        'merchant_id' => 'G123456789',
        'client_key' => 'SB-Mid-client-abc',
        'server_key' => '',
        'is_production' => false,
        'sandbox_on_live' => true,
        'channels' => ['qris'],
    ])->assertSessionHasNoErrors();
    expect(file_get_contents($path))->toContain('MIDTRANS_SERVER_KEY="Mid-server-xyz"')->toContain('MIDTRANS_SANDBOX_ON_LIVE="true"');
});

test('keys that do not match the chosen mode, bad formats and no channels are refused', function () {
    $path = tempEnv("APP_NAME=Toko\n");

    $this->actingAs(paymentAdmin())->post('/admin/settings/payments', [
        'merchant_id' => 'G1',
        'client_key' => 'SB-Mid-client-abc',
        'server_key' => '',
        'is_production' => true,
        'channels' => ['qris'],
    ])->assertSessionHasErrors(['client_key', 'server_key']);

    $this->actingAs(paymentAdmin())->post('/admin/settings/payments', [
        'merchant_id' => 'G1',
        'client_key' => "abc\nAPP_KEY=x",
        'server_key' => 'SB-Mid-server-a',
        'is_production' => false,
        'channels' => [],
    ])->assertSessionHasErrors(['client_key', 'channels']);

    $this->actingAs(paymentAdmin())->post('/admin/settings/payments', [
        'merchant_id' => 'G1',
        'client_key' => 'SB-Mid-client-a',
        'server_key' => 'SB-Mid-server-a',
        'is_production' => false,
        'channels' => ['gopay'],
    ])->assertSessionHasErrors(['channels.0']);

    expect(file_get_contents($path))->toBe("APP_NAME=Toko\n");
});

test('checkout and Snap only offer the channels the admin enabled', function () {
    config(['midtrans.enabled_channels' => 'bca_va,qris']);
    expect(Payments::enabledChannels())->toBe(['qris', 'bca_va'])
        ->and(Payments::snapEnabledPayments('bca_va'))->toBe(['bca_va'])
        ->and(Payments::snapEnabledPayments('bca'))->toBe(['bca_va'])
        ->and(Payments::snapEnabledPayments('qris'))->toBe(['other_qris'])
        // Metode yang dimatikan: tawarkan yang masih aktif saja
        ->and(Payments::snapEnabledPayments('bri_va'))->toBe(['other_qris', 'bca_va'])
        ->and(Payments::snapEnabledPayments(null))->toBe(['other_qris', 'bca_va']);

    config(['midtrans.enabled_channels' => '']);
    expect(Payments::midtransAvailable())->toBeFalse()
        ->and(Payments::status()['midtrans'])->toBe('off');
});

test('connection test reports accepted and rejected server keys without revealing them', function () {
    Http::fake(['api.sandbox.midtrans.com/*' => Http::sequence()
        ->push(['status_code' => '404', 'status_message' => "Transaction doesn't exist."], 404)
        ->push(['status_code' => '401', 'status_message' => 'Unauthorized'], 401)]);

    $this->actingAs(paymentAdmin())->postJson('/admin/settings/payments/test')
        ->assertOk()->assertJson(['ok' => true]);

    $response = $this->actingAs(paymentAdmin())->postJson('/admin/settings/payments/test')->assertOk()->assertJson(['ok' => false]);
    expect($response->getContent())->not->toContain('oldsecret');
});
