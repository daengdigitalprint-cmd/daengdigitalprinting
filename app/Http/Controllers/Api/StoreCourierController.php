<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\StoreCourierService;
use Illuminate\Http\Request;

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
        $methods = $this->storeCourierService->getShippingMethods($weight);

        return response()->json([
            'success' => true,
            'methods' => $methods,
            'message' => 'Store courier shipping methods retrieved successfully'
        ]);
    }
}
