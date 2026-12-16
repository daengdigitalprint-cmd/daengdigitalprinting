<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Order;
use App\Support\ShippingQuotes;
use App\Models\BankAccount;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Promo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    use \App\Http\Controllers\Concerns\FormatsOrderDetails;

    /** Berat default (gram) untuk produk tanpa berat; sama dengan checkout. */
    public const DEFAULT_WEIGHT_GRAMS = 500;

    /** Tab di halaman Pesanan Saya => status pesanan. */
    private const ORDER_TABS = [
        'semua' => null,
        'berlangsung' => ['pending', 'processing', 'shipped'],
        'selesai' => ['delivered', 'completed'],
        'dibatalkan' => ['cancelled'],
    ];

    public function index(Request $request)
    {
        $user = Auth::user();

        $tab = strtolower((string) $request->query('tab', 'semua'));
        // Tautan lama memakai ?status=pending dst.
        if ($status = $request->query('status')) {
            foreach (self::ORDER_TABS as $key => $statuses) {
                if ($statuses && in_array($status, $statuses, true)) {
                    $tab = $key;
                }
            }
        }
        if (!array_key_exists($tab, self::ORDER_TABS)) {
            $tab = 'semua';
        }

        $statusCounts = Order::where('user_id', $user->id)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $counts = [];
        foreach (self::ORDER_TABS as $key => $statuses) {
            $counts[$key] = $statuses
                ? (int) collect($statuses)->sum(fn ($status) => $statusCounts[$status] ?? 0)
                : (int) $statusCounts->sum();
        }

        $query = Order::with(['items.product'])
            ->where('user_id', $user->id)
            ->latest('created_at')
            ->latest('id');
        if (self::ORDER_TABS[$tab]) {
            $query->whereIn('status', self::ORDER_TABS[$tab]);
        }

        $orders = $query->paginate(10)->withQueryString()->through(function ($order) {
            $items = $order->items;
            $firstProduct = $items->first()?->product;
            $isPaid = (bool) $order->paid_at
                || in_array($order->status, ['processing', 'shipped', 'delivered', 'completed'], true);

            $midtransType = $order->midtrans_payment_type ?: data_get($order->midtrans_response, 'payment_type');
            if ($midtransType === 'bank_transfer' && data_get($order->midtrans_response, 'va_numbers.0.bank')) {
                $midtransType = data_get($order->midtrans_response, 'va_numbers.0.bank') . '_va';
            }

            return [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'status' => $order->status,
                'needs_payment' => $order->status === 'pending' && !$isPaid,
                'total' => (int) $order->total,
                'created_at_label' => $this->localDateLabel($order->created_at),
                'total_quantity' => (int) $items->sum('quantity'),
                'product_names' => $items->map(fn ($item) => $item->product->name ?? 'Produk tidak tersedia')->values(),
                'first_image' => $firstProduct?->image ? asset('storage/' . $firstProduct->image) : null,
                'payment_method' => $order->payment_method,
                'payment_name' => $this->getPaymentName($order),
                // Dipakai untuk memilih logo bank/e-wallet lokal
                'payment_logo_key' => $order->payment_method === 'bank_transfer'
                    ? data_get($order->bank_account, 'bank_name')
                    : $midtransType,
            ];
        });

        return Inertia::render('Orders/Index', [
            'orders' => $orders,
            'tab' => $tab,
            'counts' => $counts,
            'whatsappNumber' => $this->storeWhatsappNumber(),
        ])->withViewData([
            'meta' => [
                'title' => 'Pesanan Saya - ' . config('app.name'),
                'description' => 'Daftar pesanan Anda di ' . config('app.name') . '.',
                'url' => route('orders.index'),
                'robots' => 'noindex, nofollow',
            ],
        ]);
    }

    public function checkout(Request $request)
    {
        // Beli langsung (produk digital) dari halaman produk
        $products = $request->input('products', []);
        if (is_array($products) && !empty($products)) {
            $requested = collect($products)
                ->filter(fn ($p) => is_array($p) && isset($p['id']))
                ->map(fn ($p) => ['id' => 'direct_' . (int) $p['id'], 'product_id' => (int) $p['id'], 'quantity' => (int) ($p['quantity'] ?? 1)])
                ->values()->all();
            ['items' => $checkoutItems, 'notices' => $notices] = $this->resolveCheckoutItems($request, $requested);

            if (!empty($checkoutItems)) {
                return $this->renderCheckout('Checkout/Index', [
                    'checkoutItems' => $checkoutItems,
                    'itemNotices' => $notices,
                    ...$this->getCheckoutSharedData(),
                ]);
            }

            return redirect()->back()->with('error', $notices[0] ?? 'Produk tidak tersedia');
        }

        $selectedItemIds = (array) ($request->isMethod('post') ? $request->input('items', []) : $request->query('items', []));

        // Tanpa ID (mis. kembali dari halaman voucher): halaman memuat pilihan
        // dari browser lalu meminta data terbaru lewat checkout.items
        if (empty($selectedItemIds)) {
            if ($request->isMethod('post')) {
                return redirect()->route('cart.index')->with('error', 'Pilih item untuk checkout');
            }

            return $this->renderCheckout('Checkout/Index', [
                'checkoutItems' => [],
                ...$this->getCheckoutSharedData(),
            ]);
        }

        // Selalu dari database (harga, stok, berat terbaru). Data keranjang
        // kiriman browser tidak lagi dipakai.
        $requested = collect($selectedItemIds)->map(fn ($id) => ['id' => $id])->all();
        ['items' => $checkoutItems, 'notices' => $notices] = $this->resolveCheckoutItems($request, $requested);

        if (empty($checkoutItems)) {
            return redirect()->route('cart.index')->with('error', $notices[0] ?? 'Tidak ada item valid untuk checkout');
        }

        return $this->renderCheckout('Checkout/Index', [
            'checkoutItems' => $checkoutItems,
            'itemNotices' => $notices,
            ...$this->getCheckoutSharedData(),
        ]);
    }

    /**
     * Data terbaru untuk item yang dipilih pembeli (JSON). Halaman checkout
     * memanggil ini saat item berasal dari penyimpanan browser, supaya harga,
     * stok, dan berat yang tampil sama dengan yang dihitung saat pesanan dibuat.
     */
    public function checkoutItems(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1|max:100',
            'items.*.id' => 'required',
            'items.*.product_id' => 'nullable|integer',
            'items.*.quantity' => 'nullable|integer|min:1|max:10000',
        ]);

        return response()->json($this->resolveCheckoutItems($request, $request->input('items')));
    }

    /**
     * Ubah pilihan pembeli menjadi item checkout dari database.
     * - ID angka: baris keranjang milik pembeli ini (akun atau sesi tamu).
     * - "direct_{id}": beli langsung, jumlah dari permintaan.
     * Produk nonaktif / stok habis dikeluarkan; jumlah di atas stok disesuaikan.
     *
     * @return array{items: array<int, array>, notices: array<int, string>}
     */
    private function resolveCheckoutItems(Request $request, array $requested): array
    {
        $cartIds = [];
        $direct = [];
        foreach ($requested as $entry) {
            $id = is_array($entry) ? ($entry['id'] ?? null) : $entry;
            if (is_numeric($id)) {
                $cartIds[] = (int) $id;
            } elseif (is_string($id) && preg_match('/^direct_(\d+)$/', $id, $m)) {
                $direct[(int) $m[1]] = max(1, min(10000, (int) ($entry['quantity'] ?? 1)));
            }
        }

        $rows = [];
        if ($cartIds) {
            $query = Cart::with('product')->whereIn('id', $cartIds);
            if (Auth::check()) {
                $query->where('user_id', Auth::id());
            } else {
                $sessionId = $request->header('X-Session-Id') ?: $request->cookie('guest_session_id');
                $sessionId ? $query->forSession($sessionId) : $query->whereRaw('1 = 0');
            }
            foreach ($query->get() as $cart) {
                $rows[] = ['id' => $cart->id, 'product' => $cart->product, 'quantity' => (int) $cart->quantity];
            }
        }
        if ($direct) {
            $products = Product::whereIn('id', array_keys($direct))->get()->keyBy('id');
            foreach ($direct as $productId => $quantity) {
                $rows[] = ['id' => 'direct_' . $productId, 'product' => $products->get($productId), 'quantity' => $quantity];
            }
        }

        $items = [];
        $notices = [];
        foreach ($rows as $row) {
            $product = $row['product'];
            if (!$product) {
                continue;
            }
            if (!$product->is_active) {
                $notices[] = "{$product->name} sedang tidak tersedia dan dikeluarkan dari pesanan.";
                continue;
            }
            $quantity = $row['quantity'];
            if (!$product->is_digital) {
                $stock = $product->availableStock();
                if ($stock < 1) {
                    $notices[] = "Stok {$product->name} habis dan dikeluarkan dari pesanan.";
                    continue;
                }
                if ($quantity > $stock) {
                    $notices[] = "Jumlah {$product->name} disesuaikan dengan stok tersedia ({$stock}).";
                    $quantity = $stock;
                }
            } elseif ($quantity > 1) {
                // Produk digital cukup dibeli sekali
                $quantity = 1;
            }

            $items[] = [
                'id' => $row['id'],
                'quantity' => $quantity,
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'price' => $product->sellingPrice(),
                    'original_price' => $product->strikePrice(),
                    'image' => $product->image_url,
                    'image_url' => $product->image_url,
                    'stock' => $product->availableStock(),
                    'weight' => $product->weight,
                    'is_digital' => (bool) $product->is_digital,
                    'digital_file_name' => $product->digital_file_name,
                    'digital_file_size' => $product->digital_file_size,
                ],
            ];
        }

        // Tidak ada satu pun yang cocok (mis. sudah dipesan di tab lain)
        if (empty($items) && empty($notices) && !empty($requested)) {
            $notices[] = 'Produk yang dipilih sudah tidak ada di keranjang.';
        }

        return ['items' => $items, 'notices' => $notices];
    }

    /**
     * Halaman voucher lama: voucher sekarang dipilih di jendela "Pilih
     * Voucher" pada halaman checkout.
     */
    public function vouchers(Request $request)
    {
        return redirect()->route('checkout.index');
    }

    /**
     * Render halaman checkout dengan meta sisi server: judul sendiri dan
     * noindex (sebelumnya memakai judul beranda dan bisa diindeks).
     */
    private function renderCheckout(string $component, array $props)
    {
        return Inertia::render($component, $props)->withViewData([
            'meta' => [
                'title' => 'Checkout - ' . config('app.name'),
                'description' => 'Selesaikan pesanan Anda di ' . config('app.name') . '.',
                'url' => route('checkout.index'),
                'robots' => 'noindex, nofollow',
            ],
        ]);
    }

    private function getCheckoutSharedData(): array
    {
        $activeVouchers = \App\Models\Promo::active()
            ->whereColumn('used_count', '<', 'usage_limit')
            ->orderBy('min_purchase')
            ->get()
            ->map(function ($voucher) {
            return [
                'id' => $voucher->id,
                'code' => $voucher->code,
                'name' => $voucher->name,
                'description' => $voucher->description,
                'type' => $voucher->type,
                'value' => $voucher->value,
                'min_purchase' => $voucher->min_purchase,
                'max_discount' => $voucher->max_discount,
                'usage_limit' => $voucher->usage_limit,
                'used_count' => $voucher->used_count,
                'status' => $voucher->status,
                'start_date' => $voucher->start_date->format('Y-m-d'),
                'end_date' => $voucher->end_date->format('Y-m-d'),
            ];
        });

        $addresses = Auth::check()
            ? Auth::user()->addresses()->orderBy('is_primary', 'desc')->orderBy('created_at', 'desc')->get()
            : [];

        $bankAccounts = BankAccount::active()->real()->ordered()->get();

        return [
            // Disertakan di semua render Checkout/Index (termasuk GET tanpa item),
            // agar frontend selalu tahu harus mengirim data tamu.
            'isGuest' => !Auth::check(),
            'activeVouchers' => $activeVouchers,
            'addresses' => $addresses,
            'bankAccounts' => $bankAccounts,
            'originCityId' => config('shipping.default_origin_city_id', 151),
            // Kunci sandbox tidak ditawarkan di situs live (kode bayar palsu)
            'midtransAvailable' => \App\Support\Payments::midtransAvailable(),
            'midtransChannels' => \App\Support\Payments::enabledChannels(),
            'paymentTestMode' => \App\Support\Payments::testMode(),
            'midtransClientKey' => \App\Support\Payments::midtransAvailable() ? config('midtrans.client_key') : '',
            'midtransSnapUrl' => config('midtrans.snap_url'),
        ];
    }

    public function store(Request $request)
    {
        // Log the incoming request to help debug
        \Log::info('Order store request received', [
            'payment_method' => $request->payment_method,
            'has_shipping_method' => $request->has('shipping_method'),
            'shipping_method_data' => $request->input('shipping_method'),
        ]);

        // Validate request
        $isGuest = !Auth::check();
        $validatorRules = [
            'checkoutItems' => 'required|array|min:1',
            'checkoutItems.*.product.id' => 'required|integer|exists:products,id',
            'checkoutItems.*.quantity' => 'required|integer|min:1|max:10000',
            // Hanya kolom alamat yang dikenal; panjang dibatasi
            'shipping_address' => 'required|array',
            'shipping_address.name' => 'required|string|max:100',
            'shipping_address.phone' => ['required', 'string', 'regex:/^\+?[0-9][0-9 \-]{7,18}$/'],
            'shipping_address.email' => 'nullable|email|max:255',
            'shipping_address.address' => 'required|string|max:500',
            'shipping_address.province' => 'nullable|string|max:100',
            'shipping_address.city' => 'nullable|string|max:100',
            'shipping_address.district' => 'nullable|string|max:100',
            'shipping_address.subdistrict' => 'nullable|string|max:100',
            'shipping_address.postal_code' => 'nullable|string|max:10',
            'shipping_address.notes' => 'nullable|string|max:500',
            'payment_method' => 'required|string|in:bank_transfer,midtrans',
            'midtrans_payment_type' => ['nullable', 'string', \Illuminate\Validation\Rule::in(\App\Support\Payments::enabledChannels())],
            // Total dari klien hanya dipakai untuk logging; total final dihitung server.
            'total' => 'nullable|numeric',
            'shipping_method' => 'nullable|array',
            'shipping_method.id' => 'required_with:shipping_method|string',
            'shipping_method.name' => 'nullable|string|max:255',
            'shipping_method.price' => 'nullable|numeric|min:0|max:100000000',
            'shipping_method.quote_id' => 'nullable|string|max:64',
        ];

        if ($isGuest) {
            $validatorRules['guest_name'] = 'required|string|max:255';
            // Email opsional: pesanan tamu bisa dilacak dengan nomor HP
            $validatorRules['guest_email'] = 'nullable|email|max:255';
            $validatorRules['guest_phone'] = ['required', 'string', 'regex:/^\+?[0-9][0-9 \-]{7,18}$/'];
        }

        $validator = \Validator::make($request->all(), $validatorRules, [
            'shipping_address.phone.regex' => 'Nomor telepon tidak valid.',
            'guest_phone.regex' => 'Nomor telepon tidak valid.',
            'payment_method.in' => 'Metode pembayaran tidak dikenal.',
            // Pesan umum dalam bahasa Indonesia (bahasa aplikasi masih 'en')
            'required' => ':Attribute wajib diisi.',
            'required_with' => ':Attribute wajib diisi.',
            'email' => 'Format :attribute tidak valid.',
            'string' => ':Attribute tidak valid.',
            'array' => ':Attribute tidak valid.',
            'integer' => ':Attribute harus berupa angka bulat.',
            'numeric' => ':Attribute harus berupa angka.',
            'exists' => ':Attribute tidak ditemukan.',
            'in' => ':Attribute tidak dikenal.',
            'min' => ':Attribute minimal :min.',
            'max' => ':Attribute maksimal :max karakter.',
            'checkoutItems.*.quantity.max' => 'Jumlah produk maksimal :max.',
            'checkoutItems.required' => 'Belum ada produk yang dipesan.',
            'checkoutItems.min' => 'Belum ada produk yang dipesan.',
        ], [
            'shipping_address.name' => 'nama penerima',
            'shipping_address.phone' => 'nomor telepon',
            'shipping_address.email' => 'email',
            'shipping_address.address' => 'alamat',
            'guest_name' => 'nama',
            'guest_email' => 'email',
            'guest_phone' => 'nomor telepon',
            'shipping_address.postal_code' => 'kode pos',
            'shipping_address.notes' => 'catatan',
            'shipping_address.province' => 'provinsi',
            'shipping_address.city' => 'kota/kabupaten',
            'shipping_address.district' => 'kecamatan',
            'shipping_address.subdistrict' => 'kelurahan',
            'payment_method' => 'metode pembayaran',
            'midtrans_payment_type' => 'jenis pembayaran',
            'shipping_method.id' => 'metode pengiriman',
            'checkoutItems.*.product.id' => 'produk',
            'checkoutItems.*.quantity' => 'jumlah produk',
        ]);

        if ($validator->fails()) {
            \Log::warning('Order validation failed', ['errors' => $validator->errors()->toArray()]);
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data pesanan tidak valid: ' . implode(', ', $validator->errors()->all()),
                    'errors' => $validator->errors()
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();

        try {
            // === Hitung ulang semua harga di server (jangan percaya harga dari klien) ===
            $requestedItems = collect($validated['checkoutItems'])
                ->groupBy(fn ($item) => (int) $item['product']['id'])
                ->map(fn ($items) => $items->sum(fn ($item) => (int) $item['quantity']));

            $products = Product::whereIn('id', $requestedItems->keys())->get()->keyBy('id');

            $orderItems = [];
            $subtotal = 0;
            $allDigital = true;
            foreach ($requestedItems as $productId => $quantity) {
                $product = $products->get($productId);
                if (!$product || !$product->is_active) {
                    return $this->orderError($request, 'Produk tidak tersedia: ' . ($product->name ?? "#{$productId}"), 422);
                }
                if ($product->is_digital) {
                    $quantity = 1; // file yang sama cukup dibeli sekali
                }
                // Harga dari server, termasuk flash sale yang sedang berjalan
                $price = $product->sellingPrice();
                $subtotal += $price * $quantity;
                $allDigital = $allDigital && (bool) $product->is_digital;
                $orderItems[] = ['product_id' => $productId, 'quantity' => $quantity, 'price' => $price];
            }

            // Ongkir: produk digital selalu 0. Untuk produk fisik, ongkir HARUS
            // berasal dari penawaran yang dihitung server (quote_id di sesi);
            // harga ongkir yang dikirim browser diabaikan.
            if ($allDigital) {
                $shippingMethod = ['id' => 'digital_delivery', 'name' => 'Pengiriman Digital', 'price' => 0];
                $shippingCost = 0;
            } else {
                $quote = ShippingQuotes::find($validated['shipping_method']['quote_id'] ?? null);
                if (!$quote) {
                    return $this->orderError($request, 'Ongkos kirim sudah kedaluwarsa. Silakan pilih ulang metode pengiriman.', 422);
                }

                // Tarif dihitung untuk berat tertentu; pesanan tidak boleh lebih berat.
                $orderWeight = 0;
                foreach ($requestedItems as $productId => $quantity) {
                    $product = $products->get($productId);
                    if (!$product->is_digital) {
                        $orderWeight += ((float) ($product->weight ?: self::DEFAULT_WEIGHT_GRAMS)) * $quantity;
                    }
                }
                if ($orderWeight > $quote['weight'] + 1) {
                    return $this->orderError($request, 'Isi pesanan berubah. Silakan pilih ulang metode pengiriman.', 422);
                }

                // Gratis ongkir: syaratnya dicek ulang dengan subtotal dan kota pesanan ini
                if (($quote['min_subtotal'] ?? 0) > $subtotal) {
                    return $this->orderError($request, 'Belanja belum mencapai minimal gratis ongkir (Rp ' . number_format($quote['min_subtotal'], 0, ',', '.') . '). Silakan pilih ulang metode pengiriman.', 422);
                }
                if (!empty($quote['service_area']) && stripos((string) data_get($validated, 'shipping_address.city', ''), $quote['service_area']) === false) {
                    return $this->orderError($request, 'Kurir ini hanya mengantar ke ' . $quote['service_area'] . '. Silakan pilih kurir lain.', 422);
                }
                if (!empty($quote['city']) && stripos((string) data_get($validated, 'shipping_address.city', ''), $quote['city']) === false) {
                    return $this->orderError($request, 'Gratis ongkir hanya untuk alamat di ' . $quote['city'] . '. Silakan pilih ulang metode pengiriman.', 422);
                }

                $shippingCost = (int) $quote['price'];
                $shippingMethod = [
                    'id' => (string) ($validated['shipping_method']['id'] ?? 'shipping'),
                    'name' => $quote['name'],
                    'price' => $shippingCost,
                    'destination_code' => $quote['destination'],
                ];
            }

            // Voucher: validasi ulang dari kode, hitung diskon di server
            $voucherData = null;
            $discount = 0;
            $voucherInput = $request->input('voucher') ?? $request->input('voucher_data');
            $promo = null;
            if (is_array($voucherInput) && !empty($voucherInput['code'])) {
                $promo = Promo::active()->where('code', strtoupper($voucherInput['code']))->first();
                if (!$promo || $promo->used_count >= $promo->usage_limit || $subtotal < $promo->min_purchase) {
                    return $this->orderError($request, 'Voucher tidak valid atau sudah tidak berlaku.', 422);
                }
                $discount = $this->calculateVoucherDiscount($promo, $subtotal, $shippingCost);
                $voucherData = [
                    'id' => $promo->id,
                    'code' => $promo->code,
                    'name' => $promo->name,
                    'type' => $promo->type,
                    'value' => $promo->value,
                    'discount' => $discount,
                    'isApplied' => true,
                ];
            }

            $total = max(0, $subtotal + $shippingCost - $discount);

            if (isset($validated['total']) && (int) round($validated['total']) !== $total) {
                Log::warning('Order total from client differs from server calculation', [
                    'client_total' => $validated['total'],
                    'server_total' => $total,
                ]);
            }

            // Generate order number (acak, sulit ditebak, praktis tidak bentrok)
            do {
                $orderNumber = 'TKK-' . date('Y') . '-' . strtoupper(Str::random(8));
            } while (Order::where('order_number', $orderNumber)->exists());

            // Rekening tujuan transfer: hanya rekening toko yang aktif, dicari
            // berdasarkan ID. Data rekening dari browser tidak dipercaya
            // (sebelumnya bisa diisi rekening palsu dan tampil ke pembeli/admin).
            $bankAccount = null;
            if ($validated['payment_method'] === 'bank_transfer') {
                $bankAccountId = data_get($request->input('bankAccount'), 'id') ?? data_get($request->input('bank_account'), 'id');
                $account = $bankAccountId ? BankAccount::active()->real()->find($bankAccountId) : null;
                if (!$account) {
                    return $this->orderError($request, 'Pilih rekening tujuan transfer.', 422);
                }
                $bankAccount = [
                    'id' => $account->id,
                    'bank_name' => $account->bank_name,
                    'account_number' => $account->account_number,
                    'account_name' => $account->account_name,
                ];
            }

            if ($validated['payment_method'] === 'midtrans' && !\App\Support\Payments::midtransAvailable()) {
                return $this->orderError($request, 'Pembayaran otomatis belum tersedia. Silakan pilih transfer bank.', 422);
            }

            // Prepare order data with defaults
            $midtransPaymentType = $validated['payment_method'] === 'midtrans' ? ($validated['midtrans_payment_type'] ?? null) : null;

            $orderData = [
                'user_id' => Auth::check() ? Auth::id() : null,
                'guest_name' => $isGuest ? $request->guest_name : null,
                'guest_email' => $isGuest ? $request->guest_email : null,
                'guest_phone' => $isGuest ? $request->guest_phone : null,
                'session_id' => $isGuest ? ($request->header('X-Session-Id') ?: $request->cookie('guest_session_id')) : null,
                'order_number' => $orderNumber,
                'status' => 'pending',
                'total' => $total,
                // Hanya kolom yang divalidasi (kolom tambahan dari browser dibuang)
                'shipping_address' => collect($validated['shipping_address'])
                    ->only(['name', 'phone', 'email', 'address', 'province', 'city', 'district', 'subdistrict', 'postal_code', 'notes'])
                    ->filter(fn ($v) => $v !== null && $v !== '')
                    ->all(),
                'payment_method' => $validated['payment_method'],
                'bank_account' => $bankAccount,
                'voucher_data' => $voucherData,
                'shipping_method' => $shippingMethod,
                'midtrans_payment_type' => $midtransPaymentType,
                'notes' => ($validated['shipping_address']['notes'] ?? null) ?: null,
            ];

            $order = DB::transaction(function () use ($orderData, $orderItems, $promo) {
                if ($promo) {
                    // Naikkan pemakaian voucher secara atomik; gagal jika kuota habis
                    $updated = Promo::where('id', $promo->id)
                        ->whereColumn('used_count', '<', 'usage_limit')
                        ->increment('used_count');
                    if (!$updated) {
                        throw new \RuntimeException('VOUCHER_EXHAUSTED');
                    }
                }

                // Kunci baris produk fisik, cek stok, lalu kurangi stok secara atomik.
                // (Stok dikembalikan otomatis bila order dibatalkan, lihat Order::booted.)
                $physicalIds = collect($orderItems)->pluck('product_id');
                // Produk cetak sesuai pesanan tidak dibatasi & tidak dikurangi stoknya
                $locked = Product::whereIn('id', $physicalIds)
                    ->where('is_digital', false)
                    ->where('made_to_order', false)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');
                foreach ($orderItems as $item) {
                    $product = $locked->get($item['product_id']);
                    if ($product && $product->stock < $item['quantity']) {
                        throw new \RuntimeException('OUT_OF_STOCK:' . $product->name);
                    }
                }
                foreach ($orderItems as $item) {
                    if ($locked->has($item['product_id'])) {
                        Product::whereKey($item['product_id'])->decrement('stock', $item['quantity']);
                    }
                }

                $order = Order::create($orderData);
                foreach ($orderItems as $item) {
                    $order->items()->create($item);
                }

                return $order;
            });

            // Hapus dari keranjang HANYA produk yang di-checkout
            $orderedProductIds = collect($orderItems)->pluck('product_id');
            if (Auth::check()) {
                Cart::where('user_id', Auth::id())->whereIn('product_id', $orderedProductIds)->delete();
            } else {
                $sessionId = $request->header('X-Session-Id') ?: $request->cookie('guest_session_id');
                if ($sessionId) {
                    Cart::forSession($sessionId)->whereIn('product_id', $orderedProductIds)->delete();
                }
            }

            // If payment method is Midtrans, return JSON with order ID
            // so frontend can request Snap token
            if ($request->payment_method === 'midtrans') {
                return response()->json([
                    'success' => true,
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                    'message' => 'Order created, proceeding to payment.',
                ]);
            }

            return redirect()->route('orders.confirmation', ['order' => $order->id])
                ->with('success', 'Pesanan berhasil dibuat!');

        } catch (\Exception $e) {
            if ($e->getMessage() === 'VOUCHER_EXHAUSTED') {
                return $this->orderError($request, 'Voucher sudah habis digunakan.', 422);
            }
            if (str_starts_with($e->getMessage(), 'OUT_OF_STOCK:')) {
                return $this->orderError($request, 'Stok tidak mencukupi untuk: ' . substr($e->getMessage(), 13), 422);
            }

            \Log::error('Error creating order: ' . $e->getMessage());

            if ($request->payment_method === 'midtrans') {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat membuat pesanan.',
                ], 500);
            }
            
            return $this->orderError($request, 'Terjadi kesalahan saat membuat pesanan. Silakan coba lagi.', 500);
        }
    }

    public function confirmation($order)
    {
        // Pemilik (login) atau tamu yang berhak, lihat Order::scopeAccessibleBy
        $orderModel = Order::with(['items.product'])->where('id', $order)->accessibleBy(request())->first();

        if (!$orderModel) {
            abort(404, 'Pesanan tidak ditemukan');
        }

        // Sudah dibayar: dibayar via Midtrans (paid_at) atau sudah diproses admin
        $isPaid = (bool) $orderModel->paid_at
            || in_array($orderModel->status, ['processing', 'shipped', 'delivered', 'completed'], true);
        $canDownload = $isPaid && $orderModel->status !== 'cancelled';

        $items = $orderModel->items->map(function ($item) use ($canDownload, $orderModel) {
            $product = $item->product;
            $isDigital = (bool) ($product?->is_digital);
            return [
                'id' => $item->id,
                'product' => [
                    'name' => $product->name ?? 'Produk tidak tersedia',
                    'slug' => $product->slug ?? null,
                    'price' => (int) $item->price,
                    'image' => $product?->image ? asset('storage/' . $product->image) : '/images/placeholder-product.svg',
                ],
                'quantity' => (int) $item->quantity,
                'is_digital' => $isDigital,
                // Tombol unduh untuk produk digital yang sudah dibayar
                'download_url' => $isDigital && $canDownload && $product->hasDigitalFile()
                    ? route('digital.download', ['product' => $product->id, 'order' => $orderModel->id])
                    : null,
            ];
        })->values();

        $subtotal = $items->sum(fn ($item) => $item['product']['price'] * $item['quantity']);
        $shippingCost = (int) data_get($orderModel->shipping_method, 'price', 0);
        $discount = (int) data_get($orderModel->voucher_data, 'discount', 0);

        // Batas bayar = saat pesanan dibatalkan otomatis (orders:expire-unpaid)
        $deadline = $orderModel->paymentDeadline();
        $isExpired = (bool) $deadline?->isPast();

        // Nomor pembayaran Midtrans (Virtual Account / Mandiri Bill), bila sudah ada
        $paymentCode = $orderModel->payment_method === 'midtrans' && !$isPaid
            ? $this->midtransPaymentCode($orderModel)
            : null;
        $midtransType = $this->midtransDisplayType($orderModel);

        $whatsappNumber = $this->storeWhatsappNumber();

        $orderDetails = [
            'id' => $orderModel->id,
            'order_number' => $orderModel->order_number,
            'status' => $orderModel->status,
            'is_paid' => $isPaid,
            'subtotal' => $subtotal,
            'shipping_cost' => $shippingCost,
            'discount' => $discount,
            'total' => (int) $orderModel->total,
            'created_at' => $orderModel->created_at->toIso8601String(),
            'created_at_label' => $this->localDateLabel($orderModel->created_at),
            'items' => $items,
            'shipping_address' => $orderModel->shipping_address ?? [],
            'payment_method' => $orderModel->payment_method,
            'midtrans_payment_type' => $midtransType,
            'payment_name' => $this->getPaymentName($orderModel),
            'payment_code' => $paymentCode,
            'payment_deadline' => $deadline?->toIso8601String(),
            'payment_deadline_label' => $deadline ? $this->localDateLabel($deadline) : null,
            'is_expired' => $isExpired,
            'bank_account' => $orderModel->payment_method === 'bank_transfer' ? $orderModel->bank_account : null,
            'shipping_method' => $orderModel->shipping_method,
            'voucher_data' => $orderModel->voucher_data,
        ];

        return Inertia::render('Orders/Confirmation', [
            'order' => $orderDetails,
            'isGuest' => !Auth::check(),
            'whatsappNumber' => $whatsappNumber ?: null,
            // Cadangan bila WhatsApp belum diisi
            'storeEmail' => config('store.contact.email') ?: null,
        ])->withViewData([
            'meta' => [
                'title' => 'Konfirmasi Pesanan - ' . config('app.name'),
                'description' => 'Konfirmasi pesanan Anda di ' . config('app.name') . '.',
                'url' => route('orders.confirmation', ['order' => $orderModel->id]),
                'robots' => 'noindex, nofollow',
            ],
        ]);
    }


    public function show($order)
    {
        // Pemilik (login) atau tamu yang berhak, lihat Order::scopeAccessibleBy
        $orderModel = Order::with(['items.product', 'rating'])->where('id', $order)->accessibleBy(request())->first();

        if (!$orderModel) {
            abort(404, 'Pesanan tidak ditemukan');
        }

        $midtransPaymentType = $this->midtransDisplayType($orderModel);
        $deadline = $orderModel->paymentDeadline();

        $isPaid = (bool) $orderModel->paid_at
            || in_array($orderModel->status, ['processing', 'shipped', 'delivered', 'completed'], true);
        $canDownload = $isPaid && $orderModel->status !== 'cancelled';

        $items = $orderModel->items->map(function ($item) use ($canDownload, $orderModel) {
            $product = $item->product;
            $isDigital = (bool) ($product?->is_digital);
            return [
                'id' => $item->id,
                'product_name' => $product->name ?? 'Produk tidak tersedia',
                'product_slug' => $product->slug ?? null,
                'product_image' => $product?->image ? asset('storage/' . $product->image) : '/images/placeholder-product.svg',
                'quantity' => (int) $item->quantity,
                'price' => (int) $item->price,
                'subtotal' => (int) $item->quantity * (int) $item->price,
                'is_digital' => $isDigital,
                // Tombol unduh hanya untuk produk digital yang sudah dibayar
                'download_url' => $isDigital && $canDownload && $product->hasDigitalFile()
                    ? route('digital.download', ['product' => $product->id, 'order' => $orderModel->id])
                    : null,
            ];
        })->values();

        $orderDetails = [
            'id' => $orderModel->id,
            'order_number' => $orderModel->order_number,
            'status' => $orderModel->status,
            'is_paid' => $isPaid,
            'subtotal' => $items->sum('subtotal'),
            'shipping_cost' => (int) data_get($orderModel->shipping_method, 'price', 0),
            'shipping_method_name' => data_get($orderModel->shipping_method, 'name'),
            'discount' => (int) data_get($orderModel->voucher_data, 'discount', 0),
            'voucher_code' => data_get($orderModel->voucher_data, 'code'),
            'total' => (int) $orderModel->total,
            'created_at_label' => $this->localDateLabel($orderModel->created_at),
            'paid_at_label' => $this->localDateLabel($orderModel->paid_at),
            'delivered_at_label' => $this->localDateLabel($orderModel->delivered_at),
            'payment_method' => $orderModel->payment_method,
            'shipping_address' => $orderModel->shipping_address ?? [],
            'items' => $items,
            'bank_account' => $orderModel->payment_method === 'bank_transfer' ? $orderModel->bank_account : null,
            // snap_token tidak dikirim: tombol bayar selalu meminta token baru
            'midtrans_payment_type' => $midtransPaymentType,
            'tracking_number' => $orderModel->tracking_number,
            'is_digital_only' => $items->isNotEmpty() && $items->every(fn ($item) => $item['is_digital']),
            'payment_name' => $this->getPaymentName($orderModel),
            'payment_code' => $orderModel->payment_method === 'midtrans' && !$isPaid ? $this->midtransPaymentCode($orderModel) : null,
            'payment_deadline_label' => $this->localDateLabel($deadline),
            'is_expired' => (bool) $deadline?->isPast(),
            'notes' => $orderModel->notes,
            'rating' => $orderModel->rating ? [
                'rating' => $orderModel->rating->rating,
                'comment' => $orderModel->rating->comment,
                'created_at_label' => $this->localDateLabel($orderModel->rating->created_at),
            ] : null,
        ];

        return Inertia::render('Orders/Show', [
            'order' => $orderDetails,
            'isGuest' => !Auth::check(),
            'whatsappNumber' => $this->storeWhatsappNumber(),
            'storeEmail' => config('store.contact.email') ?: null,
            'midtransClientKey' => config('midtrans.client_key'),
            'paymentTestMode' => \App\Support\Payments::testMode(),
            'midtransSnapUrl' => config('midtrans.snap_url'),
        ])->withViewData([
            'meta' => [
                'title' => 'Detail Pesanan ' . $orderModel->order_number . ' - ' . config('app.name'),
                'description' => 'Detail pesanan Anda di ' . config('app.name') . '.',
                'url' => route('orders.show', ['order' => $orderModel->id]),
                'robots' => 'noindex, nofollow',
            ],
        ]);
    }


    public function tracking(Request $request)
    {
        // Tamu: pesanan yang dibuat/diverifikasi di perangkat ini (cookie tamu
        // + session), supaya tidak perlu mengetik nomor pesanan lagi.
        $recentOrders = [];
        if (!Auth::check()) {
            $recentOrders = Order::withCount('items')
                ->accessibleBy($request)
                ->latest('id')
                ->limit(5)
                ->get()
                ->map(fn (Order $order) => [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'status' => $order->status,
                    'is_paid' => (bool) $order->paid_at
                        || in_array($order->status, ['processing', 'shipped', 'delivered', 'completed'], true),
                    'total' => (int) $order->total,
                    'items_count' => (int) $order->items_count,
                    'created_at_label' => $this->localDateLabel($order->created_at),
                ])
                ->values()
                ->all();
        }

        // Tautan /orders/tracking?order=TKK-... mengisi nomor pesanan otomatis
        $prefill = $this->normalizeOrderNumber($request->query('order'));

        return Inertia::render('Orders/Tracking', [
            'isGuest' => !Auth::check(),
            'recentOrders' => $recentOrders,
            'prefillOrderNumber' => strlen($prefill) <= 40 ? $prefill : '',
        ])->withViewData([
            'meta' => [
                'title' => 'Lacak Pesanan - ' . config('app.name'),
                'description' => 'Lacak status pesanan Anda di ' . config('app.name') . ' dengan nomor pesanan.',
                'url' => route('orders.tracking'),
                'robots' => 'noindex, follow',
            ],
        ]);
    }

    public function searchOrder(Request $request)
    {
        // Dipanggil lewat fetch dari halaman Lacak Pesanan: selalu balas JSON.
        $fail = fn (string $message, int $status = 422) => response()->json(['success' => false, 'message' => $message], $status);
        $found = fn (Order $order) => response()->json(['success' => true, 'redirect' => route('orders.show', $order->id)]);
        // Pesan sama untuk "tidak ada" dan "data tidak cocok" agar nomor
        // pesanan orang lain tidak bisa ditebak-tebak.
        $notFound = 'Pesanan tidak ditemukan. Periksa kembali nomor pesanan dan data yang Anda masukkan.';

        $orderNumber = $this->normalizeOrderNumber($request->input('order_number'));
        if ($orderNumber === '') {
            return $fail('Masukkan nomor pesanan.');
        }

        $order = Order::with('user')->where('order_number', $orderNumber)->first();

        // Pesanan milik akun yang sedang login: langsung buka.
        if ($order && Auth::check() && $order->user_id === Auth::id()) {
            return $found($order);
        }

        $email = strtolower(trim((string) $request->input('email')));
        $phone = $this->normalizePhone($request->input('phone'));

        if ($email === '' && $phone === '') {
            return $fail('Masukkan email atau nomor HP yang dipakai saat memesan.');
        }

        if (!$order) {
            return $fail($notFound, 404);
        }

        if ($order->isGuest()) {
            $match = ($email !== '' && strtolower((string) $order->guest_email) === $email)
                || ($phone !== '' && $order->guest_phone && $this->normalizePhone($order->guest_phone) === $phone);

            if (!$match) {
                return $fail($notFound, 404);
            }

            // Terverifikasi: izinkan melihat pesanan tamu ini di session ini
            // (perangkat lain, atau setelah login dengan akun).
            $access = (array) $request->session()->get('guest_order_access', []);
            $access[] = $order->id;
            $request->session()->put('guest_order_access', array_values(array_unique(array_slice($access, -20))));

            return $found($order);
        }

        // Pesanan milik akun lain/akun yang belum login: hanya beri tahu untuk
        // masuk bila kontaknya cocok dengan pemilik akun.
        $owner = $order->user;
        $ownerMatch = $owner && (
            ($email !== '' && strtolower((string) $owner->email) === $email)
            || ($phone !== '' && $owner->phone && $this->normalizePhone($owner->phone) === $phone)
        );

        if (!$ownerMatch || Auth::check()) {
            return $fail($notFound, 404);
        }

        return response()->json([
            'success' => false,
            'message' => 'Pesanan ini tersimpan di akun Anda. Silakan masuk untuk melihatnya.',
            'login' => route('login'),
        ], 403);
    }

    /** "#tkk 2026 abc" → "TKK-2026-ABC" (salinan dari chat sering diawali # atau berspasi). */
    private function normalizeOrderNumber($value): string
    {
        $value = is_string($value) ? $value : '';
        $value = strtoupper(trim(ltrim(trim($value), '#')));

        return (string) preg_replace('/[\s\-_]+/', '-', $value);
    }

    /** Nomor HP dalam bentuk 08xxx agar +62/62/08 dianggap sama. */
    private function normalizePhone($value): string
    {
        $digits = preg_replace('/\D+/', '', (string) $value);

        return str_starts_with($digits, '62') ? '0' . substr($digits, 2) : $digits;
    }

    /**
     * Mark order as delivered
     */
    public function markAsDelivered(Request $request, $order)
    {
        try {
            // Pemilik (login) atau tamu yang berhak, lihat Order::scopeAccessibleBy
            $order = Order::where('id', $order)->accessibleBy($request)->first();

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan tidak ditemukan atau tidak dapat ditandai sebagai diterima'
                ], 404);
            }

            if ($order->status !== 'shipped') {
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan belum dikirim, jadi belum bisa ditandai diterima.'
                ], 400);
            }

            $order->update([
                'status' => 'delivered',
                'delivered_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil ditandai sebagai diterima'
            ]);

        } catch (\Exception $e) {
            \Log::error('Error marking order as delivered', [
                'order_id' => is_object($order) ? $order->id : $order,
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menandai pesanan sebagai diterima'
            ], 500);
        }
    }

    public function validateVoucher(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50',
            'subtotal' => 'required|numeric|min:0',
            'all_digital' => 'nullable|boolean',
        ], [
            'code.required' => 'Masukkan kode voucher.',
            'code.max' => 'Kode voucher terlalu panjang.',
        ]);

        $code = strtoupper(trim((string) $request->input('code')));
        $subtotal = $request->input('subtotal');

        $voucher = \App\Models\Promo::active()
            ->where('code', $code)
            ->first();

        if (!$voucher) {
            return response()->json([
                'success' => false,
                'message' => 'Kode voucher tidak ditemukan atau sudah tidak aktif'
            ]);
        }

        // Check usage limit
        if ($voucher->used_count >= $voucher->usage_limit) {
            return response()->json([
                'success' => false,
                'message' => 'Voucher sudah habis digunakan'
            ]);
        }

        // Check minimum purchase
        if ($subtotal < $voucher->min_purchase) {
            return response()->json([
                'success' => false,
                'message' => 'Minimal pembelian Rp ' . number_format($voucher->min_purchase, 0, ',', '.')
            ]);
        }

        if ($voucher->type === 'shipping' && $request->boolean('all_digital')) {
            return response()->json([
                'success' => false,
                'message' => 'Voucher gratis ongkir tidak berlaku untuk produk digital (tanpa ongkir).'
            ]);
        }

        // Calculate discount (ongkir belum diketahui di tahap ini; untuk tipe
        // 'shipping' diskon final dihitung ulang di store())
        $discount = $this->calculateVoucherDiscount($voucher, (int) $subtotal, 0);
        $message = match ($voucher->type) {
            'percentage' => "Diskon {$voucher->value}% berhasil diterapkan!",
            'fixed' => "Diskon Rp " . number_format($voucher->value, 0, ',', '.') . " berhasil diterapkan!",
            'shipping' => "Gratis ongkir berhasil diterapkan!",
            default => '',
        };

        $response = [
            'success' => true,
            'message' => $message,
            'voucher' => [
                'id' => $voucher->id,
                'code' => $voucher->code,
                'name' => $voucher->name,
                'type' => $voucher->type,
                'value' => $voucher->value,
                'discount' => $discount,
                'max_discount' => $voucher->max_discount
            ]
        ];

        return response()->json($response);
    }

    /**
     * Hitung diskon voucher di server. Diskon tidak pernah melebihi subtotal + ongkir.
     */
    private function calculateVoucherDiscount(Promo $voucher, int $subtotal, int $shippingCost): int
    {
        $discount = match ($voucher->type) {
            'percentage' => (int) floor($subtotal * ($voucher->value / 100)),
            'fixed' => (int) $voucher->value,
            'shipping' => $shippingCost,
            default => 0,
        };

        if ($voucher->type === 'percentage' && $voucher->max_discount && $discount > $voucher->max_discount) {
            $discount = (int) $voucher->max_discount;
        }

        return max(0, min($discount, $subtotal + $shippingCost));
    }

    private function orderError(Request $request, string $message, int $status)
    {
        if ($request->expectsJson() || $request->payment_method === 'midtrans') {
            return response()->json(['success' => false, 'message' => $message], $status);
        }

        // Lewat errors (bukan flash 'error' yang tidak dibagikan ke Inertia),
        // supaya halaman checkout bisa menampilkan pesannya (onError).
        return back()->withErrors(['order' => $message]);
    }

    private function generateTrackingTimeline($order)
    {
        $timeline = [];
        $currentTime = now();

        // Order Created
        $timeline[] = [
            'status' => 'order_created',
            'title' => 'Pesanan Dibuat',
            'description' => 'Pesanan Anda telah berhasil dibuat',
            'time' => $order->created_at->format('Y-m-d H:i:s'),
            'icon' => 'shopping-cart',
            'completed' => true
        ];

        // Payment Confirmed (jika status bukan pending)
        if ($order->status !== 'pending') {
            $paymentTime = $order->created_at->addMinutes(30);
            $timeline[] = [
                'status' => 'payment_confirmed',
                'title' => 'Pembayaran Dikonfirmasi',
                'description' => 'Pembayaran Anda telah dikonfirmasi',
                'time' => $paymentTime->format('Y-m-d H:i:s'),
                'icon' => 'credit-card',
                'completed' => true
            ];

            // Order Processing
            $processingTime = $paymentTime->addHours(1);
            $timeline[] = [
                'status' => 'order_processing',
                'title' => 'Pesanan Diproses',
                'description' => 'Pesanan Anda sedang diproses oleh tim kami',
                'time' => $processingTime->format('Y-m-d H:i:s'),
                'icon' => 'package',
                'completed' => in_array($order->status, ['processing', 'shipped', 'delivered', 'completed'])
            ];

            // Order Shipped (jika status shipped atau lebih)
            if (in_array($order->status, ['shipped', 'delivered', 'completed'])) {
                $shippedTime = $processingTime->addHours(2);
                $timeline[] = [
                    'status' => 'order_shipped',
                    'title' => 'Pesanan Dikirim',
                    'description' => 'Pesanan Anda telah dikirim ke kurir',
                    'time' => $shippedTime->format('Y-m-d H:i:s'),
                    'icon' => 'truck',
                    'completed' => true
                ];

                // In Transit
                $transitTime = $shippedTime->addHours(1);
                $timeline[] = [
                    'status' => 'in_transit',
                    'title' => 'Dalam Perjalanan',
                    'description' => 'Pesanan Anda sedang dalam perjalanan ke alamat tujuan',
                    'time' => $transitTime->format('Y-m-d H:i:s'),
                    'icon' => 'map-pin',
                    'completed' => in_array($order->status, ['delivered', 'completed'])
                ];

                // Delivered (jika status delivered atau completed)
                if (in_array($order->status, ['delivered', 'completed'])) {
                    $deliveredTime = $transitTime->addHours(3);
                    $timeline[] = [
                        'status' => 'order_delivered',
                        'title' => 'Pesanan Diterima',
                        'description' => 'Pesanan Anda telah diterima',
                        'time' => $deliveredTime->format('Y-m-d H:i:s'),
                        'icon' => 'check-circle',
                        'completed' => true
                    ];
                }
            }
        }

        // Estimated Delivery (untuk semua status)
        $estimatedDelivery = $order->created_at->addDays(3);
        $timeline[] = [
            'status' => 'estimated_delivery',
            'title' => 'Estimasi Pengiriman',
            'description' => 'Pesanan diperkirakan sampai dalam 2-3 hari kerja',
            'time' => $estimatedDelivery->format('Y-m-d H:i:s'),
            'icon' => 'calendar',
            'completed' => $currentTime->isAfter($estimatedDelivery)
        ];

        return $timeline;
    }
} 