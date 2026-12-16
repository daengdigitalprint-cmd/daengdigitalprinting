<?php

namespace App\Http\Controllers;

use App\Services\RajaOngkirService;
use App\Services\ApiCoIdShippingService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Support\ShippingQuotes;
use Illuminate\Support\Facades\Log;

class ShippingController extends Controller
{
    protected $rajaOngkirService;
    protected $apiCoIdService;

    public function __construct(RajaOngkirService $rajaOngkirService, ApiCoIdShippingService $apiCoIdService)
    {
        $this->rajaOngkirService = $rajaOngkirService;
        $this->apiCoIdService = $apiCoIdService;
    }

    public function getProvinces()
    {
        try {
            $provider = config('shipping.shipping_api_provider', 'rajaongkir');
            
            if ($provider === 'api_co_id') {
                $provinces = $this->apiCoIdService->getProvinces();
            } else {
                $provinces = $this->rajaOngkirService->getProvinces();
            }
            
            return response()->json([
                'success' => true,
                'data' => $provinces,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e; // input tidak valid -> 422, jangan disamarkan sebagai ongkir fallback
        } catch (\Exception $e) {
            Log::error('Error getting provinces: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data provinsi.',
                'data' => []
            ], 500);
        }
    }

    public function getCities(Request $request)
    {
        try {
            $provinceId = $request->query('province_id');
            $provider = config('shipping.shipping_api_provider', 'rajaongkir');
            
            if ($provider === 'api_co_id') {
                $cities = $this->apiCoIdService->getCities($provinceId);
            } else {
                $cities = $this->rajaOngkirService->getCities($provinceId);
            }
            
            return response()->json([
                'success' => true,
                'data' => $cities,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e; // input tidak valid -> 422, jangan disamarkan sebagai ongkir fallback
        } catch (\Exception $e) {
            Log::error('Error getting cities: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data kota.',
                'data' => []
            ], 500);
        }
    }

    public function getDistricts(Request $request)
    {
        try {
            $cityId = $request->query('city_id');
            $provider = config('shipping.shipping_api_provider', 'rajaongkir');
            
            if ($provider === 'api_co_id') {
                $districts = $this->apiCoIdService->getDistricts($cityId);
            } else {
                $districts = $this->rajaOngkirService->getDistricts($cityId);
            }
            
            return response()->json([
                'success' => true,
                'data' => $districts,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e; // input tidak valid -> 422, jangan disamarkan sebagai ongkir fallback
        } catch (\Exception $e) {
            Log::error('Error getting districts: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data district.',
                'data' => []
            ], 500);
        }
    }

    public function getSubdistricts(Request $request)
    {
        try {
            $districtId = $request->query('district_id');
            $provider = config('shipping.shipping_api_provider', 'rajaongkir');
            
            if ($provider === 'api_co_id') {
                $subdistricts = $this->apiCoIdService->getVillages($districtId);
            } else {
                $subdistricts = $this->rajaOngkirService->getSubdistricts($districtId);
            }
            
            return response()->json([
                'success' => true,
                'data' => $subdistricts,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e; // input tidak valid -> 422, jangan disamarkan sebagai ongkir fallback
        } catch (\Exception $e) {
            Log::error('Error getting subdistricts: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data subdistrict.',
                'data' => []
            ], 500);
        }
    }

    /**
     * Calculate shipping cost (RajaOngkir)
     */
    public function calculateShipping(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'origin' => 'required|integer',
                'destination' => 'required|integer',
                'weight' => 'required|numeric|min:1',
                'courier' => 'required|string'
            ]);

            $result = $this->rajaOngkirService->calculateCost(
                $request->origin,
                $request->destination,
                $request->weight,
                $request->courier
            );

            if ($result['success']) {
                // Setiap tarif diberi quote_id; harga ongkir saat pesanan dibuat
                // diambil dari sesi lewat quote_id ini (lihat ShippingQuotes).
                $courierLabel = strtoupper($request->courier);
                $result['costs'] = collect($result['costs'] ?? [])->map(function ($cost) use ($request, $courierLabel) {
                    $cost = (array) $cost;
                    $cost['quote_id'] = ShippingQuotes::remember(
                        (int) ($cost['cost'] ?? 0),
                        trim($courierLabel . ' ' . ($cost['service'] ?? '')),
                        (float) $request->weight,
                        (string) $request->destination
                    );
                    return $cost;
                })->values()->all();

                return response()->json([
                    'success' => true,
                    'data' => $result
                ]);
            }

            // Tidak ada lagi tarif "estimasi" karangan bila API gagal: pesanan
            // dengan ongkir yang tidak nyata bisa merugikan toko atau pembeli.
            return response()->json([
                'success' => false,
                'message' => 'Ongkir untuk kurir ini belum bisa dihitung saat ini.',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e; // input tidak valid -> 422
        } catch (\Exception $e) {
            Log::error('Error calculating shipping: ' . $e->getMessage(), [
                'origin' => $request->origin ?? null,
                'destination' => $request->destination ?? null,
                'weight' => $request->weight ?? null,
                'courier' => $request->courier ?? null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Ongkir untuk kurir ini belum bisa dihitung saat ini.',
            ]);
        }
    }

    /**
     * Nama tampilan kurir menurut kodenya. api.co.id mengirim "Unknown Courier"
     * (atau nama kosong) untuk sebagian kurir, mis. SPX dan POS Indonesia.
     */
    private const COURIER_NAMES = [
        'spx' => 'SPX Express',
        'pos' => 'POS Indonesia',
        'jne' => 'JNE Express',
        'jnt' => 'J&T Express',
        'j&t' => 'J&T Express',
        'sicepat' => 'SiCepat Express',
        'anteraja' => 'AnterAja',
        'ninja' => 'Ninja Xpress',
        'tiki' => 'TIKI',
        'lion' => 'Lion Parcel',
        'idexpress' => 'iDexpress',
        'sap' => 'SAP Express',
        'wahana' => 'Wahana Express',
        'jet' => 'JET Express',
        'rpx' => 'RPX',
        'ncs' => 'NCS Kurir',
        'sentral' => 'Sentral Cargo',
        'gojek' => 'GoSend',
        'grab' => 'GrabExpress',
    ];

    private function withCourierName(array $cost): array
    {
        $name = trim((string) ($cost['courier_name'] ?? ''));
        if ($name !== '' && strcasecmp($name, 'Unknown Courier') !== 0) {
            return $cost;
        }

        $code = strtolower(trim((string) ($cost['courier_code'] ?? $cost['service'] ?? '')));
        $name = self::COURIER_NAMES[$code] ?? ($code !== '' ? strtoupper($code) : 'Kurir');
        $cost['courier_name'] = $name;
        $cost['description'] = $name;

        return $cost;
    }

    /**
     * Calculate shipping cost using api.co.id
     * Returns all couriers in a single call
     */
    public function calculateShippingApiCoId(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'origin_village_code' => 'required|string|size:10',
                'destination_village_code' => 'required|string|size:10',
                'weight' => 'required|numeric|min:0.1',
            ]);

            $result = $this->apiCoIdService->calculateCost(
                $request->origin_village_code,
                $request->destination_village_code,
                $request->weight
            );

            if (!empty($result['success']) && !empty($result['costs'])) {
                $result['costs'] = array_map(function ($cost) use ($request) {
                    $cost = $this->withCourierName($cost);
                    $cost['quote_id'] = ShippingQuotes::remember(
                        (int) ($cost['price'] ?? $cost['cost'] ?? 0),
                        // Nama kurir + layanan, mis. "JNE Express REG"
                        (string) ($cost['description'] ?? $cost['courier_name'] ?? $cost['service'] ?? 'Kurir'),
                        (float) $request->weight * 1000, // kg -> gram
                        (string) $request->destination_village_code
                    );
                    return $cost;
                }, $result['costs']);
            }

            return response()->json($result);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e; // input tidak valid -> 422, jangan disamarkan sebagai ongkir fallback
        } catch (\Exception $e) {
            Log::error('Error calculating shipping (api.co.id): ' . $e->getMessage(), [
                'origin_village_code' => $request->origin_village_code ?? null,
                'destination_village_code' => $request->destination_village_code ?? null,
                'weight' => $request->weight ?? null,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghitung ongkir.',
            ], 500);
        }
    }

    /**
     * Search villages for api.co.id
     */
    public function searchVillages(Request $request): JsonResponse
    {
        try {
            $search = $request->query('search', '');

            $result = $this->apiCoIdService->searchVillages($search);

            return response()->json($result);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e; // input tidak valid -> 422, jangan disamarkan sebagai ongkir fallback
        } catch (\Exception $e) {
            Log::error('Error searching villages: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mencari desa/kelurahan.',
                'data' => [],
            ], 500);
        }
    }

    /**
     * Get the active shipping API provider info
     */
    public function getShippingProvider(): JsonResponse
    {
        $provider = config('shipping.shipping_api_provider', 'rajaongkir');
        $apiCoIdEnabled = $this->apiCoIdService->isEnabled();
        $rajaOngkirEnabled = $this->rajaOngkirService->isEnabled();

        return response()->json([
            'success' => true,
            'provider' => $provider,
            'api_co_id_enabled' => $apiCoIdEnabled,
            'rajaongkir_enabled' => $rajaOngkirEnabled,
            'origin_village_code' => config('shipping.api_co_id_origin_village_code', ''),
        ]);
    }

    /**
     * Get available couriers
     */
    public function getCouriers(): JsonResponse
    {
        try {
            $couriers = $this->rajaOngkirService->getAvailableCouriers();
            
            return response()->json([
                'success' => true,
                'data' => $couriers
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e; // input tidak valid -> 422, jangan disamarkan sebagai ongkir fallback
        } catch (\Exception $e) {
            Log::error('Error getting couriers: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data kurir.'
            ], 500);
        }
    }
}
