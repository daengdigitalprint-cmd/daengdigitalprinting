<?php

namespace App\Http\Controllers;

use App\Services\RajaOngkirService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class ShippingController extends Controller
{
    protected $rajaOngkirService;

    public function __construct(RajaOngkirService $rajaOngkirService)
    {
        $this->rajaOngkirService = $rajaOngkirService;
    }

    public function getProvinces()
    {
        try {
            $provinces = $this->rajaOngkirService->getProvinces();
            
            return response()->json([
                'success' => true,
                'data' => $provinces,
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting provinces: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data provinsi: ' . $e->getMessage(),
                'data' => []
            ], 500);
        }
    }

    public function getCities(Request $request)
    {
        try {
            $provinceId = $request->query('province_id');
            $cities = $this->rajaOngkirService->getCities($provinceId);
            
            return response()->json([
                'success' => true,
                'data' => $cities,
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting cities: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data kota: ' . $e->getMessage(),
                'data' => []
            ], 500);
        }
    }

    public function getDistricts(Request $request)
    {
        try {
            $cityId = $request->query('city_id');
            $districts = $this->rajaOngkirService->getDistricts($cityId);
            
            return response()->json([
                'success' => true,
                'data' => $districts,
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting districts: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data district: ' . $e->getMessage(),
                'data' => []
            ], 500);
        }
    }

    public function getSubdistricts(Request $request)
    {
        try {
            $districtId = $request->query('district_id');
            $subdistricts = $this->rajaOngkirService->getSubdistricts($districtId);
            
            return response()->json([
                'success' => true,
                'data' => $subdistricts,
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting subdistricts: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data subdistrict: ' . $e->getMessage(),
                'data' => []
            ], 500);
        }
    }

    /**
     * Calculate shipping cost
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
                $fallbackMethods = $this->rajaOngkirService->getFallbackMethods();
                return response()->json([
                    'success' => true,
                    'data' => [
                        'success' => true,
                        'courier' => 'Fallback',
                        'costs' => $fallbackMethods
                    ],
                    'message' => 'Menggunakan estimasi ongkir karena API tidak tersedia'
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Error calculating shipping: ' . $e->getMessage(), [
                'origin' => $request->origin ?? null,
                'destination' => $request->destination ?? null,
                'weight' => $request->weight ?? null,
                'courier' => $request->courier ?? null
            ]);
            
            // Return fallback shipping methods if API fails
            $fallbackMethods = $this->rajaOngkirService->getFallbackMethods();
            return response()->json([
                'success' => true,
                'data' => [
                    'success' => true,
                    'courier' => 'Fallback',
                    'costs' => $fallbackMethods
                ],
                'message' => 'Menggunakan estimasi ongkir karena API tidak tersedia'
            ]);
        }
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
        } catch (\Exception $e) {
            Log::error('Error getting couriers: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data kurir: ' . $e->getMessage()
            ], 500);
        }
    }
}
