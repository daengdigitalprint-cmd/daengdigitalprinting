<?php

namespace App\Services;

use App\Models\StoreCourier;

class StoreCourierService
{
    public function getActiveCouriers()
    {
        return StoreCourier::active()->ordered()->get();
    }

    public function calculateShippingCost($courierId, $weight)
    {
        $courier = StoreCourier::find($courierId);
        
        if (!$courier || !$courier->is_active) {
            return null;
        }

        if ($weight < $courier->min_weight || $weight > $courier->max_weight) {
            return null;
        }

        return $courier->calculateShippingCost($weight);
    }

    public function getShippingMethods($weight)
    {
        $couriers = $this->getActiveCouriers();
        $methods = [];

        foreach ($couriers as $courier) {
            $cost = $this->calculateShippingCost($courier->id, $weight);
            
            if ($cost !== null) {
                $methods[] = [
                    'id' => 'store_' . $courier->code,
                    'name' => $courier->name,
                    'description' => $courier->description,
                    'price' => $cost,
                    'courier' => 'store',
                    'service' => $courier->code,
                    'etd' => $courier->estimated_days,
                    'note' => 'Kurir toko',
                    'icon' => 'store',
                    'logo' => $courier->logo,
                    'formatted_price' => $courier->formatted_price
                ];
            }
        }

        return $methods;
    }

    public function getCourierByCode($code)
    {
        return StoreCourier::where('code', $code)->first();
    }
}
