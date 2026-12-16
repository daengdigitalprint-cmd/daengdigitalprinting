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
            'subtotal' => 'nullable|integer|min:0',
        ]);

        $weight = $request->weight;
        $city = (string) $request->input('city', '');
        $subtotal = $request->filled('subtotal') ? (int) $request->input('subtotal') : null;
        $methods = array_map(function ($method) use ($weight) {
            // quote_id: ongkir saat pesanan dibuat diambil dari sesi, bukan dari browser.
            // Syarat gratis ongkir (minimal belanja, kota) dicek ulang di OrderController.
            $method['quote_id'] = ShippingQuotes::remember(
                (int) $method['price'],
                (string) $method['name'],
                (float) $weight * 1000, // kg -> gram
                'store',
                array_filter([
                    'min_subtotal' => $method['free_shipping'] ? $method['free_shipping_min_order'] : 0,
                    'city' => $method['free_shipping'] ? $method['free_shipping_city'] : null,
                    'service_area' => $method['service_area'],
                ])
            );
            unset($method['free_shipping_min_order'], $method['free_shipping_city'], $method['service_area']);
            return $method;
        }, $this->storeCourierService->getShippingMethods($weight, $subtotal, $city));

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
