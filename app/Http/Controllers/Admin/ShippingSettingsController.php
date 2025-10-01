<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\RajaOngkirService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class ShippingSettingsController extends Controller
{
    protected $rajaOngkirService;

    public function __construct(RajaOngkirService $rajaOngkirService)
    {
        $this->rajaOngkirService = $rajaOngkirService;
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
            'rajaongkir_api_key' => config('shipping.rajaongkir_api_key', ''),
            'rajaongkir_base_url' => config('shipping.rajaongkir_base_url', 'https://api.rajaongkir.com'),
            'rajaongkir_type' => config('shipping.rajaongkir_type', 'starter'),
            'default_origin_city' => config('shipping.default_origin_city', ''),
            'default_origin_city_id' => config('shipping.default_origin_city_id', ''),
            'enable_rajaongkir' => config('shipping.enable_rajaongkir', true),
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
        $validator = Validator::make($request->all(), [
            'rajaongkir_api_key' => 'required|string',
            'rajaongkir_base_url' => 'required|url',
            'rajaongkir_type' => 'required|in:starter,basic,pro',
            'default_origin_city' => 'nullable|string',
            'default_origin_city_id' => 'nullable|string',
            'enable_rajaongkir' => 'boolean',
            'fallback_shipping_methods' => 'boolean',
            'test_mode' => 'boolean',
            'cache_duration' => 'integer|min:300|max:86400',
            'max_weight' => 'integer|min:1|max:100',
            'insurance_enabled' => 'boolean',
            'insurance_rate' => 'numeric|min:0|max:10',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Save settings to config file or database
            $this->saveConfigToFile($request->all());
            
            // Clear cache
            Cache::forget('shipping_settings');
            
            return response()->json([
                'success' => true,
                'message' => 'Pengaturan berhasil disimpan'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan pengaturan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test RajaOngkir connection
     */
    public function testConnection(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'api_key' => 'required|string',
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
            config(['shipping.rajaongkir_api_key' => $request->api_key]);
            config(['shipping.rajaongkir_base_url' => $request->base_url]);
            config(['shipping.rajaongkir_type' => $request->type]);

            $result = $this->rajaOngkirService->testConnection();
            
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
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
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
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
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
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
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Save configuration to file
     */
    private function saveConfigToFile($settings)
    {
        $configPath = config_path('shipping.php');
        
        $config = [
            'rajaongkir_api_key' => $settings['rajaongkir_api_key'],
            'rajaongkir_base_url' => $settings['rajaongkir_base_url'],
            'rajaongkir_type' => $settings['rajaongkir_type'],
            'default_origin_city' => $settings['default_origin_city'],
            'default_origin_city_id' => $settings['default_origin_city_id'],
            'enable_rajaongkir' => $settings['enable_rajaongkir'],
            'fallback_shipping_methods' => $settings['fallback_shipping_methods'],
            'test_mode' => $settings['test_mode'],
            'cache_duration' => $settings['cache_duration'],
            'max_weight' => $settings['max_weight'],
            'insurance_enabled' => $settings['insurance_enabled'],
            'insurance_rate' => $settings['insurance_rate'],
        ];

        $content = "<?php\n\nreturn " . var_export($config, true) . ";\n";
        
        file_put_contents($configPath, $content);
    }
} 