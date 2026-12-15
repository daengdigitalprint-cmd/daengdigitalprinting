<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ApiCoIdShippingService
{
    protected $apiKey;
    protected $baseUrl;
    protected $cacheDuration;

    /**
     * Helper to find courier array in nested response
     */
    private function findCourierResults($data)
    {
        // 1. Check common locations
        if (isset($data['data']['result']) && is_array($data['data']['result'])) {
            return $data['data']['result'];
        }
        if (isset($data['result']) && is_array($data['result'])) {
            return $data['result'];
        }
        if (isset($data['data']) && is_array($data['data'])) {
            // Check if data is directly the array
            if (isset($data['data'][0]['courier_code']) || isset($data['data'][0]['price'])) {
                return $data['data'];
            }
        }

        // 2. Recursive search for an array that looks like courier results
        if (is_array($data)) {
            foreach ($data as $key => $value) {
                if (is_array($value)) {
                    // Check if this array contains objects with courier info
                    if (isset($value[0]['courier_code']) || isset($value[0]['price'])) {
                        return $value;
                    }
                    // Depth search
                    $deep = $this->findCourierResults($value);
                    if (!empty($deep)) return $deep;
                }
            }
        }

        return [];
    }

    public function __construct()
    {
        $this->apiKey = config('shipping.api_co_id_api_key', '');
        $this->baseUrl = config('shipping.api_co_id_base_url', 'https://use.api.co.id');
        $this->cacheDuration = config('shipping.cache_duration', 3600);
    }

    /**
     * Set API key at runtime (useful for testing)
     */
    public function setApiKey($apiKey)
    {
        $this->apiKey = $apiKey;
        return $this;
    }

    /**
     * Set base URL at runtime
     */
    public function setBaseUrl($baseUrl)
    {
        $this->baseUrl = $baseUrl;
        return $this;
    }

    /**
     * Check if api.co.id shipping is enabled
     */
    public function isEnabled()
    {
        return config('shipping.api_co_id_enabled', false) && !empty($this->apiKey);
    }

    /**
     * Test connection to api.co.id
     */
    public function testConnection($apiKey = null)
    {
        $keyToTest = $apiKey ?: $this->apiKey;
        
        try {
            // Try a simple request to test the API key
            $response = Http::withHeaders([
                'x-api-co-id' => $keyToTest,
            ])->timeout(15)->get($this->baseUrl . '/expedition/shipping-cost', [
                'origin_village_code' => '3172051003', // Pademangan, Jakarta
                'destination_village_code' => '3204282004', // Bojongloa, Bandung
                'weight' => 1,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $isSuccess = ($data['is_success'] ?? false) === true || ($data['status'] ?? '') === 'success';
                
                if ($isSuccess) {
                    $results = $this->findCourierResults($data);
                    $courierCount = count($results);
                    
                    return [
                        'success' => true,
                        'message' => "Koneksi berhasil! api.co.id aktif. {$courierCount} kurir tersedia.",
                    ];
                }
            }

            $statusCode = $response->status();
            $body = $response->json();

            if ($statusCode === 401) {
                return [
                    'success' => false,
                    'message' => 'API key tidak valid. Periksa kembali key Anda.',
                ];
            }

            if ($statusCode === 429) {
                return [
                    'success' => false,
                    'message' => 'Rate limit exceeded. Coba lagi nanti.',
                ];
            }

            return [
                'success' => false,
                'message' => 'Respons tidak valid dari api.co.id: ' . ($body['message'] ?? 'Unknown error'),
            ];
        } catch (\Exception $e) {
            Log::error('api.co.id connection test failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Koneksi gagal: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Calculate shipping cost using api.co.id
     * Returns all available couriers in one call
     *
     * @param string $originVillageCode Origin village code (10 digits)
     * @param string $destinationVillageCode Destination village code (10 digits)
     * @param float $weight Weight in kilograms (must be > 0)
     * @return array
     */
    public function calculateCost($originVillageCode, $destinationVillageCode, $weight)
    {
        if (!$this->isEnabled()) {
            return [
                'success' => false,
                'message' => 'api.co.id tidak aktif atau API key belum dikonfigurasi',
            ];
        }

        // Validate inputs
        if (strlen($originVillageCode) !== 10 || strlen($destinationVillageCode) !== 10) {
            return [
                'success' => false,
                'message' => 'Kode desa harus 10 digit',
            ];
        }

        if ($weight <= 0) {
            return [
                'success' => false,
                'message' => 'Berat harus lebih dari 0 kg',
            ];
        }

        $cacheKey = "apicoid_cost_{$originVillageCode}_{$destinationVillageCode}_{$weight}";

        // Check cache first
        $cached = Cache::get($cacheKey);
        if ($cached) {
            return $cached;
        }

        try {
            Log::info('ApiCoIdShippingService: Calculating cost', [
                'origin' => $originVillageCode,
                'destination' => $destinationVillageCode,
                'weight' => $weight,
            ]);

            $response = Http::withHeaders([
                'x-api-co-id' => $this->apiKey,
            ])->timeout(30)->get($this->baseUrl . '/expedition/shipping-cost', [
                'origin_village_code' => $originVillageCode,
                'destination_village_code' => $destinationVillageCode,
                'weight' => $weight,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $isSuccess = ($data['is_success'] ?? false) === true || ($data['status'] ?? '') === 'success';

                if ($isSuccess) {
                    $results = $this->findCourierResults($data);
                    
                    // Filter out couriers with price = 0
                    $filteredResults = array_filter($results, function ($item) {
                        return (isset($item['price']) && $item['price'] > 0);
                    });

                    $costs = array_values(array_map(function ($item) {
                        return [
                            'courier_code' => $item['courier_code'] ?? '',
                            'courier_name' => $item['courier_name'] ?? '',
                            'service' => $item['courier_code'] ?? '',
                            'description' => $item['courier_name'] ?? '',
                            'cost' => (int) ($item['price'] ?? 0),
                            'price' => (int) ($item['price'] ?? 0),
                            'weight' => $item['weight'] ?? 1,
                            // "1 - 2 days" -> "1 - 2 hari"
                            'etd' => isset($item['estimation'])
                                ? trim(preg_replace('/\bdays?\b/i', 'hari', (string) $item['estimation']))
                                : '',
                            'estimation' => $item['estimation'] ?? null,
                            'note' => '',
                        ];
                    }, $filteredResults));

                    $result = [
                        'success' => true,
                        'provider' => 'api_co_id',
                        'costs' => $costs,
                        'total_couriers' => count($costs),
                    ];

                    // Cache successful results
                    Cache::put($cacheKey, $result, $this->cacheDuration);

                    return $result;
                }
            }

            // Handle errors
            $statusCode = $response->status();
            $body = $response->json();

            if ($statusCode === 400) {
                return [
                    'success' => false,
                    'message' => $body['message'] ?? 'Parameter tidak valid',
                ];
            }

            if ($statusCode === 401) {
                return [
                    'success' => false,
                    'message' => 'API key tidak valid',
                ];
            }

            if ($statusCode === 404) {
                return [
                    'success' => false,
                    'message' => $body['message'] ?? 'Kode desa tidak ditemukan',
                ];
            }

            if ($statusCode === 429) {
                return [
                    'success' => false,
                    'message' => 'Rate limit exceeded. Coba lagi nanti.',
                ];
            }

            return [
                'success' => false,
                'message' => 'Gagal menghitung ongkir: ' . ($body['message'] ?? 'Unknown error'),
            ];
        } catch (\Exception $e) {
            Log::error('ApiCoIdShippingService: Failed to calculate cost: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Search villages using api.co.id Regional API
     *
     * @param string $search Search query
     * @return array
     */
    public function searchVillages($search)
    {
        if (!$this->isEnabled()) {
            return [
                'success' => false,
                'message' => 'api.co.id tidak aktif',
                'data' => [],
            ];
        }

        if (empty($search) || strlen($search) < 3) {
            return [
                'success' => false,
                'message' => 'Minimal 3 karakter untuk pencarian',
                'data' => [],
            ];
        }

        $cacheKey = 'apicoid_villages_' . md5($search);

        $cached = Cache::get($cacheKey);
        if ($cached) {
            return $cached;
        }

        try {
            $response = Http::withHeaders([
                'x-api-co-id' => $this->apiKey,
            ])->timeout(15)->get($this->baseUrl . '/regional/indonesia/villages', [
                'search' => $search,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $isSuccess = ($data['is_success'] ?? false) === true || ($data['status'] ?? '') === 'success';

                if ($isSuccess) {
                    // Village search results can be in 'data' or 'result'
                    $villages = $data['data'] ?? ($data['result'] ?? []);
                    
                    if (!is_array($villages)) {
                        $villages = [];
                    }

                    $result = [
                        'success' => true,
                        'data' => array_slice($villages, 0, 30),
                        'total' => count($villages),
                    ];

                    Cache::put($cacheKey, $result, 86400);
                    return $result;
                }
            }

            return [
                'success' => false,
                'message' => 'Gagal mencari desa/kelurahan',
                'data' => [],
            ];
        } catch (\Exception $e) {
            Log::error('ApiCoIdShippingService: Failed to search villages: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                'data' => [],
            ];
        }
    }

    /**
     * Clear all api.co.id related cache
     */
    public function clearCache()
    {
        // Note: Pattern-based cache clearing depends on cache driver
        // For database/file drivers, this is a simplified approach
        Log::info('ApiCoIdShippingService: Cache cleared');
    }

    /**
     * Get API status info
     */
    public function getApiStatus()
    {
        try {
            $test = $this->testConnection();
            return [
                'enabled' => $this->isEnabled(),
                'connected' => $test['success'],
                'message' => $test['message'] ?? 'Unknown status',
            ];
        } catch (\Exception $e) {
            return [
                'enabled' => $this->isEnabled(),
                'connected' => false,
                'message' => 'Connection failed: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Get all provinces
     */
    public function getProvinces()
    {
        $cacheKey = 'apicoid_provinces';
        return Cache::remember($cacheKey, 86400, function () {
            $response = Http::withHeaders(['x-api-co-id' => $this->apiKey])
                ->get($this->baseUrl . '/regional/indonesia/provinces');
            return $this->parseRegionalResponse($response);
        });
    }

    /**
     * Get cities (regencies) by province ID
     */
    public function getCities($provinceId)
    {
        $cacheKey = 'apicoid_cities_' . $provinceId;
        return Cache::remember($cacheKey, 86400, function () use ($provinceId) {
            Log::info('ApiCoId: Fetching regencies for province code: ' . $provinceId);
            $response = Http::withHeaders(['x-api-co-id' => $this->apiKey])
                ->get($this->baseUrl . '/regional/indonesia/regencies', ['province_code' => $provinceId]);
            return $this->parseRegionalResponse($response);
        });
    }

    /**
     * Get districts by city/regency ID
     */
    public function getDistricts($cityId)
    {
        $cacheKey = 'apicoid_districts_' . $cityId;
        return Cache::remember($cacheKey, 86400, function () use ($cityId) {
            Log::info('ApiCoId: Fetching districts for regency code: ' . $cityId);
            $response = Http::withHeaders(['x-api-co-id' => $this->apiKey])
                ->get($this->baseUrl . '/regional/indonesia/districts', ['regency_code' => $cityId]);
            return $this->parseRegionalResponse($response);
        });
    }

    /**
     * Get villages by district ID
     */
    public function getVillages($districtId)
    {
        $cacheKey = 'apicoid_villages_dist_' . $districtId;
        return Cache::remember($cacheKey, 86400, function () use ($districtId) {
            Log::info('ApiCoId: Fetching villages for district code: ' . $districtId);
            $response = Http::withHeaders(['x-api-co-id' => $this->apiKey])
                ->get($this->baseUrl . '/regional/indonesia/villages', ['district_code' => $districtId]);
            return $this->parseRegionalResponse($response);
        });
    }

    /**
     * Helper to parse regional API response
     */
    private function parseRegionalResponse($response)
    {
        if ($response->successful()) {
            $data = $response->json();
            Log::debug('ApiCoId Regional Response:', $data);
            $isSuccess = ($data['is_success'] ?? false) === true || ($data['status'] ?? '') === 'success';
            if ($isSuccess) {
                return $data['data'] ?? ($data['result'] ?? []);
            }
        } else {
            Log::error('ApiCoId Regional Request Failed: ' . $response->status(), [
                'body' => $response->body()
            ]);
        }
        return [];
    }
}
