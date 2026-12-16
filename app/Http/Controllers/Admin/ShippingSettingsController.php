<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\RajaOngkirService;
use App\Services\ApiCoIdShippingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class ShippingSettingsController extends Controller
{
    protected $rajaOngkirService;
    protected $apiCoIdService;

    public function __construct(RajaOngkirService $rajaOngkirService, ApiCoIdShippingService $apiCoIdService)
    {
        $this->rajaOngkirService = $rajaOngkirService;
        $this->apiCoIdService = $apiCoIdService;
    }

    /**
     * Display shipping settings page
     */
    public function index()
    {
        return Inertia::render('Admin/Settings/Shipping');
    }

    /**
     * Get current shipping settings
     */
    public function getSettings()
    {
        $settings = [
            'shipping_api_provider' => config('shipping.shipping_api_provider', 'rajaongkir'),
            // API key tidak dikirim ke browser; cukup tanda sudah tersimpan atau belum.
            'rajaongkir_api_key' => '',
            'rajaongkir_api_key_set' => config('shipping.rajaongkir_api_key', '') !== '',
            'rajaongkir_base_url' => config('shipping.rajaongkir_base_url', 'https://api.rajaongkir.com'),
            'rajaongkir_type' => config('shipping.rajaongkir_type', 'starter'),
            'default_origin_city' => config('shipping.default_origin_city', ''),
            'default_origin_city_id' => config('shipping.default_origin_city_id', ''),
            'enable_rajaongkir' => config('shipping.enable_rajaongkir', true),
            'api_co_id_api_key' => '',
            'api_co_id_api_key_set' => config('shipping.api_co_id_api_key', '') !== '',
            'api_co_id_base_url' => config('shipping.api_co_id_base_url', 'https://use.api.co.id'),
            'api_co_id_enabled' => config('shipping.api_co_id_enabled', false),
            'api_co_id_origin_village_code' => config('shipping.api_co_id_origin_village_code', ''),
            'fallback_shipping_methods' => config('shipping.fallback_shipping_methods', true),
            'test_mode' => config('shipping.test_mode', false),
            'cache_duration' => config('shipping.cache_duration', 3600),
            'max_weight' => config('shipping.max_weight', 30),
            'insurance_enabled' => config('shipping.insurance_enabled', false),
            'insurance_rate' => config('shipping.insurance_rate', 0.5),
        ];

        return response()->json($settings);
    }

    /**
     * Save shipping settings
     */
    public function saveSettings(Request $request)
    {
        $hasRajaOngkirKey = config('shipping.rajaongkir_api_key', '') !== '';
        $hasApiCoIdKey = config('shipping.api_co_id_api_key', '') !== '';

        $validator = Validator::make($request->all(), [
            'shipping_api_provider' => 'required|in:rajaongkir,api_co_id',
            // API key boleh kosong = pakai yang sudah tersimpan
            'rajaongkir_api_key' => [
                'nullable', 'string', 'max:255',
                Rule::requiredIf(fn () => $request->input('shipping_api_provider') === 'rajaongkir' && !$hasRajaOngkirKey),
            ],
            'rajaongkir_base_url' => 'nullable|url',
            'rajaongkir_type' => 'nullable|in:starter,basic,pro',
            'default_origin_city' => 'nullable|string|max:255',
            'default_origin_city_id' => 'nullable|string|max:20',
            'enable_rajaongkir' => 'boolean',
            'api_co_id_api_key' => [
                'nullable', 'string', 'max:255',
                Rule::requiredIf(fn () => $request->input('shipping_api_provider') === 'api_co_id' && !$hasApiCoIdKey),
            ],
            'api_co_id_base_url' => 'nullable|url',
            'api_co_id_enabled' => 'boolean',
            'api_co_id_origin_village_code' => [
                'nullable', 'digits:10',
                Rule::requiredIf(fn () => $request->input('shipping_api_provider') === 'api_co_id'),
            ],
            'fallback_shipping_methods' => 'boolean',
            'test_mode' => 'boolean',
            'cache_duration' => 'integer|min:300|max:86400',
            'max_weight' => 'integer|min:1|max:100',
            'insurance_enabled' => 'boolean',
            'insurance_rate' => 'numeric|min:0|max:10',
        ], [], [
            'shipping_api_provider' => 'provider ongkir',
            'rajaongkir_api_key' => 'API key RajaOngkir',
            'rajaongkir_base_url' => 'Base URL RajaOngkir',
            'api_co_id_api_key' => 'API key api.co.id',
            'api_co_id_base_url' => 'Base URL api.co.id',
            'api_co_id_origin_village_code' => 'kode desa asal',
            'cache_duration' => 'durasi cache',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $this->saveConfigToFile($request->all());
            
            Cache::forget('shipping_settings');
            $this->refreshConfigCache();

            return response()->json([
                'success' => true,
                'message' => 'Pengaturan berhasil disimpan'
            ]);
        } catch (\Exception $e) {
            Log::error('Error saving shipping settings: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan pengaturan.'
            ], 500);
        }
    }

    /**
     * Test RajaOngkir connection
     */
    public function testConnection(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'api_key' => 'nullable|string',
            'base_url' => 'required|url',
            'type' => 'required|in:starter,basic,pro',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid'
            ], 422);
        }

        try {
            // Temporarily update config for testing
            config(['shipping.rajaongkir_api_key' => $request->input('api_key') ?: config('shipping.rajaongkir_api_key')]);
            config(['shipping.rajaongkir_base_url' => $request->base_url]);
            config(['shipping.rajaongkir_type' => $request->type]);

            $result = $this->rajaOngkirService->testConnection();
            
            return response()->json($result);
        } catch (\Exception $e) {
            Log::error('Error testing RajaOngkir connection: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menguji koneksi.'
            ]);
        }
    }

    /**
     * Get provinces from RajaOngkir
     */
    public function getProvinces(Request $request)
    {
        try {
            $provinces = $this->rajaOngkirService->getProvinces();
            
            return response()->json([
                'success' => true,
                'message' => 'Berhasil memuat ' . $provinces->count() . ' provinsi',
                'data' => $provinces
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting provinces: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data provinsi.'
            ], 500);
        }
    }

    /**
     * Get cities from RajaOngkir
     */
    public function getCities(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'province_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Province ID tidak valid'
            ], 422);
        }

        try {
            $cities = $this->rajaOngkirService->getCities($request->province_id);
            
            return response()->json([
                'success' => true,
                'message' => 'Berhasil memuat ' . $cities->count() . ' kota',
                'data' => $cities
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting cities: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data kota.'
            ], 500);
        }
    }

    /**
     * Calculate shipping cost
     */
    public function calculateShipping(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'origin' => 'required|string',
            'destination' => 'required|string',
            'weight' => 'required|numeric|min:1',
            'courier' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid'
            ], 422);
        }

        try {
            if (!$this->rajaOngkirService->isEnabled()) {
                return response()->json([
                    'success' => false,
                    'message' => 'API key RajaOngkir belum dikonfigurasi'
                ]);
            }

            $result = $this->rajaOngkirService->calculateCost(
                $request->origin,
                $request->destination,
                $request->weight,
                $request->courier
            );
            
            return response()->json($result);
        } catch (\Exception $e) {
            Log::error('Error calculating shipping: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghitung ongkir.'
            ]);
        }
    }

    /**
     * Test api.co.id connection
     */
    public function testApiCoId(Request $request)
    {
        try {
            $apiKey = $request->input('api_key') ?: config('shipping.api_co_id_api_key');
            
            $result = $this->apiCoIdService->testConnection($apiKey);
            
            return response()->json($result);
        } catch (\Exception $e) {
            Log::error('Error testing api.co.id: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menguji koneksi api.co.id.'
            ]);
        }
    }

    /**
     * Save configuration to file
     */
    private function saveConfigToFile($settings)
    {
        // Disimpan di storage (tidak di-commit), bukan di config/shipping.php,
        // agar API key tidak masuk ke git. config/shipping.php membaca file ini.
        $configPath = storage_path('app/shipping_settings.php');

        // Load existing config to merge (nilai efektif saat ini)
        $existingConfig = config('shipping', []);
        
        $newSettings = [
            'shipping_api_provider' => $settings['shipping_api_provider'] ?? ($existingConfig['shipping_api_provider'] ?? 'rajaongkir'),
            'rajaongkir_api_key' => ($settings['rajaongkir_api_key'] ?? '') ?: ($existingConfig['rajaongkir_api_key'] ?? ''),
            'rajaongkir_base_url' => $settings['rajaongkir_base_url'] ?? ($existingConfig['rajaongkir_base_url'] ?? 'https://api.rajaongkir.com'),
            'rajaongkir_type' => $settings['rajaongkir_type'] ?? ($existingConfig['rajaongkir_type'] ?? 'starter'),
            'default_origin_city' => $settings['default_origin_city'] ?? ($existingConfig['default_origin_city'] ?? ''),
            'default_origin_city_id' => $settings['default_origin_city_id'] ?? ($existingConfig['default_origin_city_id'] ?? ''),
            'enable_rajaongkir' => filter_var($settings['enable_rajaongkir'] ?? ($existingConfig['enable_rajaongkir'] ?? true), FILTER_VALIDATE_BOOLEAN),
            'api_co_id_api_key' => ($settings['api_co_id_api_key'] ?? '') ?: ($existingConfig['api_co_id_api_key'] ?? ''),
            'api_co_id_base_url' => $settings['api_co_id_base_url'] ?? ($existingConfig['api_co_id_base_url'] ?? 'https://use.api.co.id'),
            'api_co_id_enabled' => filter_var($settings['api_co_id_enabled'] ?? ($existingConfig['api_co_id_enabled'] ?? false), FILTER_VALIDATE_BOOLEAN),
            'api_co_id_origin_village_code' => $settings['api_co_id_origin_village_code'] ?? ($existingConfig['api_co_id_origin_village_code'] ?? ''),
            'fallback_shipping_methods' => filter_var($settings['fallback_shipping_methods'] ?? ($existingConfig['fallback_shipping_methods'] ?? true), FILTER_VALIDATE_BOOLEAN),
            'test_mode' => filter_var($settings['test_mode'] ?? ($existingConfig['test_mode'] ?? false), FILTER_VALIDATE_BOOLEAN),
            'cache_duration' => (int)($settings['cache_duration'] ?? ($existingConfig['cache_duration'] ?? 3600)),
            'max_weight' => (int)($settings['max_weight'] ?? ($existingConfig['max_weight'] ?? 30)),
            'insurance_enabled' => filter_var($settings['insurance_enabled'] ?? ($existingConfig['insurance_enabled'] ?? false), FILTER_VALIDATE_BOOLEAN),
            'insurance_rate' => (float)($settings['insurance_rate'] ?? ($existingConfig['insurance_rate'] ?? 0.5)),
        ];

        // Merge with existing config to preserve other keys (like fallback_methods)
        $finalConfig = array_merge($existingConfig, $newSettings);

        $content = "<?php\n\nreturn " . var_export($finalConfig, true) . ";\n";
        
        file_put_contents($configPath, $content, LOCK_EX);

        if (function_exists('opcache_invalidate')) {
            opcache_invalidate($configPath, true);
        }
    }

    /**
     * Di server config di-cache (php artisan config:cache), sehingga file
     * pengaturan tidak dibaca ulang. Tanpa ini, pengaturan yang disimpan
     * tidak berlaku sampai deploy berikutnya.
     */
    private function refreshConfigCache(): void
    {
        if (!app()->configurationIsCached()) {
            return;
        }

        try {
            Artisan::call('config:cache');
        } catch (\Throwable $e) {
            Log::warning('config:cache gagal setelah simpan pengaturan pengiriman: ' . $e->getMessage());
            Artisan::call('config:clear');
        }

        if (function_exists('opcache_invalidate')) {
            opcache_invalidate(app()->getCachedConfigPath(), true);
        }
    }
} 