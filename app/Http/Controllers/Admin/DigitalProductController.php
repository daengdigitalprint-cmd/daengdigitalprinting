<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\DigitalDownload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class DigitalProductController extends Controller
{
    /**
     * Tampilkan daftar produk digital di admin
     */
    public function index(Request $request): Response
    {
        $query = Product::with('category')
            ->digital()
            ->latest();

        // Search filter
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Category filter
        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('name', $request->category);
            });
        }

        // Status filter
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $products = $query->paginate(10)
            ->through(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price ?? 0,
                    'originalPrice' => $product->original_price ?? 0,
                    'status' => $product->is_active ? 'active' : 'inactive',
                    'category' => $product->category ? $product->category->name : 'Uncategorized',
                    'image' => $product->image ? asset('storage/' . $product->image) : null,
                    'digital_file_name' => $product->digital_file_name,
                    'digital_file_size' => $product->digital_file_size,
                    'digital_download_limit' => $product->digital_download_limit,
                    'digital_expires_at' => $product->digital_expires_at,
                    'created_at' => $product->created_at ? $product->created_at->toISOString() : now()->toISOString(),
                ];
            });

        // Get categories for filter dropdown
        $categories = Category::active()->get(['id', 'name']);

        return Inertia::render('Admin/DigitalProducts/Index', [
            'products' => $products,
            'categories' => $categories,
            'filters' => [
                'search' => $request->search,
                'category' => $request->category,
                'status' => $request->status,
            ],
        ]);
    }

    /**
     * Tampilkan form create produk digital
     */
    public function create(): Response
    {
        $categories = Category::active()->get();

        return Inertia::render('Admin/DigitalProducts/Create', [
            'categories' => $categories,
        ]);
    }

    /**
     * Simpan produk digital baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'digital_file' => 'required|file|max:10240', // Max 10MB
            'digital_instructions' => 'nullable|string',
            'digital_download_limit' => 'nullable|integer|min:1',
            'digital_expires_at' => 'nullable|date|after:now',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Upload file digital
        $digitalFile = $request->file('digital_file');
        $digitalFilePath = $digitalFile->store('digital-products', 'private');
        $digitalFileName = $digitalFile->getClientOriginalName();
        $digitalFileSize = $this->formatFileSize($digitalFile->getSize());

        $product = Product::create([
            'name' => $validated['name'],
            'slug' => \Illuminate\Support\Str::slug($validated['name']),
            'description' => $validated['description'],
            'category_id' => $validated['category_id'],
            'price' => $validated['price'],
            'original_price' => $validated['original_price'] ? (float) $validated['original_price'] : null,
            'stock' => 999999, // Unlimited stock for digital products
            'is_digital' => true,
            'digital_file_path' => $digitalFilePath,
            'digital_file_name' => $digitalFileName,
            'digital_file_size' => $digitalFileSize,
            'digital_instructions' => $validated['digital_instructions'],
            'digital_download_limit' => $validated['digital_download_limit'],
            'digital_expires_at' => $validated['digital_expires_at'],
            'is_featured' => $request->input('is_featured', false),
            'is_active' => true,
        ]);

        // Handle multiple images
        if ($request->hasFile('images')) {
            $images = [];
            foreach ($request->file('images') as $image) {
                $imagePath = $image->store('products', 'public');
                $images[] = $imagePath;
            }
            $product->update(['images' => $images]);
        }

        // Set main image as first image if available
        if ($product->images && count($product->images) > 0) {
            $product->update(['image' => $product->images[0]]);
        }

        return redirect()->route('admin.digital-products.index')
            ->with('success', 'Produk digital berhasil ditambahkan');
    }

    /**
     * Tampilkan form edit produk digital
     */
    public function edit(int $id): Response
    {
        $product = Product::findOrFail($id);
        
        if (!$product->is_digital) {
            abort(404);
        }

        $categories = Category::active()->get();

        // Format images for frontend
        $product->images = $product->images ? array_map(function($image) {
            return asset('storage/' . $image);
        }, $product->images) : [];

        return Inertia::render('Admin/DigitalProducts/Edit', [
            'product' => $product,
            'categories' => $categories,
        ]);
    }

    /**
     * Update produk digital
     */
    public function update(Request $request, int $id)
    {
        $product = Product::findOrFail($id);
        
        if (!$product->is_digital) {
            abort(404);
        }

        // Coba ambil data dari request dengan fallback
        $name = $request->input('name', $product->name);
        $description = $request->input('description', $product->description);
        $category_id = $request->input('category_id', $product->category_id);
        $price = $request->input('price', $product->price);

        // Validasi dengan data yang sudah diambil
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|integer|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'digital_file' => 'nullable|file|max:10240', // Max 10MB
            'digital_instructions' => 'nullable|string',
            'digital_download_limit' => 'nullable|integer|min:1',
            'digital_expires_at' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Ubah dari images.* ke image
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ]);

        // Jika validasi gagal, coba ambil data dari product yang ada sebagai fallback
        $updateData = [
            'name' => $validated['name'] ?? $product->name,
            'slug' => \Illuminate\Support\Str::slug($validated['name'] ?? $product->name),
            'description' => $validated['description'] ?? $product->description,
            'category_id' => (int) ($validated['category_id'] ?? $product->category_id),
            'price' => (float) ($validated['price'] ?? $product->price),
            'original_price' => $validated['original_price'] ? (float) $validated['original_price'] : $product->original_price,
            'digital_instructions' => $validated['digital_instructions'] ?? $product->digital_instructions,
            'digital_download_limit' => $validated['digital_download_limit'] ? (int) $validated['digital_download_limit'] : $product->digital_download_limit,
            'digital_expires_at' => $validated['digital_expires_at'] ?? $product->digital_expires_at,
            'is_featured' => $request->boolean('is_featured', $product->is_featured),
            'is_active' => $request->boolean('is_active', $product->is_active),
        ];

        // Handle digital file upload if provided
        if ($request->hasFile('digital_file')) {
            // Delete old file if exists
            if ($product->digital_file_path) {
                Storage::disk('private')->delete($product->digital_file_path);
            }

            $digitalFile = $request->file('digital_file');
            $digitalFilePath = $digitalFile->store('digital-products', 'private');
            $digitalFileName = $digitalFile->getClientOriginalName();
            $digitalFileSize = $this->formatFileSize($digitalFile->getSize());

            $updateData['digital_file_path'] = $digitalFilePath;
            $updateData['digital_file_name'] = $digitalFileName;
            $updateData['digital_file_size'] = $digitalFileSize;
        }

        $product->update($updateData);

        // Handle single image upload (perbaikan dari multiple images)
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $product->update(['image' => $imagePath]);
        }

        // Handle multiple images (jika masih diperlukan)
        if ($request->hasFile('images')) {
            $images = [];
            foreach ($request->file('images') as $image) {
                $imagePath = $image->store('products', 'public');
                $images[] = $imagePath;
            }
            $product->update(['images' => $images]);
        }

        // Set main image as first image if available
        if ($product->images && count($product->images) > 0) {
            $product->update(['image' => $product->images[0]]);
        }

        // Return JSON response jika request dari AJAX
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Produk digital berhasil diperbarui',
                'product' => $product
            ]);
        }

        return redirect()->route('admin.digital-products.index')
            ->with('success', 'Produk digital berhasil diperbarui');
    }


    public function destroy(int $id)
    {
        $product = Product::findOrFail($id);
        
        if (!$product->is_digital) {
            abort(404);
        }

        // Delete digital file
        if ($product->digital_file_path) {
            Storage::disk('private')->delete($product->digital_file_path);
        }

        $product->delete();

        return redirect()->route('admin.digital-products.index')
            ->with('success', 'Produk digital berhasil dihapus');
    }

    /**
     * Tampilkan statistik download
     */
    public function downloadStats(int $id): Response
    {
        $product = Product::findOrFail($id);
        
        if (!$product->is_digital) {
            abort(404);
        }

        $downloads = DigitalDownload::with('user')
            ->where('product_id', $id)
            ->latest()
            ->get()
            ->map(function ($download) {
                return [
                    'id' => $download->id,
                    'user' => [
                        'id' => $download->user?->id,
                        'name' => $download->user?->name ?? 'Tamu',
                        'email' => $download->user?->email ?? '-',
                    ],
                    'download_count' => $download->download_count,
                    'last_downloaded_at' => $download->last_downloaded_at,
                    'is_valid' => $download->isValid(),
                    'created_at' => $download->created_at,
                ];
            });

        $stats = [
            'total_downloads' => $downloads->sum('download_count'),
            'unique_users' => $downloads->count(),
            'recent_downloads' => $downloads->where('last_downloaded_at', '>=', now()->subDays(7))->count(),
        ];

        return Inertia::render('Admin/DigitalProducts/DownloadStats', [
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'digital_file_name' => $product->digital_file_name,
                'digital_download_limit' => $product->digital_download_limit,
                'digital_expires_at' => $product->digital_expires_at,
            ],
            'downloads' => $downloads,
            'stats' => $stats,
        ]);
    }

    /**
     * Format file size untuk display
     */
    private function formatFileSize($bytes)
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }
}
