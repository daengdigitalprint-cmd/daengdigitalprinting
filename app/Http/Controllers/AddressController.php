<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AddressController extends Controller
{
    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'province_id' => 'nullable|integer',
            'province_name' => 'nullable|string|max:255',
            'city_id' => 'nullable|integer',
            'city_name' => 'nullable|string|max:255',
            'city' => 'required|string|max:255',
            'district_id' => 'nullable|integer',
            'district_name' => 'nullable|string|max:255',
            'subdistrict_id' => 'nullable|integer',
            'subdistrict_name' => 'nullable|string|max:255',
            'postal_code' => 'required|string|max:10',
            'is_primary' => 'boolean',
        ]);

        $user = $request->user();

        // If this is primary address, unset other primary addresses
        if ($request->is_primary) {
            $user->addresses()->update(['is_primary' => false]);
        }

        try {
            $address = $user->addresses()->create([
                'user_id' => $user->id,
                'name' => $request->name,
                'phone' => $request->phone,
                'address' => $request->address,
                'province_id' => $request->province_id,
                'province_name' => $request->province_name,
                'city_id' => $request->city_id,
                'city_name' => $request->city_name,
                'city' => $request->city,
                'district_id' => $request->district_id,
                'district_name' => $request->district_name,
                'subdistrict_id' => $request->subdistrict_id,
                'subdistrict_name' => $request->subdistrict_name,
                'postal_code' => $request->postal_code,
                'is_primary' => $request->boolean('is_primary'),
            ]);

            return redirect()->back()->with('success', 'Alamat berhasil ditambahkan!');
        } catch (\Exception $e) {
            Log::error('Error creating address: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menambahkan alamat.');
        }
    }

    public function update(Request $request, Address $address)
    {
        // Ensure user owns this address
        if ($address->user_id !== $request->user()->id) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'province_id' => 'nullable|integer',
            'province_name' => 'nullable|string|max:255',
            'city_id' => 'nullable|integer',
            'city_name' => 'nullable|string|max:255',
            'city' => 'required|string|max:255',
            'district_id' => 'nullable|integer',
            'district_name' => 'nullable|string|max:255',
            'subdistrict_id' => 'nullable|integer',
            'subdistrict_name' => 'nullable|string|max:255',
            'postal_code' => 'required|string|max:10',
            'is_primary' => 'boolean',
        ]);

        // If this is primary address, unset other primary addresses
        if ($request->is_primary) {
            $request->user()->addresses()->where('id', '!=', $address->id)->update(['is_primary' => false]);
        }

        $address->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
            'province_id' => $request->province_id,
            'province_name' => $request->province_name,
            'city_id' => $request->city_id,
            'city_name' => $request->city_name,
            'city' => $request->city,
            'district_id' => $request->district_id,
            'district_name' => $request->district_name,
            'subdistrict_id' => $request->subdistrict_id,
            'subdistrict_name' => $request->subdistrict_name,
            'postal_code' => $request->postal_code,
            'is_primary' => $request->boolean('is_primary'),
        ]);

        return redirect()->back()->with('success', 'Alamat berhasil diperbarui!');
    }

    public function destroy(Request $request, Address $address)
    {
        // Ensure user owns this address
        if ($address->user_id !== $request->user()->id) {
            abort(403);
        }

        $address->delete();

        return redirect()->back()->with('success', 'Alamat berhasil dihapus!');
    }
}
