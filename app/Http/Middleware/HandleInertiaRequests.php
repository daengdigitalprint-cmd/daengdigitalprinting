<?php

namespace App\Http\Middleware;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Inertia\Middleware;
use Tighten\Ziggy\Ziggy;

class HandleInertiaRequests extends Middleware
{
    use \App\Http\Controllers\Concerns\FormatsOrderDetails;

    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        // Detect domain to set dynamic app name
        $host = $request->getHost();
        $appName = str_contains($host, 'manifesto.id') ? 'Manifesto' : (config('app.name') ?: 'Daeng Digital Printing');

        $shared = [
            ...parent::share($request),
            'name' => $appName,
            // Nomor WhatsApp toko untuk tombol chat (null bila belum diisi / nomor contoh)
            'storeWhatsapp' => $this->storeWhatsappNumber(),
            'auth' => [
                'user' => $request->user(),
                'cartCount' => $this->getCartCount($request),
            ],
            // Halaman publik hanya menerima rute publik (lihat config/ziggy.php grup
            // "public"); halaman admin menerima semua rute.
            'ziggy' => [
                ...(new Ziggy($request->is('admin', 'admin/*') ? null : 'public'))->toArray(),
                'location' => $request->url(),
            ],
            // Pesan sekali tampil dari redirect()->with('success'|'error', ...)
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
            // Gratis ongkir kurir toko, untuk label di kartu produk (null = tidak ada)
            'freeShipping' => fn () => rescue(fn () => \App\Models\StoreCourier::freeShippingOffer(), null, false),
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
        ];

        // Share order counts for admin sidebar badge
        if (str_starts_with($request->path(), 'admin') && $request->user()) {
            $shared['orderCounts'] = Cache::remember('admin_order_counts_v2', 60, function () {
                return [
                    'total' => \App\Models\Order::count(),
                    'pending' => \App\Models\Order::where('status', 'pending')->count(),
                    'processing' => \App\Models\Order::where('status', 'processing')->count(),
                    'shipped' => \App\Models\Order::where('status', 'shipped')->count(),
                    // Sudah dibayar dan belum dikirim (angka badge menu Pesanan)
                    'toProcess' => \App\Models\Order::paid()->whereIn('status', ['pending', 'processing'])->count(),
                ];
            });
        }

        return $shared;
    }

    private function getCartCount(Request $request): int
    {
        if (Auth::check()) {
            return (int) Cart::where('user_id', Auth::id())->has('product')->sum('quantity');
        }

        $sessionId = $request->cookie('guest_session_id');
        return $sessionId ? (int) Cart::forSession($sessionId)->has('product')->sum('quantity') : 0;
    }
}
