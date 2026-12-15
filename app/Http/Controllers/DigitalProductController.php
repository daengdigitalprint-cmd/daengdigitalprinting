<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\DigitalDownload;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class DigitalProductController extends Controller
{
    /**
     * Tampilkan daftar produk digital
     */
    public function index(Request $request): Response
    {
        $query = Product::with('category')
            ->digital()
            ->active();

        // Search functionality
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Category filter
        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }

        $products = $query->paginate(12);

        // Transform products
        $products->getCollection()->transform(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'description' => $product->description,
                'price' => $product->price,
                'original_price' => $product->original_price,
                'image' => $product->image ? asset('storage/' . $product->image) : null,
                'digital_file_name' => $product->digital_file_name,
                'digital_file_size' => $product->digital_file_size,
                'digital_instructions' => $product->digital_instructions,
                'category' => [
                    'id' => $product->category->id,
                    'name' => $product->category->name,
                ],
            ];
        });

        return Inertia::render('DigitalProducts/Index', [
            'products' => $products,
            'filters' => $request->only(['search', 'category'])
        ]);
    }

    /**
     * Tampilkan detail produk digital
     */
    public function show(Product $product): Response
    {
        if (!$product->is_digital) {
            abort(404);
        }

        $product->load('category');

        $formattedProduct = [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'description' => $product->description,
            'price' => $product->price,
            'original_price' => $product->original_price,
            'discount' => $product->original_price && $product->price < $product->original_price 
                ? round((($product->original_price - $product->price) / $product->original_price) * 100)
                : 0,
            'image' => $product->image ? asset('storage/' . $product->image) : '/images/placeholder-product.svg',
            'images' => $product->images ? collect($product->images)->map(function ($image) {
                return asset('storage/' . $image);
            })->toArray() : [],
            'digital_file_name' => $product->digital_file_name,
            'digital_file_size' => $product->digital_file_size,
            'digital_instructions' => $product->digital_instructions,
            'digital_download_limit' => $product->digital_download_limit,
            'digital_expires_at' => $product->digital_expires_at,
            'category' => $product->category ? $product->category->name : 'Uncategorized',
            'productDetails' => $product->product_details ?? [],
            'specifications' => $product->specifications ?? [],
        ];

        return Inertia::render('DigitalProducts/Show', [
            'product' => $formattedProduct,
        ])->withViewData([
            'meta' => [
                'title' => $product->name,
                'description' => substr(strip_tags($product->description), 0, 160),
                'image' => $product->image ? asset('storage/' . $product->image) : asset('images/placeholder-product.svg'),
                'url' => route('digital-products.show', $product->slug),
                'type' => 'product',
                'price' => $product->price,
            ]
        ]);
    }

    /**
     * Download file digital
     */
    public function download(Request $request, Product $product)
    {
        // Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Cek apakah produk digital
        if (!$product->is_digital) {
            abort(404);
        }

        // Cek apakah file tersedia
        if (!$product->hasDigitalFile()) {
            abort(404, 'File tidak tersedia');
        }

        // Cek apakah user sudah membeli produk ini
        $order = Order::where('user_id', Auth::id())
            ->whereHas('items', function ($query) use ($product) {
                $query->where('product_id', $product->id);
            })
            // Sudah dibayar: diproses, dikirim, diterima, atau selesai
            ->whereIn('status', ['processing', 'shipped', 'delivered', 'completed'])
            ->first();

        if (!$order) {
            abort(403, 'Anda belum membeli produk ini');
        }

        // Cek atau buat record download
        $download = DigitalDownload::firstOrCreate([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'order_id' => $order->id,
        ]);

        // Cek apakah download masih valid
        if (!$download->isValid()) {
            abort(403, 'Download tidak valid atau sudah expired');
        }

        // Increment download count
        $download->incrementDownload();

        // Return file untuk download
        $filePath = storage_path('app/' . $product->digital_file_path);
        
        return response()->download($filePath, $product->digital_file_name);
    }

    /**
     * Tampilkan halaman download history
     */
    public function downloadHistory(): Response
    {
        $downloads = DigitalDownload::with(['product', 'order'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get()
            ->map(function ($download) {
                return [
                    'id' => $download->id,
                    'product' => [
                        'id' => $download->product->id,
                        'name' => $download->product->name,
                        'image' => $download->product->image ? asset('storage/' . $download->product->image) : null,
                    ],
                    'download_count' => $download->download_count,
                    'last_downloaded_at' => $download->last_downloaded_at,
                    'is_valid' => $download->isValid(),
                    'order_number' => $download->order->order_number ?? null,
                ];
            });

        return Inertia::render('DigitalProducts/DownloadHistory', [
            'downloads' => $downloads,
        ]);
    }
}
