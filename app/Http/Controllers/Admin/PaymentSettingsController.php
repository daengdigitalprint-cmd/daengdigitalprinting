<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePaymentSettingsRequest;
use App\Support\EnvFile;
use App\Support\Payments;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Admin > Pengaturan > Pembayaran: kunci Midtrans, mode production/uji coba,
 * metode VA/QRIS yang ditawarkan, dan uji koneksi.
 */
class PaymentSettingsController extends Controller
{
    public function index(): Response
    {
        $serverKey = (string) config('midtrans.server_key');

        return Inertia::render('Admin/Settings/Payments', [
            'status' => Payments::status(),
            'form' => [
                'merchant_id' => (string) config('midtrans.merchant_id'),
                'client_key' => (string) config('midtrans.client_key'),
                'is_production' => (bool) config('midtrans.is_production'),
                'sandbox_on_live' => (bool) config('midtrans.sandbox_on_live'),
                'channels' => Payments::enabledChannels(),
            ],
            // Server key rahasia: hanya petunjuk awalan & 4 karakter terakhir
            'serverKeyHint' => $serverKey === '' ? null : Str::before($serverKey, '-server-') . '-server-••••' . substr($serverKey, -4),
            'channelOptions' => collect(Payments::CHANNELS)->map(fn ($label, $value) => ['value' => $value, 'label' => $label])->values(),
            'notificationUrl' => route('midtrans.notification'),
            'finishUrl' => route('midtrans.finish'),
            'isLiveSite' => app()->environment('production'),
        ]);
    }

    public function update(UpdatePaymentSettingsRequest $request): RedirectResponse
    {
        $production = $request->boolean('is_production');

        $values = [
            'MIDTRANS_MERCHANT_ID' => $request->input('merchant_id'),
            'MIDTRANS_CLIENT_KEY' => $request->input('client_key'),
            'MIDTRANS_IS_PRODUCTION' => $production ? 'true' : 'false',
            // Mode uji coba hanya berlaku untuk kunci sandbox
            'MIDTRANS_SANDBOX_ON_LIVE' => ! $production && $request->boolean('sandbox_on_live') ? 'true' : 'false',
            'MIDTRANS_ENABLED_CHANNELS' => implode(',', array_values(array_intersect(array_keys(Payments::CHANNELS), $request->input('channels', [])))),
        ];
        if ($request->filled('server_key')) {
            $values['MIDTRANS_SERVER_KEY'] = $request->input('server_key');
        }

        EnvFile::set($values);
        Artisan::call('config:clear');

        return redirect()->route('admin.settings.payments')->with('success', 'Pengaturan pembayaran disimpan.');
    }

    /**
     * Cek server key yang tersimpan ke API Midtrans: menanyakan status
     * transaksi yang pasti tidak ada. Kunci benar -> 404, kunci salah -> 401.
     */
    public function test(): JsonResponse
    {
        $serverKey = (string) config('midtrans.server_key');
        if ($serverKey === '') {
            return response()->json(['ok' => false, 'message' => 'Server Key belum diisi.']);
        }

        $production = (bool) config('midtrans.is_production');
        $base = $production ? 'https://api.midtrans.com' : 'https://api.sandbox.midtrans.com';
        $mode = $production ? 'production' : 'sandbox';

        try {
            $response = Http::withBasicAuth($serverKey, '')
                ->acceptJson()
                ->timeout(10)
                ->get($base . '/v2/cek-koneksi-' . Str::lower(Str::random(10)) . '/status');
        } catch (\Throwable $e) {
            Log::warning('Midtrans connection test failed', ['error' => $e->getMessage()]);

            return response()->json(['ok' => false, 'message' => 'Server tidak bisa menghubungi Midtrans. Coba lagi beberapa saat lagi.']);
        }

        $code = (string) ($response->json('status_code') ?? $response->status());

        return match ($code) {
            '404' => response()->json(['ok' => true, 'message' => "Terhubung. Server Key diterima Midtrans ({$mode})."]),
            '401' => response()->json(['ok' => false, 'message' => "Server Key ditolak Midtrans ({$mode}). Periksa kembali kunci dan pastikan mode production/sandbox sesuai."]),
            default => response()->json(['ok' => false, 'message' => 'Midtrans membalas: ' . Str::limit((string) ($response->json('status_message') ?? 'HTTP ' . $response->status()), 120)]),
        };
    }
}
