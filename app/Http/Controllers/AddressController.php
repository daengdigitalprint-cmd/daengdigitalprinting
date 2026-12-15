<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AddressController extends Controller
{
    public function store(Request $request)
    {
        $data = $this->validated($request);
        $user = $request->user();

        try {
            DB::transaction(function () use ($user, $data) {
                // Alamat pertama selalu menjadi alamat utama
                $makePrimary = $data['is_primary'] || ! $user->addresses()->exists();

                if ($makePrimary) {
                    $user->addresses()->update(['is_primary' => false]);
                }

                $user->addresses()->create([...$data, 'is_primary' => $makePrimary]);
            });
        } catch (\Throwable $e) {
            Log::error('Error creating address: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Gagal menambahkan alamat. Coba lagi.');
        }

        return redirect()->back()->with('success', 'Alamat berhasil ditambahkan.');
    }

    public function update(Request $request, Address $address)
    {
        $this->authorizeOwner($request, $address);

        $data = $this->validated($request);
        $user = $request->user();

        DB::transaction(function () use ($user, $address, $data) {
            // Alamat utama tidak bisa dilepas begitu saja; pilih alamat lain sebagai utama
            $data['is_primary'] = $data['is_primary'] || $address->is_primary;

            if ($data['is_primary']) {
                $user->addresses()->where('id', '!=', $address->id)->update(['is_primary' => false]);
            }

            $address->update($data);
        });

        return redirect()->back()->with('success', 'Alamat berhasil diperbarui.');
    }

    public function setPrimary(Request $request, Address $address)
    {
        $this->authorizeOwner($request, $address);

        DB::transaction(function () use ($request, $address) {
            $request->user()->addresses()->where('id', '!=', $address->id)->update(['is_primary' => false]);
            $address->update(['is_primary' => true]);
        });

        return redirect()->back()->with('success', 'Alamat utama diganti.');
    }

    public function destroy(Request $request, Address $address)
    {
        $this->authorizeOwner($request, $address);

        DB::transaction(function () use ($request, $address) {
            $wasPrimary = $address->is_primary;
            $address->delete();

            // Alamat utama dihapus: alamat terbaru yang tersisa menggantikannya
            if ($wasPrimary) {
                $request->user()->addresses()->latest()->first()?->update(['is_primary' => true]);
            }
        });

        return redirect()->back()->with('success', 'Alamat berhasil dihapus.');
    }

    private function authorizeOwner(Request $request, Address $address): void
    {
        abort_if($address->user_id !== $request->user()->id, 403);
    }

    /**
     * Wilayah wajib lengkap sampai kelurahan/desa: kode kelurahan dipakai
     * untuk menghitung ongkir di checkout.
     */
    private function validated(Request $request): array
    {
        $request->merge([
            'phone' => preg_replace('/[\s\-().]/', '', (string) $request->input('phone')),
            'postal_code' => trim((string) $request->input('postal_code')),
        ]);

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => ['required', 'string', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'address' => 'required|string|min:10|max:500',
            'province_id' => 'required|integer',
            'province_name' => 'required|string|max:255',
            'city_id' => 'required|integer',
            'city_name' => 'required|string|max:255',
            'city' => 'nullable|string|max:255',
            'district_id' => 'required|integer',
            'district_name' => 'required|string|max:255',
            'subdistrict_id' => 'required|integer',
            'subdistrict_name' => 'required|string|max:255',
            'postal_code' => ['required', 'regex:/^[0-9]{5}$/'],
            'is_primary' => 'boolean',
        ], [
            'name.required' => 'Nama penerima wajib diisi.',
            'name.max' => 'Nama penerima maksimal 100 karakter.',
            'phone.required' => 'Nomor HP wajib diisi.',
            'phone.regex' => 'Nomor HP tidak valid. Contoh: 081234567890.',
            'address.required' => 'Alamat lengkap wajib diisi.',
            'address.min' => 'Alamat terlalu singkat. Sertakan nama jalan dan nomor rumah.',
            'address.max' => 'Alamat maksimal 500 karakter.',
            'province_id.required' => 'Pilih provinsi.',
            'province_name.required' => 'Pilih provinsi.',
            'city_id.required' => 'Pilih kota/kabupaten.',
            'city_name.required' => 'Pilih kota/kabupaten.',
            'district_id.required' => 'Pilih kecamatan.',
            'district_name.required' => 'Pilih kecamatan.',
            'subdistrict_id.required' => 'Pilih kelurahan/desa.',
            'subdistrict_name.required' => 'Pilih kelurahan/desa.',
            'postal_code.required' => 'Kode pos wajib diisi.',
            'postal_code.regex' => 'Kode pos harus 5 angka.',
        ]);

        $data['city'] = ($data['city'] ?? null) ?: $data['city_name'];
        $data['is_primary'] = $request->boolean('is_primary');

        return $data;
    }
}
