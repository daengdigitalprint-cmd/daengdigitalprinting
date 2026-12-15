<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class MidtransController extends Controller
{
    /**
     * Create Snap transaction token for an order.
     */
    public function createTransaction(Request $request)
    {
        $request->validate([
            'order_id' => 'required|integer|exists:orders,id',
            'payment_type' => 'nullable|string',
        ]);

        $orderQuery = Order::with('items.product', 'user')
            ->where('id', $request->order_id);

        // Pemilik (login) atau tamu yang berhak, lihat Order::scopeAccessibleBy
        $orderQuery->accessibleBy(request());

        $order = $orderQuery->firstOrFail();

        // Don't create new token if order is already paid
        if ($order->status === 'paid' || $order->paid_at) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan sudah dibayar.',
            ], 400);
        }

        // Pesanan batal atau lewat batas bayar tidak boleh dibayar lagi:
        // stoknya sudah/akan dikembalikan oleh orders:expire-unpaid
        if ($order->status === 'cancelled') {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan ini sudah dibatalkan. Silakan buat pesanan baru.',
            ], 422);
        }
        $deadline = $order->paymentDeadline();
        if ($deadline && $deadline->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Batas waktu pembayaran pesanan ini sudah lewat. Silakan buat pesanan baru.',
            ], 422);
        }

        try {
            // Always get fresh token if specific payment_type is requested to ensure it's applied
            $snapToken = $this->getSnapToken($order, $request->payment_type);

            // Save snap token to order
            $order->update(['snap_token' => $snapToken]);

            return response()->json([
                'success' => true,
                'snap_token' => $snapToken,
            ]);
        } catch (\Exception $e) {
            Log::error('Midtrans Create Transaction Error: ' . $e->getMessage(), [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat transaksi pembayaran. Silakan coba lagi.',
            ], 500);
        }
    }

    /**
     * Handle Midtrans notification callback.
     */
    public function notification(Request $request)
    {
        $payload = $request->all();

        Log::info('Midtrans Notification Received', $payload);

        $serverKey = config('midtrans.server_key');
        $orderId = $payload['order_id'] ?? null;
        $statusCode = $payload['status_code'] ?? null;
        $grossAmount = $payload['gross_amount'] ?? null;
        $signatureKey = $payload['signature_key'] ?? null;
        $transactionStatus = $payload['transaction_status'] ?? null;
        $fraudStatus = $payload['fraud_status'] ?? null;
        $paymentType = $payload['payment_type'] ?? null;
        $transactionId = $payload['transaction_id'] ?? null;

        // Verify signature
        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        if (!is_string($signatureKey) || !$serverKey || !hash_equals($expectedSignature, $signatureKey)) {
            Log::warning('Midtrans Invalid Signature', ['order_id' => $orderId]);
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        // Find order (order_id Midtrans = order_number + "-" + timestamp)
        $order = $this->findOrderByMidtransId($orderId)->first();

        if (!$order) {
            Log::warning('Midtrans Order Not Found', ['order_id' => $orderId]);
            return response()->json(['message' => 'Order not found'], 404);
        }

        $isPaidStatus = $transactionStatus === 'settlement'
            || ($transactionStatus === 'capture' && $fraudStatus === 'accept');

        // Nominal yang dibayar harus sama dengan total pesanan
        if ($isPaidStatus && (int) round((float) $grossAmount) !== (int) $order->total) {
            Log::error('Midtrans gross_amount does not match order total', [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount,
                'order_total' => $order->total,
            ]);
            return response()->json(['message' => 'Amount mismatch'], 400);
        }

        // Pesanan yang sudah dibayar tidak boleh mundur ke pending/cancelled
        // (notifikasi lama/retry dengan order_id lain bisa datang belakangan).
        // Pengecualian: refund memang membatalkan pesanan.
        $alreadyPaid = (bool) $order->paid_at;
        if ($alreadyPaid && !$isPaidStatus && $transactionStatus !== 'refund') {
            Log::info('Midtrans notification ignored for paid order', [
                'order_id' => $orderId,
                'transaction_status' => $transactionStatus,
            ]);
            return response()->json(['message' => 'OK']);
        }

        // Pesanan yang sudah dibatalkan (mis. lewat batas bayar) tidak boleh
        // hidup lagi lewat notifikasi pending/challenge. Pembayaran yang
        // benar-benar masuk tetap dicatat agar uang pembeli tidak hilang.
        if ($order->status === 'cancelled' && !$isPaidStatus) {
            Log::info('Midtrans notification ignored for cancelled order', [
                'order_id' => $orderId,
                'transaction_status' => $transactionStatus,
            ]);
            return response()->json(['message' => 'OK']);
        }
        if ($order->status === 'cancelled' && $isPaidStatus) {
            Log::warning('Midtrans payment received for a cancelled order; order reopened, check stock', [
                'order_id' => $orderId,
                'order_number' => $order->order_number,
            ]);
        }

        // Update midtrans response data
        $order->midtrans_transaction_id = $transactionId;
        $order->midtrans_payment_type = $paymentType;
        $order->midtrans_response = $payload;

        // Process based on transaction status
        if ($isPaidStatus) {
            if (!$alreadyPaid) {
                $order->status = 'processing';
                $order->paid_at = now();
            }
        } elseif ($transactionStatus === 'capture' && $fraudStatus === 'challenge') {
            $order->status = 'pending';
        } elseif ($transactionStatus === 'pending') {
            $order->status = 'pending';
        } elseif (in_array($transactionStatus, ['deny', 'cancel', 'expire', 'refund'])) {
            $order->status = 'cancelled';
        }

        $order->save();

        Log::info('Midtrans Notification Processed', [
            'order_id' => $orderId,
            'transaction_status' => $transactionStatus,
            'order_status' => $order->status,
        ]);

        return response()->json(['message' => 'OK']);
    }

    /**
     * Handle finish redirect from Midtrans.
     */
    public function finish(Request $request)
    {
        $orderId = $request->get('order_id');

        if ($orderId) {
            $query = $this->findOrderByMidtransId($orderId);

            // Pemilik (login) atau tamu yang berhak, lihat Order::scopeAccessibleBy
            $query->accessibleBy(request());

            $order = $query->first();

            if ($order) {
                return redirect()->route('orders.confirmation', ['order' => $order->id])
                    ->with('success', 'Pembayaran berhasil diproses!');
            }
        }

        return redirect()->route('home')
            ->with('info', 'Status pembayaran sedang diproses.');
    }

    /**
     * Handle unfinish redirect from Midtrans.
     */
    public function unfinish(Request $request)
    {
        $orderId = $request->get('order_id');

        if ($orderId) {
            $query = $this->findOrderByMidtransId($orderId);

            // Pemilik (login) atau tamu yang berhak, lihat Order::scopeAccessibleBy
            $query->accessibleBy(request());

            $order = $query->first();

            if ($order) {
                return redirect()->route('orders.show', ['order' => $order->id])
                    ->with('warning', 'Pembayaran belum selesai. Silakan selesaikan pembayaran Anda.');
            }
        }

        return redirect()->route('home')
            ->with('warning', 'Pembayaran belum selesai.');
    }

    /**
     * Handle error redirect from Midtrans.
     */
    public function error(Request $request)
    {
        $orderId = $request->get('order_id');

        if ($orderId) {
            $query = $this->findOrderByMidtransId($orderId);

            // Pemilik (login) atau tamu yang berhak, lihat Order::scopeAccessibleBy
            $query->accessibleBy(request());

            $order = $query->first();

            if ($order) {
                return redirect()->route('orders.show', ['order' => $order->id])
                    ->with('error', 'Pembayaran gagal. Silakan coba lagi.');
            }
        }

        return redirect()->route('home')
            ->with('error', 'Pembayaran gagal.');
    }

    /**
     * Cari order dari order_id Midtrans. Saat membuat transaksi kita mengirim
     * "{order_number}-{unix timestamp}", jadi akhiran timestamp dibuang dulu.
     */
    private function findOrderByMidtransId(?string $midtransOrderId)
    {
        $midtransOrderId = (string) $midtransOrderId;
        $orderNumber = preg_replace('/-\d{10}$/', '', $midtransOrderId);

        return Order::whereIn('order_number', array_unique([$orderNumber, $midtransOrderId]));
    }

    /**
     * Get Snap token from Midtrans API.
     */
    private function getSnapToken(Order $order, ?string $paymentType = null): string
    {
        $serverKey = config('midtrans.server_key');
        $apiUrl = config('midtrans.api_url');

        // Build item details
        $itemDetails = [];
        foreach ($order->items as $item) {
            $itemDetails[] = [
                'id' => (string) $item->product_id,
                'price' => (int) $item->price,
                'quantity' => (int) $item->quantity,
                'name' => substr($item->product->name ?? 'Produk', 0, 50),
            ];
        }

        // Add shipping cost if applicable
        $shippingMethod = $order->shipping_method;
        if ($shippingMethod && isset($shippingMethod['price']) && $shippingMethod['price'] > 0) {
            $itemDetails[] = [
                'id' => 'SHIPPING',
                'price' => (int) $shippingMethod['price'],
                'quantity' => 1,
                'name' => substr('Ongkir: ' . ($shippingMethod['name'] ?? 'Pengiriman'), 0, 50),
            ];
        }

        // Add voucher discount if applicable
        $voucherData = $order->voucher_data;
        if ($voucherData && isset($voucherData['discount']) && $voucherData['discount'] > 0) {
            $itemDetails[] = [
                'id' => 'VOUCHER-DISC',
                'price' => -(int) $voucherData['discount'],
                'quantity' => 1,
                'name' => substr('Diskon: ' . ($voucherData['code'] ?? 'Voucher'), 0, 50),
            ];
        }

        // Build customer details
        $shippingAddress = $order->shipping_address ?? [];
        $fullName = $shippingAddress['name'] ?? ($order->customer_name ?? 'Customer');
        $nameParts = explode(' ', $fullName, 2);
        
        $customerDetails = [
            'first_name' => $nameParts[0],
            'last_name' => $nameParts[1] ?? '',
            'phone' => $shippingAddress['phone'] ?? ($order->customer_phone ?? ''),
        ];

        $email = $shippingAddress['email'] ?? ($order->customer_email ?? '');
        if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $customerDetails['email'] = $email;
        }

        if (!empty($shippingAddress['address'])) {
            $customerDetails['shipping_address'] = [
                'first_name' => $shippingAddress['name'] ?? '',
                'phone' => $shippingAddress['phone'] ?? '',
                'address' => $shippingAddress['address'] ?? '',
                'city' => $shippingAddress['city'] ?? '',
                'postal_code' => $shippingAddress['postal_code'] ?? '',
                'country_code' => 'IDN',
            ];
        }

        // Build transaction params
    $totalFromItems = array_reduce($itemDetails, function($carry, $item) {
        return $carry + ($item['price'] * $item['quantity']);
    }, 0);

    // Safety: ensure gross_amount matches the sum of items exactly
    // Midtrans requires gross_amount == sum(price * quantity)
    $grossAmount = (int) $order->total;
    if ($grossAmount !== $totalFromItems) {
        Log::warning('Midtrans gross_amount mismatch detected and corrected', [
            'original' => $grossAmount,
            'calculated' => $totalFromItems,
            'order_id' => $order->id,
            'order_number' => $order->order_number
        ]);
        $grossAmount = $totalFromItems;
    }

    $params = [
        'transaction_details' => [
            'order_id' => $order->order_number . '-' . time(), // Append time to avoid duplicate order ID error on retry
            'gross_amount' => $grossAmount,
        ],
        'item_details' => $itemDetails,
        'customer_details' => $customerDetails,
        'credit_card' => [
            'secure' => config('midtrans.is_3ds', true),
        ],
        'callbacks' => [
            'finish' => route('midtrans.finish'),
            'unfinish' => route('midtrans.unfinish'),
            'error' => route('midtrans.error'),
        ],
    ];

    // Kode bayar Midtrans ikut kedaluwarsa di batas bayar toko, supaya
    // pembeli tidak bisa membayar pesanan yang sudah dibatalkan otomatis
    if ($deadline = $order->paymentDeadline()) {
        $params['expiry'] = [
            'start_time' => now()->format('Y-m-d H:i:s O'),
            'unit' => 'minute',
            'duration' => max(1, (int) floor(now()->diffInMinutes($deadline))),
        ];
    }

    // Add enabled payments if paymentType is specified
    if ($paymentType) {
        // Midtrans enabled_payments mapping
        $typeMapping = [
            'bca' => 'bca_va',
            'mandiri' => 'echannel',
            'bni' => 'bni_va',
            'bri' => 'bri_va',
            'permata' => 'permata_va',
            // "qris" di enabled_payments hanya muncul di desktop; di HP Snap
            // menampilkan "No payment channels available". "other_qris" adalah
            // QRIS umum yang tampil di desktop maupun HP (bisa diunduh/scan).
            'qris' => 'other_qris',
            'other_qris' => 'other_qris',
            'gopay' => 'gopay',
            'shopeepay' => 'shopeepay',
            'card' => 'credit_card',
            'alfamart' => 'alfamart',
            'indomaret' => 'indomaret',
        ];
        
        $midtransVal = $typeMapping[strtolower($paymentType)] ?? $paymentType;
        $params['enabled_payments'] = [$midtransVal];
    }

    // Log the request to Midtrans for debugging
    Log::info('Midtrans API Request Params', $params);

    // Make API request to Midtrans
    $authString = base64_encode($serverKey . ':');

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json',
        'Authorization: Basic ' . $authString,
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($curlError) {
        throw new \Exception('Curl error: ' . $curlError);
    }

    $result = json_decode($response, true);

    if ($httpCode !== 201 || !isset($result['token'])) {
        Log::error('Midtrans Snap Token Error', [
            'http_code' => $httpCode,
            'response' => $result,
            'params' => $params,
        ]);
        throw new \Exception('Failed to get Snap token: ' . ($result['error_messages'][0] ?? 'Unknown error'));
    }

    return $result['token'];
}
    }
