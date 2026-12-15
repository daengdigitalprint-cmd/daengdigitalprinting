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
    use \App\Http\Controllers\Concerns\FormatsOrderDetails;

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
                'description' => $product->excerpt(),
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
                'description' => $product->excerpt(157),
                'image' => $product->image ? asset('storage/' . $product->image) : asset('images/placeholder-product.svg'),
                'url' => route('digital-products.show', $product->slug),
                'type' => 'product',
                'price' => $product->price,
            ]
        ]);
    }

    /**
     * Unduh file produk digital. Boleh untuk pemilik akun pesanan atau tamu
     * yang sudah terverifikasi (Order::scopeAccessibleBy), hanya bila pesanan
     * sudah dibayar dan tidak dibatalkan.
     */
    public function download(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        abort_unless($product->is_digital, 404);

        $orderQuery = Order::accessibleBy($request)
            ->paid()
            ->whereHas('items', fn ($q) => $q->where('product_id', $product->id))
            ->latest('id');
        if ($request->filled('order')) {
            $orderQuery->whereKey((int) $request->query('order'));
        }
        $order = $orderQuery->first();

        if (!$order) {
            if (!Auth::check()) {
                return redirect()->guest(route('login'));
            }
            abort(403, 'Produk ini belum Anda beli atau pembayarannya belum diterima.');
        }

        $path = $product->digitalFileFullPath();
        abort_unless($path, 404, 'File produk belum tersedia. Silakan hubungi kami lewat WhatsApp.');

        // Satu catatan per pesanan & produk, agar batas unduh dihitung per pembelian
        $download = DigitalDownload::firstOrCreate(
            ['order_id' => $order->id, 'product_id' => $product->id],
            ['user_id' => $order->user_id]
        );
        $download->setRelation('product', $product);

        $reason = $download->invalidReason();
        if ($reason) {
            abort(403, match ($reason) {
                'limit' => 'Batas unduh untuk produk ini sudah habis. Silakan hubungi kami bila perlu mengunduh lagi.',
                'expired' => 'Masa unduh produk ini sudah berakhir. Silakan hubungi kami.',
                default => 'Produk ini tidak bisa diunduh.',
            });
        }

        $download->incrementDownload();

        return response()->download($path, $product->digital_file_name ?: basename($path));
    }

    /**
     * Produk Digital Saya: semua produk digital dari pesanan akun yang sudah
     * dibayar (termasuk yang belum pernah diunduh), dengan tombol unduh.
     */
    public function downloadHistory(): Response
    {
        $orders = Order::where('user_id', Auth::id())
            ->paid()
            ->whereHas('items.product', fn ($q) => $q->where('is_digital', true))
            ->with(['items.product'])
            ->latest('id')
            ->get();

        $records = DigitalDownload::whereIn('order_id', $orders->pluck('id'))
            ->get()
            ->keyBy(fn ($d) => $d->order_id . '-' . $d->product_id);

        $products = [];
        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                $product = $item->product;
                // Satu baris per produk, dari pesanan terbaru
                if (!$product || !$product->is_digital || isset($products[$product->id])) {
                    continue;
                }

                $download = $records->get($order->id . '-' . $product->id)
                    ?? new DigitalDownload(['download_count' => 0]);
                $download->setRelation('product', $product);

                $hasFile = $product->hasDigitalFile();
                $reason = $hasFile ? $download->invalidReason() : 'unavailable';

                $products[$product->id] = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'image' => $product->image ? asset('storage/' . $product->image) : null,
                    'file_name' => $product->digital_file_name,
                    'file_size' => $this->fileSizeLabel($product->digital_file_size),
                    'instructions' => $product->digital_instructions,
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                    'purchased_at_label' => $this->localDateLabel($order->paid_at ?? $order->created_at),
                    'download_count' => (int) $download->download_count,
                    'downloads_left' => $download->downloadsLeft(),
                    'last_downloaded_label' => $this->localDateLabel($download->last_downloaded_at),
                    'expires_at_label' => $this->localDateLabel($product->digital_expires_at),
                    'status' => $reason ?? 'ready',
                    'download_url' => $reason === null
                        ? route('digital.download', ['product' => $product->id, 'order' => $order->id])
                        : null,
                ];
            }
        }

        return Inertia::render('DigitalProducts/DownloadHistory', [
            'products' => array_values($products),
            'whatsappNumber' => $this->storeWhatsappNumber(),
        ])->withViewData([
            'meta' => [
                'title' => 'Produk Digital Saya - ' . config('app.name'),
                'description' => 'Unduh produk digital yang sudah Anda beli di ' . config('app.name') . '.',
                'url' => route('digital.download-history'),
                'robots' => 'noindex, nofollow',
            ],
        ]);
    }

    private function fileSizeLabel($size): ?string
    {
        if ($size === null || $size === '') {
            return null;
        }

        return is_numeric($size) ? \Illuminate\Support\Number::fileSize((int) $size, 1) : (string) $size;
    }
}
