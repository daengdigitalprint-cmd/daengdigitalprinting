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
            'weight' => 'required|numeric|min:0'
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

        return response()->json([
            'success' => true,
            'methods' => $methods,
            'message' => 'Store courier shipping methods retrieved successfully'
        ]);
    }
}
