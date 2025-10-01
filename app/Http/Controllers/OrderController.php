<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Order;
use App\Models\BankAccount;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $orders = Order::with(['items.product'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'status' => $order->status,
                    'total' => $order->total,
                    'created_at' => $order->created_at->format('Y-m-d H:i:s'),
                    'items_count' => $order->items->count(),
                    'delivered_at' => $order->delivered_at ? $order->delivered_at->format('Y-m-d H:i:s') : null,
                ];
            });

        return Inertia::render('Orders/Index', [
            'orders' => $orders,
            'whatsapp' => [
                'number' => \App\Helpers\WhatsAppHelper::getWhatsAppNumber(),
                'business_name' => \App\Helpers\WhatsAppHelper::getBusinessName()
            ]
        ]);
    }

    public function checkout(Request $request)
    {
        // Get selected items from request (from query parameters for GET, from body for POST)
        $selectedItemIds = $request->isMethod('post') ? $request->input('items', []) : $request->query('items', []);
        
        // Check for direct digital product purchase
        $products = $request->input('products', []);
        
        // Debug logging
        \Log::info('Checkout request', [
            'method' => $request->method(),
            'selectedItemIds' => $selectedItemIds,
            'cartData' => $request->input('cartData', []),
            'products' => $products,
            'user_authenticated' => auth()->check()
        ]);
        
        // Handle direct digital product purchase
        if (!empty($products)) {
            $checkoutItems = [];
            foreach ($products as $productData) {
                $product = \App\Models\Product::find($productData['id']);
                if ($product) {
                    $checkoutItems[] = [
                        'id' => 'direct_' . $product->id,
                        'quantity' => $productData['quantity'] ?? 1,
                        'is_digital' => $productData['is_digital'] ?? $product->is_digital,
                        'product' => [
                            'id' => $product->id,
                            'name' => $product->name,
                            'price' => $product->price,
                            'image' => $product->image ? asset('storage/' . $product->image) : '/images/placeholder-product.svg',
                            'stock' => $product->stock,
                            'is_digital' => $product->is_digital,
                            'digital_file_name' => $product->digital_file_name,
                            'digital_file_size' => $product->digital_file_size,
                        ]
                    ];
                }
            }
            
            // If we have direct products, skip cart processing
            if (!empty($checkoutItems)) {
                // Get active vouchers
                $activeVouchers = \App\Models\Promo::active()->get()->map(function ($voucher) {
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

                // Get user addresses for checkout
                $addresses = auth()->user() ? auth()->user()->addresses()->orderBy('is_primary', 'desc')->orderBy('created_at', 'desc')->get() : [];

                // Get active bank accounts for payment
                $bankAccounts = \App\Models\BankAccount::active()->ordered()->get();

                return Inertia::render('Checkout/Index', [
                    'checkoutItems' => $checkoutItems,
                    'activeVouchers' => $activeVouchers,
                    'addresses' => $addresses,
                    'bankAccounts' => $bankAccounts
                ]);
            }
        }
        
        // For GET requests without items (like returning from voucher page), 
        // don't redirect to cart - let frontend handle it
        if (empty($selectedItemIds) && $request->isMethod('get')) {
            // Return empty checkout items - frontend will load from localStorage
            $activeVouchers = \App\Models\Promo::active()->get()->map(function ($voucher) {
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

            // Get user addresses for checkout
            $addresses = auth()->user() ? auth()->user()->addresses()->orderBy('is_primary', 'desc')->orderBy('created_at', 'desc')->get() : [];

            // Get active bank accounts for payment
            $bankAccounts = \App\Models\BankAccount::active()->ordered()->get();

            return Inertia::render('Checkout/Index', [
                'checkoutItems' => [],
                'activeVouchers' => $activeVouchers,
                'addresses' => $addresses,
                'bankAccounts' => $bankAccounts
            ]);
        }
        
        // If no items selected for POST request, redirect back to cart
        if (empty($selectedItemIds) && $request->isMethod('post')) {
            return redirect()->route('cart.index')->with('error', 'Pilih item untuk checkout');
        }
        
        // Filter checkout items based on selected IDs
        $checkoutItems = [];
        
        // Try to get cart data from request body first
        $cartData = $request->input('cartData', []);
        
        if (!empty($cartData)) {
            // Use actual cart data from frontend
            foreach ($cartData as $item) {
                if (in_array($item['id'], $selectedItemIds)) {
                    $checkoutItems[] = [
                        'id' => $item['id'],
                        'quantity' => $item['quantity'],
                        'product' => [
                            'id' => $item['product']['id'],
                            'name' => $item['product']['name'],
                            'price' => $item['product']['price'],
                            'image' => $item['product']['image'],
                            'stock' => $item['product']['stock'],
                            'is_digital' => $item['product']['is_digital'] ?? false,
                            'digital_file_name' => $item['product']['digital_file_name'] ?? null,
                            'digital_file_size' => $item['product']['digital_file_size'] ?? null,
                        ]
                    ];
                }
            }
        } else {
            // If no cart data in request, try to fetch from database for authenticated users
            if (auth()->check()) {
                $cartItems = \App\Models\Cart::with('product')
                    ->where('user_id', auth()->id())
                    ->whereIn('id', $selectedItemIds)
                    ->get();
                
                foreach ($cartItems as $item) {
                    $checkoutItems[] = [
                        'id' => $item->id,
                        'quantity' => $item->quantity,
                        'product' => [
                            'id' => $item->product->id,
                            'name' => $item->product->name,
                            'price' => $item->product->price,
                            'image' => $item->product->image ? asset('storage/' . $item->product->image) : '/images/placeholder-product.svg',
                            'stock' => $item->product->stock,
                            'is_digital' => $item->product->is_digital,
                            'digital_file_name' => $item->product->digital_file_name,
                            'digital_file_size' => $item->product->digital_file_size,
                        ]
                    ];
                }
            } else {
                // For guest users, try to extract product IDs from cart item IDs
                $productIds = [];
                foreach ($selectedItemIds as $itemId) {
                    // Extract product ID from cart item ID (format: guest_timestamp_productId_random)
                    if (preg_match('/guest_\d+_(\d+)_/', $itemId, $matches)) {
                        $productIds[] = $matches[1];
                    }
                }
                
                if (!empty($productIds)) {
                    // Fetch products from database
                    $products = \App\Models\Product::whereIn('id', $productIds)->get();
                    
                    foreach ($selectedItemIds as $itemId) {
                        // Extract product ID
                        if (preg_match('/guest_\d+_(\d+)_/', $itemId, $matches)) {
                            $productId = $matches[1];
                            $product = $products->find($productId);
                            
                            if ($product) {
                                $checkoutItems[] = [
                                    'id' => $itemId,
                                    'quantity' => 1, // Default quantity for guest users
                                    'product' => [
                                        'id' => $product->id,
                                        'name' => $product->name,
                                        'price' => $product->price,
                                        'image' => $product->image ? asset('storage/' . $product->image) : '/images/placeholder-product.svg',
                                        'stock' => $product->stock,
                                        'is_digital' => $product->is_digital,
                                        'digital_file_name' => $product->digital_file_name,
                                        'digital_file_size' => $product->digital_file_size,
                                    ]
                                ];
                            }
                        }
                    }
                }
            }
        }

        // Debug logging
        \Log::info('Checkout items processed', [
            'checkoutItems' => $checkoutItems
        ]);

        // If no valid items found, redirect back with error
        if (empty($checkoutItems)) {
            return redirect()->route('cart.index')->with('error', 'Tidak ada item valid untuk checkout');
        }

        // Get active vouchers
        $activeVouchers = \App\Models\Promo::active()->get()->map(function ($voucher) {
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

        // Get user addresses for checkout
        $addresses = auth()->user() ? auth()->user()->addresses()->orderBy('is_primary', 'desc')->orderBy('created_at', 'desc')->get() : [];

        // Get active bank accounts for payment
        $bankAccounts = \App\Models\BankAccount::active()->ordered()->get();

        return Inertia::render('Checkout/Index', [
            'checkoutItems' => $checkoutItems,
            'activeVouchers' => $activeVouchers,
            'addresses' => $addresses,
            'bankAccounts' => $bankAccounts
        ]);
    }

    public function vouchers(Request $request)
    {
        // Get checkout items from session or request
        $checkoutItems = [];
        
        // Try to get from session first
        if (session()->has('checkout_items')) {
            $checkoutItems = session('checkout_items');
        } else {
            // If no session, try to get from request
            $selectedItemIds = $request->query('items', []);
            $cartData = $request->query('cartData', []);
            
            if (!empty($cartData)) {
                $checkoutItems = $cartData;
            } elseif (!empty($selectedItemIds)) {
                // Process selected items similar to checkout method
                if (auth()->check()) {
                    $cartItems = \App\Models\Cart::with('product')
                        ->where('user_id', auth()->id())
                        ->whereIn('id', $selectedItemIds)
                        ->get();
                    
                    foreach ($cartItems as $item) {
                        $checkoutItems[] = [
                            'id' => $item->id,
                            'quantity' => $item->quantity,
                            'product' => [
                                'id' => $item->product->id,
                                'name' => $item->product->name,
                                'price' => $item->product->price,
                                'image' => $item->product->image ? asset('storage/' . $item->product->image) : '/images/placeholder-product.svg',
                                'stock' => $item->product->stock
                            ]
                        ];
                    }
                }
            }
        }

        // If no checkout items, show empty state (frontend will handle localStorage)
        if (empty($checkoutItems)) {
            $checkoutItems = []; // Empty array for frontend to handle
        }

        // Get active vouchers
        $activeVouchers = \App\Models\Promo::active()->get()->map(function ($voucher) {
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

        return Inertia::render('Checkout/Vouchers', [
            'checkoutItems' => $checkoutItems,
            'activeVouchers' => $activeVouchers
        ]);
    }

    public function payment(Request $request)
    {
        // Get checkout data from request
        $checkoutItems = $request->input('checkoutItems', []);
        $orderNumber = $request->input('orderNumber', 'TKK-' . time());
        
        // Calculate total
        $total = 0;
        foreach ($checkoutItems as $item) {
            $total += $item['product']['price'] * $item['quantity'];
        }
        
        return Inertia::render('Payment/Index', [
            'checkoutItems' => $checkoutItems,
            'orderNumber' => $orderNumber,
            'total' => $total
        ]);
    }

    public function store(Request $request)
    {
        // Validate request
        $request->validate([
            'checkoutItems' => 'required|array',
            'shipping_address' => 'required|array',
            'payment_method' => 'required|string',
            'total' => 'required|numeric'
        ]);

        try {
            // Generate order number
            $orderNumber = 'TKK-' . date('Y') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
            
            // Create order
            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => $orderNumber,
                'status' => 'pending',
                'total' => $request->total,
                'shipping_address' => $request->shipping_address,
                'payment_method' => $request->payment_method,
                'bank_account' => $request->bankAccount ?? null,
                'voucher_data' => $request->voucher ?? null,
                'shipping_method' => $request->shipping_method ?? null,
                'notes' => $request->shipping_address['notes'] ?? null
            ]);

            // Create order items
            foreach ($request->checkoutItems as $item) {
                $order->items()->create([
                    'product_id' => $item['product']['id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['product']['price']
                ]);
            }

            // Clear cart items if they exist
            if (auth()->check()) {
                // Clear all cart items for the user, not just the checkout items
                Cart::where('user_id', auth()->id())->delete();
            }

            return redirect()->route('orders.confirmation', ['order' => $order->id])
                ->with('success', 'Pesanan berhasil dibuat!');

        } catch (\Exception $e) {
            \Log::error('Error creating order: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat membuat pesanan. Silakan coba lagi.');
        }
    }

    public function confirmation($order)
    {
        // Get actual order from database
        $orderModel = Order::with(['items.product'])
            ->where('id', $order)
            ->where('user_id', auth()->id())
            ->first();

        if (!$orderModel) {
            abort(404, 'Pesanan tidak ditemukan');
        }

        $orderDetails = [
            'id' => $orderModel->id,
            'order_number' => $orderModel->order_number,
            'status' => $orderModel->status,
            'total' => $orderModel->total,
            'created_at' => $orderModel->created_at->format('Y-m-d H:i:s'),
            'items' => $orderModel->items->map(function ($item) {
                return [
                    'id' => $item->id,
                    'product' => [
                        'name' => $item->product->name,
                        'price' => $item->price,
                        'image' => $item->product->image ? asset('storage/' . $item->product->image) : '/images/placeholder-product.svg'
                    ],
                    'quantity' => $item->quantity
                ];
            }),
            'shipping_address' => $orderModel->shipping_address ?? [],
            'payment_method' => $orderModel->payment_method,
            'bank_account' => $orderModel->bank_account,
            'shipping_method' => $orderModel->shipping_method,
            'voucher_data' => $orderModel->voucher_data
        ];

        return Inertia::render('Orders/Confirmation', [
            'order' => $orderDetails
        ]);
    }

    public function show($order)
    {
        $user = Auth::user();
        
        // Get actual order from database
        $orderModel = Order::with(['items.product', 'rating'])
            ->where('id', $order)
            ->where('user_id', $user->id)
            ->first();

        if (!$orderModel) {
            abort(404, 'Pesanan tidak ditemukan');
        }

        $orderDetails = [
            'id' => $orderModel->id,
            'order_number' => $orderModel->order_number,
            'status' => $orderModel->status,
            'total' => $orderModel->total,
            'created_at' => $orderModel->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $orderModel->updated_at->format('Y-m-d H:i:s'),
            'payment_method' => $orderModel->payment_method ?? 'Transfer Bank',
            'shipping_address' => $orderModel->shipping_address ?? [
                'name' => '',
                'phone' => '',
                'address' => '',
                'city' => '',
                'province' => '',
                'postal_code' => ''
            ],
            'items' => $orderModel->items->map(function ($item) {
                return [
                    'id' => $item->id,
                    'product_name' => $item->product->name,
                    'product_image' => $item->product->image ? asset('storage/' . $item->product->image) : '/images/placeholder-product.svg',
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'subtotal' => $item->quantity * $item->price,
                ];
            }),
            'delivered_at' => $orderModel->delivered_at ? $orderModel->delivered_at->format('Y-m-d H:i:s') : null,
            'bank_account' => $orderModel->bank_account ?? null,
            'rating' => $orderModel->rating ? [
                'rating' => $orderModel->rating->rating,
                'comment' => $orderModel->rating->comment,
                'created_at' => $orderModel->rating->created_at->format('Y-m-d H:i:s'),
            ] : null,
        ];

        return Inertia::render('Orders/Show', [
            'order' => $orderDetails
        ]);
    }

    public function tracking()
    {
        return Inertia::render('Orders/Tracking');
    }

    public function searchOrder(Request $request)
    {
        $orderNumber = $request->input('order_number');
        
        if (!$orderNumber) {
            return back()->with('error', 'Masukkan nomor pesanan');
        }
        
        $order = Order::where('order_number', $orderNumber)->first();
        
        if (!$order) {
            return back()->with('error', 'Pesanan tidak ditemukan');
        }
        
        return redirect()->route('orders.show', $order->id);
    }

    /**
     * Mark order as delivered
     */
    public function markAsDelivered(Request $request, Order $order)
    {
        try {
            $user = Auth::user();
            
            \Log::info('Mark as delivered request', [
                'user_id' => $user->id,
                'order_id' => $order->id,
                'request_data' => $request->all(),
                'method' => $request->method(),
                'url' => $request->url(),
                'headers' => $request->headers->all()
            ]);
            
            \Log::info('Order found', [
                'order_id' => $order->id,
                'order_user_id' => $order->user_id,
                'current_user_id' => $user->id,
                'order_status' => $order->status
            ]);
            
            // Check if order belongs to current user
            if ($order->user_id !== $user->id) {
                \Log::warning('Order does not belong to current user', [
                    'order_user_id' => $order->user_id,
                    'current_user_id' => $user->id
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan tidak ditemukan atau tidak dapat ditandai sebagai diterima'
                ], 404);
            }
            
            // Check if order status is shipped
            if ($order->status !== 'shipped') {
                \Log::warning('Order status is not shipped', [
                    'order_id' => $order->id,
                    'status' => $order->status
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan tidak dapat ditandai sebagai diterima (status bukan shipped)'
                ], 400);
            }
            
            // Update order
            $order->update([
                'status' => 'delivered',
                'delivered_at' => now()
            ]);
            
            \Log::info('Order marked as delivered successfully', [
                'order_id' => $order->id,
                'user_id' => $user->id,
                'new_status' => $order->status,
                'delivered_at' => $order->delivered_at
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil ditandai sebagai diterima'
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error marking order as delivered: ' . $e->getMessage(), [
                'order_id' => $order->id ?? null,
                'user_id' => Auth::user()?->id,
                'exception' => $e,
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menandai pesanan sebagai diterima: ' . $e->getMessage()
            ], 500);
        }
    }

    public function validateVoucher(Request $request)
    {
        // Log the incoming request
        \Log::info('Voucher validation request', [
            'method' => $request->method(),
            'headers' => $request->headers->all(),
            'body' => $request->all(),
            'user_authenticated' => auth()->check()
        ]);

        $request->validate([
            'code' => 'required|string',
            'subtotal' => 'required|numeric|min:0'
        ]);

        $code = strtoupper($request->input('code'));
        $subtotal = $request->input('subtotal');

        \Log::info('Processing voucher validation', [
            'code' => $code,
            'subtotal' => $subtotal
        ]);

        // Find active voucher
        $voucher = \App\Models\Promo::active()
            ->where('code', $code)
            ->first();

        \Log::info('Voucher lookup result', [
            'voucher_found' => $voucher ? true : false,
            'voucher_id' => $voucher ? $voucher->id : null,
            'voucher_code' => $voucher ? $voucher->code : null
        ]);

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

        // Calculate discount
        $discount = 0;
        $message = '';

        switch ($voucher->type) {
            case 'percentage':
                $discount = $subtotal * ($voucher->value / 100);
                if ($voucher->max_discount && $discount > $voucher->max_discount) {
                    $discount = $voucher->max_discount;
                }
                $message = "Diskon {$voucher->value}% berhasil diterapkan!";
                break;
            
            case 'fixed':
                $discount = $voucher->value;
                $message = "Diskon Rp " . number_format($voucher->value, 0, ',', '.') . " berhasil diterapkan!";
                break;
            
            case 'shipping':
                $discount = 0; // Will be calculated on frontend based on shipping cost
                $message = "Gratis ongkir berhasil diterapkan!";
                break;
        }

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

        \Log::info('Voucher validation successful', [
            'response' => $response
        ]);

        return response()->json($response);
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