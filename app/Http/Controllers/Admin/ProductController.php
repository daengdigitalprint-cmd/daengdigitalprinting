<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Services\HostingUploadService;

class ProductController extends Controller
{
    public function index(Request $request): Response
    {
        \Log::info('=== PRODUCT INDEX START ===', [
            'request_url' => $request->fullUrl(),
            'user_id' => auth()->id(),
            'timestamp' => now()->toISOString()
        ]);

        $query = Product::with('category')->latest();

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

        // Stock filter
        if ($request->filled('stock')) {
            switch ($request->stock) {
                case 'in_stock':
                    $query->where('stock', '>', 10);
                    break;
                case 'low_stock':
                    $query->whereBetween('stock', [1, 10]);
                    break;
                case 'out_of_stock':
                    $query->where('stock', 0);
                    break;
            }
        }

        $products = $query->paginate(10)
            ->through(function ($product) {
                \Log::info('Processing product for index', [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'raw_image' => $product->image,
                    'raw_images' => $product->images,
                    'storage_disk_url' => config('filesystems.disks.public.url'),
                    'app_url' => config('app.url')
                ]);

                // Generate image URLs
                $imageUrl = null;
                $imagesUrls = [];

                if ($product->image) {
                    $imageUrl = asset('storage/' . $product->image);
                    \Log::info('Main image URL generated', [
                        'product_id' => $product->id,
                        'raw_path' => $product->image,
                        'generated_url' => $imageUrl,
                        'storage_exists' => Storage::disk('public')->exists($product->image),
                        'public_exists' => file_exists(public_path('storage/' . $product->image))
                    ]);
                }

                if ($product->images && is_array($product->images)) {
                    foreach ($product->images as $index => $image) {
                        $url = asset('storage/' . $image);
                        $imagesUrls[] = $url;
                        
                        \Log::info('Additional image URL generated', [
                            'product_id' => $product->id,
                            'image_index' => $index,
                            'raw_path' => $image,
                            'generated_url' => $url,
                            'storage_exists' => Storage::disk('public')->exists($image),
                            'public_exists' => file_exists(public_path('storage/' . $image))
                        ]);
                    }
                }

                $result = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price ?? 0,
                    'originalPrice' => $product->price ?? 0,
                    'stock' => $product->stock ?? 0,
                    'status' => $product->is_active ? 'active' : 'inactive',
                    'category' => $product->category ? $product->category->name : 'Uncategorized',
                    'image' => $imageUrl,
                    'images' => $imagesUrls,
                    'is_featured' => $product->is_featured,
                    'created_at' => $product->created_at ? $product->created_at->toISOString() : now()->toISOString(),
                ];

                \Log::info('Product processed for frontend', [
                    'product_id' => $product->id,
                    'final_image' => $result['image'],
                    'final_images' => $result['images']
                ]);

                return $result;
            });

        // Get categories for filter dropdown
        $categories = Category::active()->get(['id', 'name']);

        \Log::info('=== PRODUCT INDEX COMPLETE ===', [
            'total_products' => $products->total(),
            'current_page' => $products->currentPage(),
            'per_page' => $products->perPage()
        ]);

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
        \Log::info('=== PRODUCT STORE START ===', [
            'request_data' => $request->all(),
            'files' => $request->allFiles(),
            'user_id' => auth()->id(),
            'timestamp' => now()->toISOString()
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'weight' => 'nullable|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'shopee_link' => 'nullable|url|max:255',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        \Log::info('Validation passed', ['validated_data' => $validated]);

        $product = Product::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'],
            'category_id' => $validated['category_id'],
            'price' => $validated['price'],
            'original_price' => $validated['original_price'] ? (float) $validated['original_price'] : null,
            'stock' => $validated['stock'],
            'weight' => $validated['weight'] ? (int) $validated['weight'] : null,
            'shopee_link' => $validated['shopee_link'],
            'product_details' => json_decode($request->input('product_details', '{}'), true),
            'specifications' => json_decode($request->input('specifications', '{}'), true),
            'is_featured' => $request->input('is_featured', false),
            'is_active' => true,
        ]);

        \Log::info('Product created', [
            'product_id' => $product->id,
            'product_name' => $product->name,
            'storage_disk' => config('filesystems.default'),
            'public_disk_url' => config('filesystems.disks.public.url')
        ]);

        // Handle multiple images dengan HostingUploadService
        if ($request->hasFile('images')) {
            \Log::info('Processing images with HostingUploadService', [
                'image_count' => count($request->file('images')),
                'storage_path' => storage_path('app/public/products'),
                'public_path' => public_path('storage/products')
            ]);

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
                
                \Log::info('Images uploaded successfully with HostingUploadService', [
                    'product_id' => $product->id,
                    'images_array' => $images,
                    'upload_methods' => array_map(function($result) {
                        return $result['method'];
                    }, $uploadResult['results']),
                    'product_images_field' => $product->fresh()->images
                ]);
            } else {
                \Log::error('Image upload failed with HostingUploadService', [
                    'product_id' => $product->id,
                    'failed_count' => $uploadResult['failed_count'],
                    'results' => $uploadResult['results']
                ]);
            }
        } else {
            \Log::info('No images uploaded');
        }

        // Set main image as first image if available
        if ($product->images && count($product->images) > 0) {
            $product->update(['image' => $product->images[0]]);
            \Log::info('Main image set', [
                'main_image' => $product->images[0],
                'main_image_url' => asset('storage/' . $product->images[0])
            ]);
        }

        \Log::info('=== PRODUCT STORE COMPLETE ===', [
            'product_id' => $product->id,
            'final_image' => $product->fresh()->image,
            'final_images' => $product->fresh()->images
        ]);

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

        // Format images for frontend
        $product->images = $product->images ? array_map(function($image) {
            return asset('storage/' . $image);
        }, $product->images) : [];

        // Pastikan product_details dan specifications dalam format yang benar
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
            \Log::info('Product update request received', [
                'product_id' => $id,
                'request_data' => $request->all(),
                'user_id' => auth()->id(),
                'user_email' => auth()->user()->email ?? 'unknown'
            ]);

            $product = Product::findOrFail($id);

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'category_id' => 'required|exists:categories,id',
                'price' => 'required|numeric|min:0',
                'original_price' => 'nullable|numeric|min:0',
                'stock' => 'required|integer|min:0',
                'weight' => 'nullable|numeric|min:0',
                'shopee_link' => 'nullable|url|max:255',
                'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            \Log::info('Validation passed', ['validated_data' => $validated]);

            $updateData = [
                'name' => $validated['name'],
                'slug' => Str::slug($validated['name']),
                'description' => $validated['description'],
                'category_id' => $validated['category_id'],
                'price' => $validated['price'],
                'original_price' => $validated['original_price'] ? (float) $validated['original_price'] : null,
                'stock' => $validated['stock'],
                'weight' => $validated['weight'] ? (int) $validated['weight'] : null,
                'shopee_link' => $validated['shopee_link'],
                'specifications' => json_decode($request->input('specifications', '{}'), true),
                'is_featured' => $request->boolean('is_featured'),
            ];

            \Log::info('Updating product with data', ['update_data' => $updateData]);

            $product->update($updateData);

            // Handle multiple images dengan HostingUploadService untuk update
            if ($request->hasFile('images')) {
                \Log::info('Processing images for update with HostingUploadService', [
                    'product_id' => $id,
                    'image_count' => count($request->file('images')),
                    'old_images' => $product->images,
                    'storage_path' => storage_path('app/public/products'),
                    'public_path' => public_path('storage/products')
                ]);

                // Delete old images first
                if ($product->images && is_array($product->images)) {
                    foreach ($product->images as $oldImage) {
                        HostingUploadService::deleteFile($oldImage, 'public');
                    }
                }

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
                    
                    \Log::info('Update images uploaded successfully with HostingUploadService', [
                        'product_id' => $id,
                        'images_array' => $images,
                        'upload_methods' => array_map(function($result) {
                            return $result['method'];
                        }, $uploadResult['results']),
                        'product_images_field' => $product->fresh()->images
                    ]);
                } else {
                    \Log::error('Update image upload failed with HostingUploadService', [
                        'product_id' => $id,
                        'failed_count' => $uploadResult['failed_count'],
                        'results' => $uploadResult['results']
                    ]);
                }
            } else {
                \Log::info('No new images uploaded for update', ['product_id' => $id]);
            }

            // Set main image as first image if available
            if ($product->images && count($product->images) > 0) {
                $product->update(['image' => $product->images[0]]);
                \Log::info('Update main image set', [
                    'product_id' => $id,
                    'main_image' => $product->images[0],
                    'main_image_url' => asset('storage/' . $product->images[0])
                ]);
            }

            \Log::info('Product updated successfully', ['product_id' => $id]);

            return redirect()->route('admin.products.index')
                ->with('success', 'Produk berhasil diperbarui');

        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation failed in product update', [
                'product_id' => $id,
                'errors' => $e->errors(),
                'request_data' => $request->all()
            ]);
            
            throw $e;
        } catch (\Exception $e) {
            \Log::error('Error updating product', [
                'product_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
            
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()]);
        }
    }

    public function destroy(int $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus');
    }

    public function testUpdate(Request $request, int $id)
    {
        try {
            \Log::info('Test update request received', [
                'product_id' => $id,
                'request_data' => $request->all(),
                'headers' => $request->headers->all(),
                'user_id' => auth()->id(),
                'user_email' => auth()->user()->email ?? 'unknown',
                'session_id' => session()->getId(),
                'csrf_token' => $request->header('X-CSRF-TOKEN'),
                'method' => $request->method()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Test update successful',
                'data' => [
                    'product_id' => $id,
                    'request_data' => $request->all(),
                    'user_id' => auth()->id(),
                    'session_id' => session()->getId()
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Test update failed', [
                'product_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Test update failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function debugStorage()
    {
        \Log::info('=== STORAGE DEBUG START ===');

        try {
            // Check storage configuration
            $storageConfig = [
                'default_disk' => config('filesystems.default'),
                'public_disk_url' => config('filesystems.disks.public.url'),
                'public_disk_root' => config('filesystems.disks.public.root'),
                'app_url' => config('app.url'),
                'app_env' => config('app.env'),
                'storage_path' => storage_path(),
                'public_path' => public_path(),
                'storage_link_exists' => file_exists(public_path('storage')),
                'storage_link_target' => readlink(public_path('storage')) ?? 'No symlink'
            ];

            \Log::info('Storage configuration', $storageConfig);

            // Check storage directories
            $storageDirs = [
                'storage_app_public' => storage_path('app/public'),
                'storage_app_public_products' => storage_path('app/public/products'),
                'public_storage' => public_path('storage'),
                'public_storage_products' => public_path('storage/products')
            ];

            foreach ($storageDirs as $name => $path) {
                $exists = is_dir($path);
                $writable = is_writable($path);
                $files = $exists ? count(scandir($path)) - 2 : 0; // -2 for . and ..
                
                \Log::info("Directory check: {$name}", [
                    'path' => $path,
                    'exists' => $exists,
                    'writable' => $writable,
                    'file_count' => $files
                ]);

                // List files in directory if exists
                if ($exists && $files > 0) {
                    $fileList = array_slice(scandir($path), 2); // Skip . and ..
                    $fileList = array_slice($fileList, 0, 10); // Limit to first 10 files
                    \Log::info("Files in {$name}", [
                        'path' => $path,
                        'file_count' => $files,
                        'sample_files' => $fileList
                    ]);
                }
            }

            // Check specific problematic file
            $problemFile = 'FSYN6y5LcCbFxkN6Pa4vJFGVmACjgtVa2bwvxCJG.png';
            $problemPaths = [
                'storage_app_public_products' => storage_path('app/public/products/' . $problemFile),
                'public_storage_products' => public_path('storage/products/' . $problemFile),
                'storage_disk_exists' => Storage::disk('public')->exists('products/' . $problemFile),
                'file_exists_storage' => file_exists(storage_path('app/public/products/' . $problemFile)),
                'file_exists_public' => file_exists(public_path('storage/products/' . $problemFile))
            ];

            \Log::info('Problem file check', [
                'filename' => $problemFile,
                'paths' => $problemPaths
            ]);

            // Check all product images in database
            $products = Product::whereNotNull('image')->orWhereNotNull('images')->limit(10)->get();
            
            foreach ($products as $product) {
                \Log::info("Product {$product->id} image debug", [
                    'product_name' => $product->name,
                    'main_image' => $product->image,
                    'main_image_storage_exists' => $product->image ? Storage::disk('public')->exists($product->image) : false,
                    'main_image_public_exists' => $product->image ? file_exists(public_path('storage/' . $product->image)) : false,
                    'main_image_url' => $product->image ? asset('storage/' . $product->image) : null,
                    'main_image_storage_url' => $product->image ? Storage::disk('public')->url($product->image) : null,
                    'additional_images' => $product->images,
                    'additional_images_count' => is_array($product->images) ? count($product->images) : 0
                ]);

                if (is_array($product->images)) {
                    foreach ($product->images as $index => $image) {
                        \Log::info("Additional image {$index} debug", [
                            'product_id' => $product->id,
                            'image_path' => $image,
                            'storage_exists' => Storage::disk('public')->exists($image),
                            'public_exists' => file_exists(public_path('storage/' . $image)),
                            'asset_url' => asset('storage/' . $image),
                            'storage_url' => Storage::disk('public')->url($image)
                        ]);
                    }
                }
            }

            // Check symlink status
            $symlinkStatus = [
                'public_storage_exists' => file_exists(public_path('storage')),
                'public_storage_is_link' => is_link(public_path('storage')),
                'public_storage_target' => is_link(public_path('storage')) ? readlink(public_path('storage')) : 'Not a symlink',
                'storage_app_public_exists' => file_exists(storage_path('app/public')),
                'storage_app_public_is_dir' => is_dir(storage_path('app/public'))
            ];

            \Log::info('Symlink status check', $symlinkStatus);

            // Check .htaccess files
            $htaccessFiles = [
                'root_htaccess' => file_exists(base_path('.htaccess')),
                'public_htaccess' => file_exists(public_path('.htaccess')),
                'storage_htaccess' => file_exists(public_path('storage/.htaccess'))
            ];

            \Log::info('.htaccess files check', $htaccessFiles);

            \Log::info('=== STORAGE DEBUG COMPLETE ===');

            return response()->json([
                'success' => true,
                'message' => 'Storage debug completed',
                'config' => $storageConfig,
                'directories' => $storageDirs,
                'problem_file' => $problemPaths,
                'symlink_status' => $symlinkStatus,
                'htaccess_files' => $htaccessFiles,
                'products_checked' => $products->count()
            ]);

        } catch (\Exception $e) {
            \Log::error('Storage debug failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Storage debug failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function checkFile($filename)
    {
        \Log::info('=== FILE CHECK START ===', ['filename' => $filename]);

        try {
            // Check file in different locations
            $fileChecks = [
                'storage_disk_exists' => Storage::disk('public')->exists('products/' . $filename),
                'storage_disk_size' => Storage::disk('public')->exists('products/' . $filename) ? Storage::disk('public')->size('products/' . $filename) : 'N/A',
                'storage_disk_url' => Storage::disk('public')->url('products/' . $filename),
                
                'file_exists_storage' => file_exists(storage_path('app/public/products/' . $filename)),
                'file_exists_public' => file_exists(public_path('storage/products/' . $filename)),
                
                'storage_path' => storage_path('app/public/products/' . $filename),
                'public_path' => public_path('storage/products/' . $filename),
                
                'asset_url' => asset('storage/products/' . $filename),
                'storage_url' => Storage::disk('public')->url('products/' . $filename)
            ];

            // Check directory contents
            $storageDir = storage_path('app/public/products');
            $publicDir = public_path('storage/products');
            
            $directoryChecks = [
                'storage_dir_exists' => is_dir($storageDir),
                'storage_dir_writable' => is_writable($storageDir),
                'storage_dir_files' => is_dir($storageDir) ? count(scandir($storageDir)) - 2 : 0,
                
                'public_dir_exists' => is_dir($publicDir),
                'public_dir_writable' => is_writable($publicDir),
                'public_dir_files' => is_dir($publicDir) ? count(scandir($publicDir)) - 2 : 0
            ];

            // List some files in directories
            $storageFiles = [];
            $publicFiles = [];
            
            if (is_dir($storageDir)) {
                $files = array_slice(scandir($storageDir), 2);
                $storageFiles = array_slice($files, 0, 5);
            }
            
            if (is_dir($publicDir)) {
                $files = array_slice(scandir($publicDir), 2);
                $publicFiles = array_slice($files, 0, 5);
            }

            $result = [
                'filename' => $filename,
                'file_checks' => $fileChecks,
                'directory_checks' => $directoryChecks,
                'storage_files_sample' => $storageFiles,
                'public_files_sample' => $publicFiles
            ];

            \Log::info('File check result', $result);
            \Log::info('=== FILE CHECK COMPLETE ===');

            return response()->json([
                'success' => true,
                'message' => 'File check completed',
                'data' => $result
            ]);

        } catch (\Exception $e) {
            \Log::error('File check failed', [
                'filename' => $filename,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'File check failed: ' . $e->getMessage()
            ], 500);
        }
    }
} 