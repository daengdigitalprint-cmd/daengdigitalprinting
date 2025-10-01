<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class RajaOngkirService
{
    protected $apiKey;
    protected $baseUrl;
    protected $type;
    protected $cacheDuration;

    public function __construct()
    {
        $this->apiKey = config('shipping.rajaongkir_api_key');
        $this->baseUrl = config('shipping.rajaongkir_base_url');
        $this->type = config('shipping.rajaongkir_type');
        $this->cacheDuration = config('shipping.cache_duration', 3600);
    }

    /**
     * Test connection to RajaOngkir API V2
     */
    public function testConnection()
    {
        try {
            $response = $this->makeRequest('GET', '/destination/province');
            
            if ($response && isset($response['meta']['code']) && $response['meta']['code'] == 200) {
                return [
                    'success' => true,
                    'message' => 'Koneksi berhasil! API RajaOngkir V2 aktif.',
                    'data' => $response['data'] ?? []
                ];
            }
            
            return [
                'success' => false,
                'message' => 'Invalid response from RajaOngkir V2'
            ];
        } catch (\Exception $e) {
            Log::error('RajaOngkir V2 connection test failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Connection failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get cities by province ID
     */
    public function getCities($provinceId)
    {
        $cacheKey = 'rajaongkir_cities_province_' . $provinceId;
        
        return Cache::remember($cacheKey, $this->cacheDuration, function () use ($provinceId) {
            // If RajaOngkir is disabled, return fallback data
            if (!$this->isEnabled()) {
                return $this->getFallbackCities($provinceId);
            }
            
            try {
                $citiesResponse = $this->makeRequest('GET', '/destination/city/' . $provinceId);
                
                if ($citiesResponse && isset($citiesResponse['rajaongkir']['status']['code']) && $citiesResponse['rajaongkir']['status']['code'] == 200) {
                    $results = $citiesResponse['rajaongkir']['results'] ?? [];
                    
                    $cities = collect($results)->map(function ($city) {
                        return [
                            'id' => $city['city_id'],
                            'name' => $city['city_name'],
                            'type' => $city['type'] ?? '',
                            'postal_code' => $city['postal_code'] ?? '',
                        ];
                    })->sortBy('name')->values();
                    
                    Log::info('RajaOngkirService: Cities processed:', $cities->toArray());
                    return $cities;
                } elseif ($citiesResponse && isset($citiesResponse['meta']['code']) && $citiesResponse['meta']['code'] == 200) {
                    // New API format with meta and data
                    $results = $citiesResponse['data'] ?? [];
                    Log::info('RajaOngkirService: Cities using new API format, results count: ' . count($results));
                    
                    $cities = collect($results)->map(function ($city) {
                        return [
                            'id' => $city['id'],
                            'name' => $city['name'],
                            'type' => $city['type'] ?? '',
                            'postal_code' => $city['postal_code'] ?? '',
                        ];
                    })->sortBy('name')->values();
                    
                    Log::info('RajaOngkirService: Cities processed:', $cities->toArray());
                    return $cities;
                }
                
                // If API fails, use fallback data
                return $this->getFallbackCities($provinceId);
                
            } catch (\Exception $e) {
                Log::error('Failed to get cities from API: ' . $e->getMessage());
                return $this->getFallbackCities($provinceId);
            }
        });
    }

    /**
     * Get fallback cities data when API is not available
     */
    protected function getFallbackCities($provinceId)
    {
        
        // Return some common cities for major provinces
        $fallbackCities = [
            31 => [ // DKI JAKARTA
                ['id' => 3101, 'name' => 'JAKARTA SELATAN', 'type' => 'Kota', 'postal_code' => '12210'],
                ['id' => 3102, 'name' => 'JAKARTA TIMUR', 'type' => 'Kota', 'postal_code' => '13110'],
                ['id' => 3103, 'name' => 'JAKARTA PUSAT', 'type' => 'Kota', 'postal_code' => '10110'],
                ['id' => 3104, 'name' => 'JAKARTA BARAT', 'type' => 'Kota', 'postal_code' => '11110'],
                ['id' => 3105, 'name' => 'JAKARTA UTARA', 'type' => 'Kota', 'postal_code' => '14110'],
            ],
            32 => [ // JAWA BARAT
                ['id' => 3201, 'name' => 'BOGOR', 'type' => 'Kabupaten', 'postal_code' => '16110'],
                ['id' => 3202, 'name' => 'SUKABUMI', 'type' => 'Kabupaten', 'postal_code' => '43311'],
                ['id' => 3203, 'name' => 'CIANJUR', 'type' => 'Kabupaten', 'postal_code' => '43215'],
                ['id' => 3204, 'name' => 'BANDUNG', 'type' => 'Kabupaten', 'postal_code' => '40311'],
                ['id' => 3205, 'name' => 'GARUT', 'type' => 'Kabupaten', 'postal_code' => '44151'],
                ['id' => 3271, 'name' => 'BOGOR', 'type' => 'Kota', 'postal_code' => '16110'],
                ['id' => 3272, 'name' => 'SUKABUMI', 'type' => 'Kota', 'postal_code' => '43114'],
                ['id' => 3273, 'name' => 'BANDUNG', 'type' => 'Kota', 'postal_code' => '40111'],
                ['id' => 3274, 'name' => 'CIREBON', 'type' => 'Kota', 'postal_code' => '45111'],
                ['id' => 3275, 'name' => 'BEKASI', 'type' => 'Kota', 'postal_code' => '17121'],
                ['id' => 3276, 'name' => 'DEPOK', 'type' => 'Kota', 'postal_code' => '16415'],
                ['id' => 3277, 'name' => 'CIMAHI', 'type' => 'Kota', 'postal_code' => '40512'],
                ['id' => 3278, 'name' => 'TASIKMALAYA', 'type' => 'Kota', 'postal_code' => '46116'],
                ['id' => 3279, 'name' => 'BANJAR', 'type' => 'Kota', 'postal_code' => '46311'],
            ],
            33 => [ // JAWA TENGAH
                ['id' => 3301, 'name' => 'CILACAP', 'type' => 'Kabupaten', 'postal_code' => '53211'],
                ['id' => 3302, 'name' => 'BANYUMAS', 'type' => 'Kabupaten', 'postal_code' => '53114'],
                ['id' => 3303, 'name' => 'PURBALINGGA', 'type' => 'Kabupaten', 'postal_code' => '53312'],
                ['id' => 3304, 'name' => 'BANJARNEGARA', 'type' => 'Kabupaten', 'postal_code' => '53411'],
                ['id' => 3305, 'name' => 'KEBUMEN', 'type' => 'Kabupaten', 'postal_code' => '54311'],
                ['id' => 3306, 'name' => 'PURWOREJO', 'type' => 'Kabupaten', 'postal_code' => '54111'],
                ['id' => 3307, 'name' => 'WONOSOBO', 'type' => 'Kabupaten', 'postal_code' => '56311'],
                ['id' => 3308, 'name' => 'MAGELANG', 'type' => 'Kabupaten', 'postal_code' => '56511'],
                ['id' => 3309, 'name' => 'BOYOLALI', 'type' => 'Kabupaten', 'postal_code' => '57311'],
                ['id' => 3310, 'name' => 'KLATEN', 'type' => 'Kabupaten', 'postal_code' => '57411'],
                ['id' => 3311, 'name' => 'SUKOHARJO', 'type' => 'Kabupaten', 'postal_code' => '57511'],
                ['id' => 3312, 'name' => 'WONOGIRI', 'type' => 'Kabupaten', 'postal_code' => '57611'],
                ['id' => 3313, 'name' => 'KARANGANYAR', 'type' => 'Kabupaten', 'postal_code' => '57711'],
                ['id' => 3314, 'name' => 'SRAGEN', 'type' => 'Kabupaten', 'postal_code' => '57211'],
                ['id' => 3315, 'name' => 'GROBOGAN', 'type' => 'Kabupaten', 'postal_code' => '58111'],
                ['id' => 3316, 'name' => 'BLORA', 'type' => 'Kabupaten', 'postal_code' => '58211'],
                ['id' => 3317, 'name' => 'REMBANG', 'type' => 'Kabupaten', 'postal_code' => '59211'],
                ['id' => 3318, 'name' => 'PATI', 'type' => 'Kabupaten', 'postal_code' => '59111'],
                ['id' => 3319, 'name' => 'KUDUS', 'type' => 'Kabupaten', 'postal_code' => '59311'],
                ['id' => 3320, 'name' => 'JEPARA', 'type' => 'Kabupaten', 'postal_code' => '59411'],
                ['id' => 3321, 'name' => 'DEMAK', 'type' => 'Kabupaten', 'postal_code' => '59511'],
                ['id' => 3322, 'name' => 'SEMARANG', 'type' => 'Kabupaten', 'postal_code' => '50511'],
                ['id' => 3323, 'name' => 'TEMANGGUNG', 'type' => 'Kabupaten', 'postal_code' => '56211'],
                ['id' => 3324, 'name' => 'KENDAL', 'type' => 'Kabupaten', 'postal_code' => '51311'],
                ['id' => 3325, 'name' => 'BATANG', 'type' => 'Kabupaten', 'postal_code' => '51211'],
                ['id' => 3326, 'name' => 'PEKALONGAN', 'type' => 'Kabupaten', 'postal_code' => '51111'],
                ['id' => 3327, 'name' => 'PEMALANG', 'type' => 'Kabupaten', 'postal_code' => '52311'],
                ['id' => 3328, 'name' => 'TEGAL', 'type' => 'Kabupaten', 'postal_code' => '52411'],
                ['id' => 3329, 'name' => 'BREBES', 'type' => 'Kabupaten', 'postal_code' => '52211'],
                ['id' => 3371, 'name' => 'MAGELANG', 'type' => 'Kota', 'postal_code' => '56111'],
                ['id' => 3372, 'name' => 'SURAKARTA', 'type' => 'Kota', 'postal_code' => '57111'],
                ['id' => 3373, 'name' => 'SALATIGA', 'type' => 'Kota', 'postal_code' => '50711'],
                ['id' => 3374, 'name' => 'SEMARANG', 'type' => 'Kota', 'postal_code' => '50111'],
                ['id' => 3375, 'name' => 'PEKALONGAN', 'type' => 'Kota', 'postal_code' => '51111'],
                ['id' => 3376, 'name' => 'TEGAL', 'type' => 'Kota', 'postal_code' => '52111'],
            ],
        ];
        
        return collect($fallbackCities[$provinceId] ?? [])->sortBy('name')->values();
    }
    
    /**
     * Get provinces with fallback to local data
     */
    public function getProvinces()
    {
        // If RajaOngkir is disabled, return fallback data
        if (!$this->isEnabled()) {
            return $this->getFallbackProvinces();
        }
        
        try {
            $response = $this->makeRequest('GET', '/destination/province');
            
            // Handle different response formats
            if ($response && isset($response['rajaongkir']['status']['code']) && $response['rajaongkir']['status']['code'] == 200) {
                // Standard RajaOngkir format
                $results = $response['rajaongkir']['results'] ?? [];
                
                return collect($results)->map(function ($province) {
                    return [
                        'id' => $province['province_id'],
                        'name' => $province['province'],
                    ];
                })->sortBy('name')->values();
            } elseif ($response && isset($response['meta']['code']) && $response['meta']['code'] == 200) {
                // New API format with meta and data
                $results = $response['data'] ?? [];
                
                return collect($results)->map(function ($province) {
                    return [
                        'id' => $province['id'],
                        'name' => $province['name'],
                    ];
                })->sortBy('name')->values();
            } elseif ($response && isset($response['success']) && $response['success'] === true) {
                // Alternative format (like in test connection)
                $results = $response['data'] ?? [];
                
                return collect($results)->map(function ($province) {
                    return [
                        'id' => $province['id'],
                        'name' => $province['name'],
                    ];
                })->sortBy('name')->values();
            }
            
            // If API fails or returns error, use fallback data
            return $this->getFallbackProvinces();
            
        } catch (\Exception $e) {
            Log::error('Failed to get provinces from API: ' . $e->getMessage());
            return $this->getFallbackProvinces();
        }
    }

    /**
     * Get fallback provinces data when API is not available
     */
    protected function getFallbackProvinces()
    {
        
        return collect([
            ['id' => 11, 'name' => 'ACEH'],
            ['id' => 12, 'name' => 'SUMATERA UTARA'],
            ['id' => 13, 'name' => 'SUMATERA BARAT'],
            ['id' => 14, 'name' => 'RIAU'],
            ['id' => 15, 'name' => 'JAMBI'],
            ['id' => 16, 'name' => 'SUMATERA SELATAN'],
            ['id' => 17, 'name' => 'BENGKULU'],
            ['id' => 18, 'name' => 'LAMPUNG'],
            ['id' => 19, 'name' => 'KEPULAUAN BANGKA BELITUNG'],
            ['id' => 21, 'name' => 'KEPULAUAN RIAU'],
            ['id' => 31, 'name' => 'DKI JAKARTA'],
            ['id' => 32, 'name' => 'JAWA BARAT'],
            ['id' => 33, 'name' => 'JAWA TENGAH'],
            ['id' => 34, 'name' => 'DI YOGYAKARTA'],
            ['id' => 35, 'name' => 'JAWA TIMUR'],
            ['id' => 36, 'name' => 'BANTEN'],
            ['id' => 51, 'name' => 'BALI'],
            ['id' => 52, 'name' => 'NUSA TENGGARA BARAT'],
            ['id' => 53, 'name' => 'NUSA TENGGARA TIMUR'],
            ['id' => 61, 'name' => 'KALIMANTAN BARAT'],
            ['id' => 62, 'name' => 'KALIMANTAN TENGAH'],
            ['id' => 63, 'name' => 'KALIMANTAN SELATAN'],
            ['id' => 64, 'name' => 'KALIMANTAN TIMUR'],
            ['id' => 65, 'name' => 'KALIMANTAN UTARA'],
            ['id' => 71, 'name' => 'SULAWESI UTARA'],
            ['id' => 72, 'name' => 'SULAWESI TENGAH'],
            ['id' => 73, 'name' => 'SULAWESI SELATAN'],
            ['id' => 74, 'name' => 'SULAWESI TENGGARA'],
            ['id' => 75, 'name' => 'GORONTALO'],
            ['id' => 76, 'name' => 'SULAWESI BARAT'],
            ['id' => 81, 'name' => 'MALUKU'],
            ['id' => 82, 'name' => 'MALUKU UTARA'],
            ['id' => 91, 'name' => 'PAPUA'],
            ['id' => 92, 'name' => 'PAPUA BARAT'],
        ])->sortBy('name')->values();
    }

    public function getDistricts($cityId)
    {
        $cacheKey = 'rajaongkir_districts_city_' . $cityId;
        
        return Cache::remember($cacheKey, $this->cacheDuration, function () use ($cityId) {
            // If RajaOngkir is disabled, return empty collection
            if (!$this->isEnabled()) {
                return collect();
            }
            
            try {
                $districtsResponse = $this->makeRequest('GET', '/destination/district/' . $cityId);
                
                if ($districtsResponse && isset($districtsResponse['meta']['code']) && $districtsResponse['meta']['code'] == 200) {
                    return collect($districtsResponse['data'] ?? [])->map(function ($district) {
                        return [
                            'id' => $district['id'],
                            'name' => $district['name'],
                        ];
                    })->sortBy('name')->values();
                }
                
                return collect();
            } catch (\Exception $e) {
                Log::error('Failed to get districts for city ID ' . $cityId . ': ' . $e->getMessage());
                return collect();
            }
        });
    }

    public function getSubdistricts($districtId)
    {
        // If RajaOngkir is disabled, return empty collection
        if (!$this->isEnabled()) {
            return collect();
        }
        
        try {
            $response = $this->makeRequest('GET', '/destination/sub-district/' . $districtId);
            
            // Check for new API format with meta and data
            if ($response && isset($response['meta']['code']) && $response['meta']['code'] == 200) {
                return collect($response['data'] ?? [])->map(function ($subdistrict) {
                    return [
                        'id' => $subdistrict['id'],
                        'name' => $subdistrict['name'],
                        'zip_code' => $subdistrict['zip_code'] ?? null,
                    ];
                })->sortBy('name')->values();
            }
            
            // Fallback to old API format if exists
            if ($response && isset($response['rajaongkir']['status']['code']) && $response['rajaongkir']['status']['code'] == 200) {
                return collect($response['rajaongkir']['results'] ?? [])->map(function ($subdistrict) {
                    return [
                        'id' => $subdistrict['subdistrict_id'],
                        'name' => $subdistrict['subdistrict_name'],
                        'zip_code' => $subdistrict['zip_code'] ?? null,
                    ];
                })->sortBy('name')->values();
            }
            
            return collect();
        } catch (\Exception $e) {
            Log::error('Failed to get subdistricts for district ID ' . $districtId . ': ' . $e->getMessage());
            return collect();
        }
    }

    /**
     * Calculate shipping cost
     */
    public function calculateCost($origin, $destination, $weight, $courier)
    {
        $cacheKey = "rajaongkir_cost_v2_{$origin}_{$destination}_{$weight}_{$courier}";
        
        return Cache::remember($cacheKey, $this->cacheDuration, function () use ($origin, $destination, $weight, $courier) {
            try {
                $response = $this->makeRequest('POST', '/calculate/district/domestic-cost', [
                    'origin' => $origin,
                    'destination' => $destination,
                    'weight' => $weight,
                    'courier' => $courier,
                ]);
                
                if ($response && isset($response['meta']['code']) && $response['meta']['code'] == 200) {
                    $results = $response['data'] ?? [];
                    
                    if (!empty($results)) {
                        // Map the results to a consistent format
                        $costs = collect($results)->map(function ($item) {
                            return [
                                'service' => $item['service'] ?? '',
                                'description' => $item['description'] ?? '',
                                'cost' => $item['cost'] ?? 0,
                                'etd' => $item['etd'] ?? '',
                                'note' => ''
                            ];
                        });
                        
                        return [
                            'success' => true,
                            'courier' => strtoupper($courier),
                            'costs' => $costs
                        ];
                    }
                }
                
                return [
                    'success' => false,
                    'message' => 'No shipping options available'
                ];
            } catch (\Exception $e) {
                Log::error('Failed to calculate shipping cost with RajaOngkir V2: ' . $e->getMessage());
                return [
                    'success' => false,
                    'message' => 'Failed to calculate shipping cost: ' . $e->getMessage()
                ];
            }
        });
    }

    /**
     * Get available couriers based on account type
     */
    public function getAvailableCouriers()
    {
        $couriers = config("shipping.couriers.{$this->type}", []);
        
        return collect($couriers)->map(function ($name, $code) {
            return [
                'code' => $code,
                'name' => $name,
            ];
        })->values();
    }

    /**
     * Find city by name
     */
    public function findCityByName($cityName)
    {
        // Get all provinces and search cities across all of them
        $provinces = $this->getProvinces();
        
        foreach ($provinces as $province) {
            $cities = $this->getCities($province['id']);
            $foundCity = $cities->first(function ($city) use ($cityName) {
                return str_contains(strtolower($city['name']), strtolower($cityName));
            });
            
            if ($foundCity) {
                return $foundCity;
            }
        }
        
        return null;
    }

    /**
     * Find city by ID
     */
    public function findCityById($cityId)
    {
        // Get all provinces and search cities across all of them
        $provinces = $this->getProvinces();
        
        foreach ($provinces as $province) {
            $cities = $this->getCities($province['id']);
            $foundCity = $cities->first(function ($city) use ($cityId) {
                return $city['id'] == $cityId;
            });
            
            if ($foundCity) {
                return $foundCity;
            }
        }
        
        return null;
    }

    /**
     * Get fallback shipping methods
     */
    public function getFallbackMethods()
    {
        return collect(config('shipping.fallback_methods', []));
    }

    /**
     * Calculate shipping cost using fallback methods
     */
    public function calculateFallbackCost($weight, $distance = null)
    {
        $methods = $this->getFallbackMethods();
        
        return $methods->map(function ($method) use ($weight, $distance) {
            $basePrice = $method['price'];
            
            // Apply weight multiplier if available
            $weightMultiplier = $this->getWeightMultiplier($weight);
            $finalPrice = $basePrice * $weightMultiplier;
            
            return [
                'id' => $method['id'],
                'name' => $method['name'],
                'description' => $method['description'],
                'price' => round($finalPrice),
                'courier' => $method['courier'],
                'service' => $method['service'],
                'is_fallback' => true,
            ];
        });
    }

    /**
     * Get weight multiplier for pricing
     */
    protected function getWeightMultiplier($weight)
    {
        $weightClasses = config('shipping.weight_classes', []);
        
        foreach ($weightClasses as $class) {
            if ($weight >= $class['min'] && $weight <= $class['max']) {
                return $class['multiplier'];
            }
        }
        
        return 1; // Default multiplier
    }

    /**
     * Make HTTP request to RajaOngkir API V2
     */
    protected function makeRequest($method, $endpoint, $data = [])
    {
        if (!$this->apiKey) {
            throw new \Exception('RajaOngkir API key not configured');
        }

        // Use the base URL directly since it already includes the type
        $url = $this->baseUrl . $endpoint;
        
        try {
            $response = Http::withHeaders([
                'key' => $this->apiKey,
            ])->timeout(30);

            if ($method === 'GET') {
                $response = $response->get($url);
            } else {
                // For POST requests, send as form data
                $response = $response->asForm()->post($url, $data);
            }

            if ($response->successful()) {
                return $response->json();
            }

            // Handle specific error codes
            $statusCode = $response->status();
            $body = $response->body();
            
            if ($statusCode === 401) {
                throw new \Exception('API key tidak valid atau sudah expired.');
            } elseif ($statusCode === 429) {
                throw new \Exception('Rate limit exceeded. Silakan coba lagi nanti.');
            }

            throw new \Exception('RajaOngkir API request failed: ' . $statusCode . ' - ' . $body);
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('RajaOngkir API request failed: ' . $e->getMessage(), [
                'url' => $url,
                'method' => $method,
                'endpoint' => $endpoint,
                'data' => $data
            ]);
            throw $e;
        }
    }

    /**
     * Test API request (public method for testing)
     */
    public function testApiRequest($method, $endpoint, $data = [])
    {
        return $this->makeRequest($method, $endpoint, $data);
    }

    /**
     * Clear cache
     */
    public function clearCache()
    {
        Cache::forget('rajaongkir_cities_' . $this->type);
        Cache::forget('rajaongkir_provinces_' . $this->type);
        
        // Clear cost cache patterns
        $keys = Cache::get('rajaongkir_cost_*');
        if ($keys) {
            foreach ($keys as $key) {
                Cache::forget($key);
            }
        }
    }

    /**
     * Check if RajaOngkir is enabled
     */
    public function isEnabled()
    {
        return config('shipping.enable_rajaongkir', true) && !empty($this->apiKey);
    }

    /**
     * Get account type
     */
    public function getAccountType()
    {
        return $this->type;
    }

    /**
     * Get API status
     */
    public function getApiStatus()
    {
        try {
            $test = $this->testConnection();
            return [
                'enabled' => $this->isEnabled(),
                'connected' => $test['success'],
                'account_type' => $this->getAccountType(),
                'message' => $test['message'] ?? 'Unknown status'
            ];
        } catch (\Exception $e) {
            return [
                'enabled' => $this->isEnabled(),
                'connected' => false,
                'account_type' => $this->getAccountType(),
                'message' => 'Connection failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get temporary fallback cities for a province.
     * This is a fallback mechanism if the main API call fails or returns unexpected data.
     */
    protected function getTemporaryFallbackCities($provinceId)
    {
        try {
            // This is a placeholder. In a real scenario, you would fetch cities from a local DB or another source.
            // For now, we'll return an empty collection as a fallback.
            return collect();
        } catch (\Exception $e) {
            Log::error('Failed to get temporary fallback cities for province ID ' . $provinceId . ': ' . $e->getMessage());
            return collect();
        }
    }
} 