<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use App\Services\HostingUploadService;

class ProductController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Product::with('category')->latest();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('name', $request->category);
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        if ($request->filled('stock')) {
            switch ($request->stock) {
                case 'in_stock':
                    $query->where(fn ($q) => $q->where('stock', '>', 10)->orWhere('made_to_order', true));
                    break;
                case 'low_stock':
                    $query->where('made_to_order', false)->whereBetween('stock', [1, 10]);
                    break;
                case 'out_of_stock':
                    $query->where('made_to_order', false)->where('stock', 0);
                    break;
            }
        }

        $products = $query->paginate(10)
            ->withQueryString()
            ->through(function ($product) {
                $imageUrl = $product->image ? asset('storage/' . $product->image) : null;
                $imagesUrls = [];

                if ($product->images && is_array($product->images)) {
                    foreach ($product->images as $image) {
                        $imagesUrls[] = asset('storage/' . $image);
                    }
                }

                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price ?? 0,
                    'originalPrice' => $product->price ?? 0,
                    'stock' => $product->stock ?? 0,
                    'made_to_order' => (bool) $product->made_to_order,
                    'status' => $product->is_active ? 'active' : 'inactive',
                    'category' => $product->category ? $product->category->name : 'Uncategorized',
                    'image' => $imageUrl,
                    'images' => $imagesUrls,
                    'is_featured' => $product->is_featured,
                    'created_at' => $product->created_at ? $product->created_at->toISOString() : now()->toISOString(),
                ];
            });

        $categories = Category::active()->get(['id', 'name']);

        return Inertia::render('Admin/Products/Index', [
            'products' => $products,
            'categories' => $categories,
            'filters' => [
                'search' => $request->search,
                'category' => $request->category,
                'status' => $request->status,
                'stock' => $request->stock,
            ],
        ]);
    }

    public function create(): Response
    {
        $categories = Category::active()->get();
        $fieldTemplates = \App\Models\ProductFieldTemplate::with('category')
            ->ordered()
            ->get()
            ->groupBy('category_id');

        return Inertia::render('Admin/Products/Create', [
            'categories' => $categories,
            'fieldTemplates' => $fieldTemplates,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'made_to_order' => 'boolean',
            'stock' => 'exclude_if:made_to_order,1|required|integer|min:0',
            'weight' => 'nullable|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'shopee_link' => 'nullable|url|max:255',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:8192',
        ]);

        $product = Product::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'],
            'category_id' => $validated['category_id'],
            'price' => $validated['price'],
            'original_price' => $validated['original_price'] ? (float) $validated['original_price'] : null,
            'made_to_order' => $request->boolean('made_to_order'),
            'stock' => $validated['stock'] ?? 0,
            'weight' => $validated['weight'] ? (int) $validated['weight'] : null,
            'shopee_link' => $validated['shopee_link'],
            'product_details' => json_decode($request->input('product_details', '{}'), true),
            'specifications' => json_decode($request->input('specifications', '{}'), true),
            'is_featured' => $request->boolean('is_featured'),
            // Pilihan Status di form (sebelumnya diabaikan, produk selalu aktif)
            'is_active' => $request->input('status', 'active') !== 'inactive',
        ]);

        if ($request->hasFile('images')) {
            $uploadResult = HostingUploadService::uploadMultipleFiles(
                $request->file('images'), 
                'products', 
                'public'
            );

            if ($uploadResult['success']) {
                $images = array_map(function($result) {
                    return $result['path'];
                }, $uploadResult['results']);
                
                $product->update(['images' => $images]);
            } else {
                Log::error('Product image upload failed', [
                    'product_id' => $product->id,
                    'failed_count' => $uploadResult['failed_count'],
                ]);
            }
        }

        if ($product->images && count($product->images) > 0) {
            $product->update(['image' => $product->images[0]]);
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit(int $id): Response
    {
        $product = Product::findOrFail($id);
        $categories = Category::active()->get();
        $fieldTemplates = \App\Models\ProductFieldTemplate::with('category')
            ->ordered()
            ->get()
            ->groupBy('category_id');

        $product->images = $product->images ? array_map(function($image) {
            return asset('storage/' . $image);
        }, $product->images) : [];

        if (is_string($product->product_details)) {
            $product->product_details = json_decode($product->product_details, true) ?: [];
        }
        if (is_string($product->specifications)) {
            $product->specifications = json_decode($product->specifications, true) ?: [];
        }

        return Inertia::render('Admin/Products/Edit', [
            'product' => $product,
            'categories' => $categories,
            'fieldTemplates' => $fieldTemplates,
        ]);
    }

    public function update(Request $request, int $id)
    {
        try {
            $product = Product::findOrFail($id);

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'category_id' => 'required|exists:categories,id',
                'price' => 'required|numeric|min:0',
                'original_price' => 'nullable|numeric|min:0',
                'made_to_order' => 'boolean',
                'stock' => 'exclude_if:made_to_order,1|required|integer|min:0',
                'weight' => 'nullable|numeric|min:0',
                'shopee_link' => 'nullable|url|max:255',
                'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:8192',
            ]);

            $product->update([
                'name' => $validated['name'],
                'slug' => Str::slug($validated['name']),
                'description' => $validated['description'],
                'category_id' => $validated['category_id'],
                'price' => $validated['price'],
                'original_price' => $validated['original_price'] ? (float) $validated['original_price'] : null,
                'made_to_order' => $request->boolean('made_to_order'),
                'stock' => $validated['stock'] ?? $product->stock,
                'weight' => $validated['weight'] ? (int) $validated['weight'] : null,
                'shopee_link' => $validated['shopee_link'],
                'specifications' => json_decode($request->input('specifications', '{}'), true),
                'is_featured' => $request->boolean('is_featured'),
                'is_active' => $request->filled('status')
                    ? $request->input('status') !== 'inactive'
                    : $product->is_active,
            ]);

            $current = is_array($product->images) ? array_values($product->images) : [];

            // Form baru mengirim gambar lama yang dipertahankan (indeks). Form lama
            // tanpa images_state: unggahan baru mengganti semua gambar seperti dulu.
            if ($request->boolean('images_state')) {
                $keep = array_unique(array_map('intval', (array) $request->input('keep_images', [])));
                $kept = array_values(array_filter($current, fn ($path, $i) => in_array($i, $keep, true), ARRAY_FILTER_USE_BOTH));
            } else {
                $kept = $request->hasFile('images') ? [] : $current;
            }

            $newImages = [];
            if ($request->hasFile('images')) {
                $uploadResult = HostingUploadService::uploadMultipleFiles(
                    $request->file('images'),
                    'products',
                    'public'
                );
                $newImages = array_values(array_map(fn ($result) => $result['path'], array_filter(
                    $uploadResult['results'] ?? [],
                    fn ($result) => !empty($result['path'])
                )));
                if (!$uploadResult['success']) {
                    Log::error('Product image update failed', [
                        'product_id' => $id,
                        'failed_count' => $uploadResult['failed_count'],
                    ]);
                }
            }

            $images = array_values(array_merge($kept, $newImages));
            if ($images !== $current) {
                // Hapus file yang tidak dipakai lagi, setelah unggahan baru berhasil
                foreach (array_diff($current, $images) as $oldImage) {
                    HostingUploadService::deleteFile($oldImage, 'public');
                }
                $product->update(['images' => $images, 'image' => $images[0] ?? null]);
            } elseif ($images) {
                $product->update(['image' => $images[0]]);
            }

            return redirect()->route('admin.products.index')
                ->with('success', 'Produk berhasil diperbarui');

        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            Log::error('Error updating product', [
                'product_id' => $id,
                'error' => $e->getMessage(),
            ]);
            
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Terjadi kesalahan saat menyimpan data.']);
        }
    }

    public function destroy(int $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus');
    }
}
