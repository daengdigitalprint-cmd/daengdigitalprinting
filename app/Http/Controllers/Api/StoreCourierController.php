<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\StoreCourierService;
use Illuminate\Http\Request;
use App\Support\ShippingQuotes;

class StoreCourierController extends Controller
{
    protected $storeCourierService;

    public function __construct(StoreCourierService $storeCourierService)
    {
        $this->storeCourierService = $storeCourierService;
    }

    public function getShippingMethods(Request $request)
    {
        $request->validate([
            'weight' => 'required|numeric|min:0',
            'city' => 'nullable|string|max:100',
        ]);

        $weight = $request->weight;
        $methods = array_map(function ($method) use ($weight) {
            // quote_id: ongkir saat pesanan dibuat diambil dari sesi, bukan dari browser
            $method['quote_id'] = ShippingQuotes::remember(
                (int) $method['price'],
                (string) $method['name'],
                (float) $weight * 1000, // kg -> gram
                'store'
            );
            return $method;
        }, $this->storeCourierService->getShippingMethods($weight));

        // Ambil di toko (gratis), hanya untuk alamat di kota toko
        $pickupCity = (string) config('store.pickup.city', 'Makassar');
        if (config('store.pickup.enabled', true) && $pickupCity !== ''
            && stripos((string) $request->input('city', ''), $pickupCity) !== false) {
            array_unshift($methods, [
                'id' => 'pickup',
                'name' => 'Ambil di toko',
                'description' => 'Gratis. Ambil sendiri di ' . config('store.contact.address', $pickupCity) . ' setelah kami kabari pesanan siap.',
                'price' => 0,
                'courier' => 'pickup',
                'service' => 'pickup',
                'etd' => '',
                'note' => '',
                'icon' => 'store',
                'quote_id' => ShippingQuotes::remember(0, 'Ambil di toko', (float) $weight * 1000, 'pickup'),
            ]);
        }

        return response()->json([
            'success' => true,
            'methods' => $methods,
            'message' => 'Store courier shipping methods retrieved successfully'
        ]);
    }
}
