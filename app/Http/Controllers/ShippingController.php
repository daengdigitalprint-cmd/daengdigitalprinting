<?php

namespace App\Http\Controllers;

use App\Services\RajaOngkirService;
use App\Services\ApiCoIdShippingService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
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
                return response()->json([
                    'success' => true,
                    'data' => $result
                ]);
            } else {
                // Return fallback shipping methods if API fails
                $fallbackCosts = $this->rajaOngkirService->calculateFallbackCost(
                    $request->weight,
                    $request->courier
                );

                return response()->json([
                    'success' => true,
                    'data' => [
                        'success' => true,
                        'courier' => strtoupper($request->courier),
                        'costs' => $fallbackCosts
                    ],
                    'message' => 'Menggunakan estimasi ongkir karena API tidak tersedia'
                ]);
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e; // input tidak valid -> 422, jangan disamarkan sebagai ongkir fallback
        } catch (\Exception $e) {
            Log::error('Error calculating shipping: ' . $e->getMessage(), [
                'origin' => $request->origin ?? null,
                'destination' => $request->destination ?? null,
                'weight' => $request->weight ?? null,
                'courier' => $request->courier ?? null
            ]);
            
            // Return fallback shipping methods if API fails
            $fallbackCosts = $this->rajaOngkirService->calculateFallbackCost(
                $request->weight ?? 1000,
                $request->courier ?? 'jne'
            );

            return response()->json([
                'success' => true,
                'data' => [
                    'success' => true,
                    'courier' => strtoupper($request->courier ?? 'jne'),
                    'costs' => $fallbackCosts
                ],
                'message' => 'Menggunakan estimasi ongkir karena API tidak tersedia'
            ]);
        }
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
