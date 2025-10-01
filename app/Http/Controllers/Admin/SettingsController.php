<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateWhatsAppSettingsRequest;
use App\Http\Requests\Admin\UpdateAppSettingsRequest;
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
                'message' => 'Error: ' . $e->getMessage()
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

    private function updateEnvironmentFile($key, $value)
    {
        $path = base_path('.env');
        
        if (file_exists($path)) {
            $content = file_get_contents($path);
            
            // Escape special characters
            $value = str_replace('"', '\\"', $value);
            
            // Check if key exists
            if (strpos($content, $key . '=') !== false) {
                // Update existing key
                $content = preg_replace(
                    '/^' . $key . '=.*/m',
                    $key . '="' . $value . '"',
                    $content
                );
            } else {
                // Add new key
                $content .= "\n" . $key . '="' . $value . '"';
            }
            
            file_put_contents($path, $content);
        }
    }
} 