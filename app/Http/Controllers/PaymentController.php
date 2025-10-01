<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\BankAccount;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        // Get order details from request
        $checkoutItems = $request->input('checkoutItems', []);
        $orderNumber = $request->input('orderNumber', 'TKK-' . time());
        $total = $request->input('total', 0);
        
        // Calculate total if not provided
        if ($total === 0) {
            foreach ($checkoutItems as $item) {
                $total += $item['product']['price'] * $item['quantity'];
            }
        }

        // Get active bank accounts
        $bankAccounts = BankAccount::active()->ordered()->get();

        return Inertia::render('Payment/Index', [
            'checkoutItems' => $checkoutItems,
            'orderNumber' => $orderNumber,
            'total' => $total,
            'bankAccounts' => $bankAccounts
        ]);
    }

    public function confirmation(Request $request)
    {
        $paymentMethod = $request->get('method', 'bank_transfer');
        $orderNumber = $request->get('orderNumber', 'TKK-' . time());
        $total = $request->get('total', 0);

        $confirmation = [
            'orderNumber' => $orderNumber,
            'paymentMethod' => $paymentMethod,
            'total' => $total,
            'status' => 'pending',
            'estimatedTime' => $paymentMethod === 'bank_transfer' ? '1-2 jam' : 'Instan',
            'instructions' => $this->getInstructions($paymentMethod)
        ];

        return Inertia::render('Payment/Confirmation', [
            'confirmation' => $confirmation
        ]);
    }

    private function getInstructions($paymentMethod)
    {
        switch ($paymentMethod) {
            case 'bank_transfer':
                return [
                    'Transfer sesuai dengan total pembayaran',
                    'Simpan bukti transfer',
                    'Upload bukti transfer di halaman ini',
                    'Tim kami akan memverifikasi dalam 1-2 jam'
                ];
            case 'ewallet':
                return [
                    'Scan QR code yang ditampilkan',
                    'Masukkan PIN atau password',
                    'Konfirmasi pembayaran',
                    'Pembayaran akan diproses secara instan'
                ];
            case 'cod':
                return [
                    'Bayar saat barang diterima',
                    'Siapkan uang tunai sesuai total',
                    'Periksa barang sebelum membayar',
                    'Tanda tangan bukti penerimaan'
                ];
            default:
                return [
                    'Ikuti instruksi pembayaran yang ditampilkan',
                    'Simpan bukti pembayaran',
                    'Tim kami akan memverifikasi pembayaran'
                ];
        }
    }
} 