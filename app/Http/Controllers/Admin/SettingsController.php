<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateWhatsAppSettingsRequest;
use App\Http\Requests\Admin\UpdateAppSettingsRequest;
use App\Http\Requests\Admin\UpdateMidtransSettingsRequest;
use App\Services\RajaOngkirService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Artisan;
use Inertia\Inertia;
use Inertia\Response;

class SettingsController extends Controller
{
    protected $rajaOngkirService;

    public function __construct(RajaOngkirService $rajaOngkirService)
    {
        $this->rajaOngkirService = $rajaOngkirService;
    }

    public function index(): Response
    {
        // Get RajaOngkir status
        try {
            $rajaOngkirStatus = $this->rajaOngkirService->getApiStatus();
        } catch (\Exception $e) {
            Log::error('Error getting RajaOngkir status: ' . $e->getMessage());
            $rajaOngkirStatus = [
                'enabled' => false,
                'connected' => false,
                'account_type' => 'Starter',
                'message' => 'Gagal memuat status RajaOngkir.'
            ];
        }

        return Inertia::render('Admin/Settings/Index', [
            'whatsapp' => [
                'number' => config('whatsapp.number'),
                'business_name' => config('whatsapp.business_name'),
            ],
            'app' => [
                'name' => config('app.name'),
                'url' => config('app.url'),
            ],
            'midtrans' => [
                'merchant_id' => config('midtrans.merchant_id'),
                'client_key' => config('midtrans.client_key'),
                'server_key' => config('midtrans.server_key'),
                'is_production' => config('midtrans.is_production'),
                'is_sanitized' => config('midtrans.is_sanitized'),
                'is_3ds' => config('midtrans.is_3ds'),
                'sandbox_on_live' => (bool) config('midtrans.sandbox_on_live'),
            ],
            'rajaOngkir' => $rajaOngkirStatus
        ]);
    }

    public function updateWhatsApp(UpdateWhatsAppSettingsRequest $request)
    {
        // Update .env file
        $this->updateEnvironmentFile('WHATSAPP_NUMBER', $request->whatsapp_number);
        $this->updateEnvironmentFile('WHATSAPP_BUSINESS_NAME', $request->business_name);

        // Clear config cache
        Artisan::call('config:clear');

        return redirect()->back()->with('success', 'Pengaturan WhatsApp berhasil diperbarui!');
    }

    public function updateApp(UpdateAppSettingsRequest $request)
    {
        // Update .env file
        $this->updateEnvironmentFile('APP_NAME', $request->app_name);
        $this->updateEnvironmentFile('APP_URL', $request->app_url);

        // Clear config cache
        Artisan::call('config:clear');

        return redirect()->back()->with('success', 'Pengaturan aplikasi berhasil diperbarui!');
    }

    public function updateMidtrans(UpdateMidtransSettingsRequest $request)
    {
        // Update .env file
        $this->updateEnvironmentFile('MIDTRANS_MERCHANT_ID', $request->merchant_id);
        $this->updateEnvironmentFile('MIDTRANS_CLIENT_KEY', $request->client_key);
        $this->updateEnvironmentFile('MIDTRANS_SERVER_KEY', $request->server_key);
        $this->updateEnvironmentFile('MIDTRANS_IS_PRODUCTION', $request->is_production ? 'true' : 'false');
        $this->updateEnvironmentFile('MIDTRANS_IS_SANITIZED', $request->is_sanitized ? 'true' : 'false');
        $this->updateEnvironmentFile('MIDTRANS_IS_3DS', $request->is_3ds ? 'true' : 'false');
        $this->updateEnvironmentFile('MIDTRANS_SANDBOX_ON_LIVE', $request->boolean('sandbox_on_live') ? 'true' : 'false');

        // Clear config cache
        Artisan::call('config:clear');

        return redirect()->back()->with('success', 'Pengaturan Midtrans berhasil diperbarui!');
    }

    private const ALLOWED_ENV_KEYS = [
        'WHATSAPP_NUMBER',
        'WHATSAPP_BUSINESS_NAME',
        'APP_NAME',
        'APP_URL',
        'MIDTRANS_MERCHANT_ID',
        'MIDTRANS_CLIENT_KEY',
        'MIDTRANS_SERVER_KEY',
        'MIDTRANS_IS_PRODUCTION',
        'MIDTRANS_IS_SANITIZED',
        'MIDTRANS_IS_3DS',
        'MIDTRANS_SANDBOX_ON_LIVE',
    ];

    private function updateEnvironmentFile($key, $value)
    {
        if (!in_array($key, self::ALLOWED_ENV_KEYS, true)) {
            Log::warning('Attempted to update disallowed .env key', ['key' => $key]);
            return;
        }

        $path = base_path('.env');

        if (!file_exists($path)) {
            return;
        }

        $content = file_get_contents($path);

        $value = str_replace(["\r", "\n"], '', $value);
        $value = str_replace('"', '\\"', $value);

        if (strpos($content, $key . '=') !== false) {
            $content = preg_replace(
                '/^' . preg_quote($key, '/') . '=.*/m',
                $key . '="' . $value . '"',
                $content
            );
        } else {
            $content .= "\n" . $key . '="' . $value . '"';
        }

        file_put_contents($path, $content);
    }
} 