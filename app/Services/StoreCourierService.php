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

    /**
     * @param  int|null  $subtotal  Total belanja, untuk syarat gratis ongkir
     * @param  string  $city  Kota tujuan, untuk area gratis ongkir
     */
    public function getShippingMethods($weight, ?int $subtotal = null, string $city = '')
    {
        $couriers = $this->getActiveCouriers();
        $methods = [];

        foreach ($couriers as $courier) {
            // Kurir toko hanya ditawarkan di area layanannya
            if (!$courier->servesCity($city)) {
                continue;
            }

            $cost = $this->calculateShippingCost($courier->id, $weight);
            
            if ($cost !== null) {
                $free = $subtotal !== null && $courier->freeShippingApplies($subtotal, $city);
                $note = 'Kurir toko';
                if ($free) {
                    $note = 'Gratis ongkir';
                } elseif ($courier->free_shipping && $courier->freeShippingCovers($city) && $courier->free_shipping_min_order > 0) {
                    $note = 'Gratis ongkir min. belanja Rp ' . number_format($courier->free_shipping_min_order, 0, ',', '.');
                }

                $methods[] = [
                    'id' => 'store_' . $courier->code,
                    'name' => $courier->name,
                    'description' => $courier->description,
                    'price' => $free ? 0 : $cost,
                    'original_price' => $free ? $cost : null,
                    'free_shipping' => $free,
                    // Syarat yang dicek ulang saat pesanan dibuat
                    'free_shipping_min_order' => $free ? (int) $courier->free_shipping_min_order : 0,
                    'free_shipping_city' => $free ? (trim((string) $courier->free_shipping_city) ?: null) : null,
                    // Dicek ulang dengan kota di alamat pesanan
                    'service_area' => trim((string) $courier->service_area) ?: null,
                    'courier' => 'store',
                    'service' => $courier->code,
                    'etd' => $courier->estimated_days,
                    'note' => $note,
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
