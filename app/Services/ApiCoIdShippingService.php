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

    /** Masalah ongkir terakhir, untuk peringatan di dashboard admin */
    public const PROBLEM_CACHE_KEY = 'shipping_api_problem';

    /** Api Cek Ongkir v2 (berbasis kode kecamatan, banyak layanan per kurir) */
    private const RATES_ENDPOINT = '/courier/v2/rates';

    private function quotaCacheKey(): string
    {
        return 'apicoid_v2_quota_exceeded_' . md5((string) $this->apiKey);
    }

    /**
     * 429: kuota bulanan habis (quota_exceeded) atau terlalu banyak
     * permintaan dalam waktu singkat.
     */
    private function handleRateLimit(array $body): array
    {
        if (($body['error'] ?? '') === 'quota_exceeded') {
            try {
                $reset = \Illuminate\Support\Carbon::parse($body['reset_at'] ?? now()->addDay());
            } catch (\Throwable) {
                $reset = now()->addDay();
            }
            // Paling lama 31 hari, paling cepat 10 menit
            $reset = $reset->max(now()->addMinutes(10))->min(now()->addDays(31));
            $label = $reset->copy()->timezone('Asia/Makassar')->locale('id')->translatedFormat('j F Y');

            Cache::put($this->quotaCacheKey(), ['reset_label' => $label], $reset);
            $this->reportProblem(sprintf(
                'Kuota ongkir api.co.id habis (%s dari %s panggilan, paket %s) sampai %s. Pembeli hanya melihat kurir toko. Upgrade paket api.co.id atau pakai RajaOngkir di Pengaturan > Pengiriman.',
                $body['hits_used'] ?? '?', $body['hit_limit'] ?? '?', $body['current_tier'] ?? '-', $label
            ), $reset);

            return [
                'success' => false,
                'unavailable' => true,
                'message' => "Kuota ongkir api.co.id habis sampai {$label}.",
            ];
        }

        return [
            'success' => false,
            'message' => 'Rate limit exceeded. Coba lagi nanti.',
        ];
    }

    private function reportProblem(string $message, $until = null): void
    {
        Cache::put(self::PROBLEM_CACHE_KEY, ['message' => $message, 'at' => now()->toIso8601String()], $until ?? now()->addDay());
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
            ])->acceptJson()->timeout(15)->get($this->baseUrl . self::RATES_ENDPOINT, [
                'origin_district_code' => '317205', // Pademangan, Jakarta
                'destination_district_code' => '320428', // Bojongloa Kidul, Bandung
                'weight' => 1,
                'item_value' => 100000,
                'insurance' => 'false',
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $isSuccess = ($data['is_success'] ?? false) === true || ($data['status'] ?? '') === 'success';
                
                if ($isSuccess) {
                    $courierCount = count((array) data_get($data, 'data.rates', []));

                    return [
                        'success' => true,
                        'message' => "Koneksi berhasil! Api Cek Ongkir v2 aktif. {$courierCount} layanan kurir tersedia.",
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

        // Kuota habis: jangan memanggil api.co.id lagi sampai kuota direset
        if ($quota = Cache::get($this->quotaCacheKey())) {
            return [
                'success' => false,
                'unavailable' => true,
                'message' => 'Kuota ongkir api.co.id habis sampai ' . ($quota['reset_label'] ?? 'periode berikutnya') . '.',
            ];
        }

        // v2 menghitung per kecamatan: 6 digit pertama kode desa. Hasil yang
        // sama dipakai ulang untuk semua desa di kecamatan itu (hemat kuota).
        $originDistrict = substr((string) $originVillageCode, 0, 6);
        $destinationDistrict = substr((string) $destinationVillageCode, 0, 6);
        $weight = round((float) $weight, 2);
        $cacheKey = "apicoid_v2_cost_{$originDistrict}_{$destinationDistrict}_{$weight}";

        // Check cache first
        $cached = Cache::get($cacheKey);
        if ($cached) {
            return $cached;
        }

        // Dua permintaan ongkir yang sama dan bersamaan (mis. pembeli
        // mengganti alamat dua kali) cukup memanggil api.co.id sekali: yang
        // kedua menunggu hasil yang pertama lalu membacanya dari cache.
        $lock = Cache::lock('lock_' . $cacheKey, 25);
        try {
            $lock->block(20);
        } catch (\Illuminate\Contracts\Cache\LockTimeoutException $e) {
            $lock = null; // terlalu lama: hitung sendiri
        }

        try {
            if ($lock && ($cached = Cache::get($cacheKey))) {
                return $cached;
            }

            return $this->requestCost($cacheKey, $originDistrict, $destinationDistrict, $weight);
        } finally {
            $lock?->release();
        }
    }

    private function requestCost(string $cacheKey, string $originDistrict, string $destinationDistrict, float $weight): array
    {
        try {
            Log::info('ApiCoIdShippingService: Calculating cost (v2)', [
                'origin_district' => $originDistrict,
                'destination_district' => $destinationDistrict,
                'weight' => $weight,
            ]);

            $response = Http::withHeaders([
                'x-api-co-id' => $this->apiKey,
            ])->acceptJson()->connectTimeout(5)->timeout(20)->get($this->baseUrl . self::RATES_ENDPOINT, [
                'origin_district_code' => $originDistrict,
                'destination_district_code' => $destinationDistrict,
                'weight' => $weight,
                'item_value' => 0,
                'insurance' => 'false',
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $isSuccess = ($data['is_success'] ?? false) === true || ($data['status'] ?? '') === 'success';

                if ($isSuccess) {
                    $costs = [];
                    foreach ((array) data_get($data, 'data.rates', []) as $rate) {
                        $price = (int) ($rate['price'] ?? 0) + (int) ($rate['handling_fee'] ?? 0);
                        if ($price <= 0) {
                            continue;
                        }
                        $etd = trim((string) ($rate['etd'] ?? ''));
                        $courierName = (string) ($rate['courier_name'] ?? strtoupper((string) ($rate['courier_code'] ?? '')));
                        $serviceName = (string) ($rate['service_name'] ?? $rate['service_code'] ?? '');

                        $costs[] = [
                            'courier_code' => (string) ($rate['courier_code'] ?? ''),
                            'courier_name' => $courierName,
                            'service' => (string) ($rate['service_code'] ?? ''),
                            'service_name' => $serviceName,
                            'description' => trim($courierName . ' ' . $serviceName),
                            'cost' => $price,
                            'price' => $price,
                            'normal_price' => isset($rate['normal_price']) && (int) $rate['normal_price'] > $price ? (int) $rate['normal_price'] : null,
                            'weight' => $weight,
                            // "2-3" -> "2-3 hari"
                            'etd' => $etd !== '' ? $etd . ' hari' : '',
                            'estimation' => $etd !== '' ? $etd . ' hari' : null,
                            'logo' => (string) ($rate['courier_image'] ?? ''),
                            'note' => '',
                        ];
                    }

                    $result = [
                        'success' => true,
                        'provider' => 'api_co_id_v2',
                        'costs' => $costs,
                        'total_couriers' => count($costs),
                    ];

                    Cache::forget(self::PROBLEM_CACHE_KEY);

                    // Hanya hasil yang berisi tarif yang disimpan
                    if ($costs) {
                        Cache::put($cacheKey, $result, (int) config('shipping.cost_cache_duration', 43200));
                    }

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
                $this->reportProblem('API key api.co.id ditolak. Periksa API key di Pengaturan > Pengiriman.');

                return [
                    'success' => false,
                    'unavailable' => true,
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
                return $this->handleRateLimit(is_array($body) ? $body : []);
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
            ])->connectTimeout(5)->timeout(10)->get($this->baseUrl . '/regional/indonesia/villages', [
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

                    if ($villages) {
                        Cache::put($cacheKey, $result, 86400);
                    }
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
        return $this->rememberRegion('apicoid_provinces', '/regional/indonesia/provinces', []);
    }

    /**
     * Get cities (regencies) by province ID
     */
    public function getCities($provinceId)
    {
        return $this->rememberRegion('apicoid_cities_' . $provinceId, '/regional/indonesia/regencies', ['province_code' => $provinceId]);
    }

    /**
     * Get districts by city/regency ID
     */
    public function getDistricts($cityId)
    {
        return $this->rememberRegion('apicoid_districts_' . $cityId, '/regional/indonesia/districts', ['regency_code' => $cityId]);
    }

    /**
     * Get villages by district ID
     */
    public function getVillages($districtId)
    {
        return $this->rememberRegion('apicoid_villages_dist_' . $districtId, '/regional/indonesia/villages', ['district_code' => $districtId]);
    }

    /**
     * Data wilayah dari api.co.id, disimpan 24 jam. Hasil kosong atau gagal
     * tidak disimpan (sebelumnya ikut tersimpan seharian sehingga dropdown
     * kosong), dan permintaan dibatasi 10 detik (sebelumnya bawaan 30 detik).
     */
    private function rememberRegion(string $cacheKey, string $endpoint, array $query): array
    {
        $cached = Cache::get($cacheKey);
        if (is_array($cached) && $cached) {
            return $cached;
        }

        try {
            $response = Http::withHeaders(['x-api-co-id' => $this->apiKey])
                ->connectTimeout(5)
                ->timeout(10)
                ->get($this->baseUrl . $endpoint, $query);
            $data = $this->parseRegionalResponse($response);
        } catch (\Exception $e) {
            Log::warning('ApiCoId: regional request failed: ' . $e->getMessage(), ['endpoint' => $endpoint]);
            return [];
        }

        if (is_array($data) && $data) {
            Cache::put($cacheKey, $data, 86400);
            return $data;
        }

        return [];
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
