<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreCourier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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
        $this->normalizeFreeShipping($request);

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
            'logo' => ['nullable', 'string', 'max:500', 'regex:#^(https?://|/storage/couriers/)[^\s"\'<>]+$#'],
            'logo_file' => self::LOGO_RULES,
            'remove_logo' => 'nullable|boolean',
            'free_shipping' => 'boolean',
            'free_shipping_min_order' => 'integer|min:0|max:1000000000',
            'free_shipping_city' => 'nullable|string|max:100',
            'service_area' => 'nullable|string|max:100',
            'notes' => 'nullable|string'
        ], self::LOGO_MESSAGES);

        $courier = StoreCourier::create($request->except(['logo', 'logo_file', 'remove_logo']));
        $this->saveLogo($request, $courier);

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
        $this->normalizeFreeShipping($request);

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
            'logo' => ['nullable', 'string', 'max:500', 'regex:#^(https?://|/storage/couriers/)[^\s"\'<>]+$#'],
            'logo_file' => self::LOGO_RULES,
            'remove_logo' => 'nullable|boolean',
            'free_shipping' => 'boolean',
            'free_shipping_min_order' => 'integer|min:0|max:1000000000',
            'free_shipping_city' => 'nullable|string|max:100',
            'service_area' => 'nullable|string|max:100',
            'notes' => 'nullable|string'
        ], self::LOGO_MESSAGES);

        $storeCourier->update($request->except(['logo', 'logo_file', 'remove_logo']));
        $this->saveLogo($request, $storeCourier);

        return redirect()->route('admin.store-couriers.index')
            ->with('success', 'Kurir toko berhasil diupdate');
    }

    public function destroy(StoreCourier $storeCourier)
    {
        $this->deleteUploadedLogo($storeCourier->logo);
        $storeCourier->delete();

        return redirect()->route('admin.store-couriers.index')
            ->with('success', 'Kurir toko berhasil dihapus');
    }

    private function normalizeFreeShipping(Request $request): void
    {
        $min = preg_replace('/\D+/', '', (string) $request->input('free_shipping_min_order', '0'));
        $request->merge([
            'free_shipping' => $request->boolean('free_shipping'),
            'free_shipping_min_order' => $min === '' ? 0 : (int) $min,
            'free_shipping_city' => trim((string) $request->input('free_shipping_city', '')) ?: null,
            'service_area' => trim((string) $request->input('service_area', '')) ?: null,
        ]);
    }

    // SVG tidak diizinkan: bisa berisi skrip
    private const LOGO_RULES = 'nullable|image|mimes:png,jpg,jpeg,webp|max:1024|dimensions:max_width=2000,max_height=2000';

    private const LOGO_MESSAGES = [
        'logo_file.image' => 'Ikon harus berupa gambar.',
        'logo_file.mimes' => 'Ikon harus berformat PNG, JPG atau WEBP.',
        'logo_file.max' => 'Ukuran ikon maksimal 1 MB.',
        'logo_file.dimensions' => 'Ukuran ikon maksimal 2000 x 2000 piksel.',
        'logo.regex' => 'URL logo harus diawali http:// atau https://.',
    ];

    private const LOGO_DIR = 'couriers';

    /**
     * Ikon kurir: file yang di-upload admin diutamakan; "hapus" mengosongkan;
     * selain itu URL logo dari form (bila dikirim) dipakai.
     */
    private function saveLogo(Request $request, StoreCourier $courier): void
    {
        $old = $courier->logo;

        if ($request->hasFile('logo_file')) {
            $path = $request->file('logo_file')->store(self::LOGO_DIR, 'public');
            $new = '/storage/' . $path;
        } elseif ($request->boolean('remove_logo')) {
            $new = null;
        } elseif ($request->has('logo')) {
            $new = $request->input('logo') ?: null;
        } else {
            return;
        }

        if ($new !== $old) {
            $courier->update(['logo' => $new]);
            $this->deleteUploadedLogo($old);
        }
    }

    private function deleteUploadedLogo(?string $logo): void
    {
        $prefix = '/storage/' . self::LOGO_DIR . '/';
        if ($logo && str_starts_with($logo, $prefix)) {
            $path = substr($logo, strlen('/storage/'));
            if (! str_contains($path, '..')) {
                Storage::disk('public')->delete($path);
            }
        }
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
