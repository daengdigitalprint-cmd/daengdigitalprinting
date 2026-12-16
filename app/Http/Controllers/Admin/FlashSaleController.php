<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FlashSale;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class FlashSaleController extends Controller
{
    private const SHOP_TZ = 'Asia/Makassar';

    public function index(): Response
    {
        $now = now();
        $flashSales = FlashSale::with('product')->latest()->get()->map(function ($flashSale) use ($now) {
            // Status sebenarnya menurut jadwal, bukan hanya saklar aktif
            $phase = !$flashSale->is_active ? 'off'
                : ($flashSale->end_at && $flashSale->end_at->lt($now) ? 'ended'
                : ($flashSale->start_at && $flashSale->start_at->gt($now) ? 'upcoming' : 'running'));

            return [
                'phase' => $phase,
                'id' => $flashSale->id,
                'product_id' => $flashSale->product_id,
                'discount_price' => (float) $flashSale->discount_price,
                // Harga flash tidak lebih murah dari harga normal: tidak ditampilkan di toko
                'not_cheaper' => $flashSale->product && (float) $flashSale->discount_price >= (float) $flashSale->product->price,
                'start_at' => $flashSale->start_at,
                'end_at' => $flashSale->end_at,
                'is_active' => $flashSale->is_active,
                'product' => [
                    'id' => $flashSale->product?->id,
                    'name' => $flashSale->product?->name ?? 'Produk dihapus',
                    'price' => (float) ($flashSale->product?->price ?? 0),
                    'image' => $flashSale->product?->image ? asset('storage/' . $flashSale->product->image) : '/images/placeholder-product.svg',
                ]
            ];
        })
            // Yang sedang berjalan di atas, lalu yang akan datang, nonaktif, dan berakhir
            ->sortBy(fn ($fs) => ['running' => 0, 'upcoming' => 1, 'off' => 2, 'ended' => 3][$fs['phase']])
            ->values();
        
        return Inertia::render('Admin/FlashSale/Index', [
            'flashSales' => $flashSales,
        ]);
    }

    public function create(): Response
    {
        $products = Product::active()->get()->map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'image' => $product->image ? asset('storage/' . $product->image) : '/images/placeholder-product.svg',
            ];
        });
        
        return Inertia::render('Admin/FlashSale/Create', [
            'products' => $products,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'discount_price' => [
                'required', 'numeric', 'min:1',
                function ($attribute, $value, $fail) use ($request) {
                    $product = \App\Models\Product::find($request->input('product_id'));
                    if ($product && (float) $value >= (float) $product->price) {
                        $fail('Harga flash sale harus lebih murah dari harga normal produk (Rp ' . number_format((float) $product->price, 0, ',', '.') . ').');
                    }
                },
            ],
            'start_at' => 'required|date',
            'end_at' => 'required|date|after:start_at',
            'is_active' => 'boolean',
        ]);
        // Jam di form admin adalah jam toko (WITA); disimpan sebagai UTC seperti waktu lain di aplikasi
        $validated['start_at'] = \Illuminate\Support\Carbon::parse($validated['start_at'], self::SHOP_TZ)->utc();
        $validated['end_at'] = \Illuminate\Support\Carbon::parse($validated['end_at'], self::SHOP_TZ)->utc();
        FlashSale::create($validated);
        return redirect()->route('admin.flash-sales.index')->with('success', 'Flash sale berhasil ditambahkan');
    }

    public function edit(FlashSale $flashSale): Response
    {
        $products = Product::active()->get()->map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'image' => $product->image ? asset('storage/' . $product->image) : '/images/placeholder-product.svg',
            ];
        });
        
        $flashSale = [
            'id' => $flashSale->id,
            'product_id' => $flashSale->product_id,
            'discount_price' => (float) $flashSale->discount_price,
            'start_at' => $flashSale->start_at,
            'end_at' => $flashSale->end_at,
            'is_active' => $flashSale->is_active,
            'product' => [
                'id' => $flashSale->product->id,
                'name' => $flashSale->product->name,
                'price' => (float) $flashSale->product->price,
                'image' => $flashSale->product->image ? asset('storage/' . $flashSale->product->image) : '/images/placeholder-product.svg',
            ]
        ];
        
        return Inertia::render('Admin/FlashSale/Edit', [
            'flashSale' => $flashSale,
            'products' => $products,
        ]);
    }

    public function update(Request $request, FlashSale $flashSale)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'discount_price' => [
                'required', 'numeric', 'min:1',
                function ($attribute, $value, $fail) use ($request) {
                    $product = \App\Models\Product::find($request->input('product_id'));
                    if ($product && (float) $value >= (float) $product->price) {
                        $fail('Harga flash sale harus lebih murah dari harga normal produk (Rp ' . number_format((float) $product->price, 0, ',', '.') . ').');
                    }
                },
            ],
            'start_at' => 'required|date',
            'end_at' => 'required|date|after:start_at',
            'is_active' => 'boolean',
        ]);
        // Jam di form admin adalah jam toko (WITA); disimpan sebagai UTC seperti waktu lain di aplikasi
        $validated['start_at'] = \Illuminate\Support\Carbon::parse($validated['start_at'], self::SHOP_TZ)->utc();
        $validated['end_at'] = \Illuminate\Support\Carbon::parse($validated['end_at'], self::SHOP_TZ)->utc();
        $flashSale->update($validated);
        return redirect()->route('admin.flash-sales.index')->with('success', 'Flash sale berhasil diperbarui');
    }

    public function destroy(FlashSale $flashSale)
    {
        $flashSale->delete();
        return redirect()->route('admin.flash-sales.index')->with('success', 'Flash sale berhasil dihapus');
    }
}
