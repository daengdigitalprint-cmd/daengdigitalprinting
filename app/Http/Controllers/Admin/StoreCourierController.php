<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreCourier;
use Illuminate\Http\Request;
use Inertia\Inertia;

class StoreCourierController extends Controller
{
    public function index()
    {
        $couriers = StoreCourier::ordered()->get();

        return Inertia::render('Admin/StoreCouriers/Index', [
            'couriers' => $couriers
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/StoreCouriers/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:store_couriers,code',
            'description' => 'nullable|string',
            'base_price' => 'required|numeric|min:0',
            'price_per_kg' => 'required|numeric|min:0',
            'min_weight' => 'required|numeric|min:0',
            'max_weight' => 'required|numeric|min:0',
            'estimated_days' => 'required|string|max:255',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
            'logo' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        StoreCourier::create($request->all());

        return redirect()->route('admin.store-couriers.index')
            ->with('success', 'Kurir toko berhasil ditambahkan');
    }

    public function edit(StoreCourier $storeCourier)
    {
        return Inertia::render('Admin/StoreCouriers/Edit', [
            'courier' => $storeCourier
        ]);
    }

    public function update(Request $request, StoreCourier $storeCourier)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:store_couriers,code,' . $storeCourier->id,
            'description' => 'nullable|string',
            'base_price' => 'required|numeric|min:0',
            'price_per_kg' => 'required|numeric|min:0',
            'min_weight' => 'required|numeric|min:0',
            'max_weight' => 'required|numeric|min:0',
            'estimated_days' => 'required|string|max:255',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
            'logo' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        $storeCourier->update($request->all());

        return redirect()->route('admin.store-couriers.index')
            ->with('success', 'Kurir toko berhasil diupdate');
    }

    public function destroy(StoreCourier $storeCourier)
    {
        $storeCourier->delete();

        return redirect()->route('admin.store-couriers.index')
            ->with('success', 'Kurir toko berhasil dihapus');
    }

    public function toggleStatus(StoreCourier $storeCourier)
    {
        $storeCourier->update([
            'is_active' => !$storeCourier->is_active
        ]);

        return redirect()->route('admin.store-couriers.index')
            ->with('success', 'Status kurir toko berhasil diubah');
    }
}
