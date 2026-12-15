<?php

namespace App\Http\Controllers\Concerns;

/**
 * Format tanggal dan nama metode pembayaran pesanan untuk pembeli.
 * Dipakai halaman pesanan dan riwayat transaksi agar teksnya sama.
 */
trait FormatsOrderDetails
{
    /** Tanggal untuk pembeli dalam zona waktu toko, mis. "15 Desember 2026, 13.25 WITA". */
    private function localDateLabel($date): ?string
    {
        if (!$date) {
            return null;
        }

        $timezone = config('store.timezone', 'Asia/Makassar');

        return $date->copy()->setTimezone($timezone)->locale('id')->translatedFormat('j F Y, H.i')
            . ' ' . $this->timezoneLabel($timezone);
    }

    private function timezoneLabel(string $timezone): string
    {
        return match ($timezone) {
            'Asia/Jakarta', 'Asia/Pontianak' => 'WIB',
            'Asia/Makassar' => 'WITA',
            'Asia/Jayapura' => 'WIT',
            default => $timezone,
        };
    }

    /**
     * Get human readable payment name
     */
    private function getPaymentName($order)
    {
        if ($order->payment_method !== 'midtrans') {
            return match ($order->payment_method) {
                'bank_transfer', null => 'Transfer Bank (Manual)',
                'cod' => 'Bayar di Tempat (COD)',
                default => $order->payment_method,
            };
        }

        $type = $order->midtrans_payment_type;
        $response = $order->midtrans_response;

        if (!$type) {
            if (isset($response['va_numbers'][0]['bank'])) {
                $type = $response['va_numbers'][0]['bank'] . '_va';
            } elseif (isset($response['bill_key'])) {
                $type = 'echannel';
            } elseif (isset($response['payment_type'])) {
                $type = $response['payment_type'];
            }
        }

        if (!$type) return 'Pembayaran Online';

        $mapping = [
            'credit_card' => 'Kartu Kredit',
            'gopay' => 'GoPay',
            'shopeepay' => 'ShopeePay',
            'qris' => 'QRIS',
            'bank_transfer' => 'Transfer Bank',
            'echannel' => 'Mandiri Bill',
            'bca_va' => 'BCA Virtual Account',
            'bni_va' => 'BNI Virtual Account',
            'bri_va' => 'BRI Virtual Account',
            'permata_va' => 'Permata Virtual Account',
            'indomaret' => 'Indomaret',
            'alfamart' => 'Alfamart',
            'akulaku' => 'Akulaku PayLater',
        ];

        // Specific VA check from response
        if ($type === 'bank_transfer' && isset($response['va_numbers'][0]['bank'])) {
            $bank = strtoupper($response['va_numbers'][0]['bank']);
            return "Virtual Account $bank";
        }
        
        // Echannel is specifically Mandiri
        if ($type === 'echannel') {
            return 'Mandiri Bill Payment';
        }

        return $mapping[$type] ?? ucwords(str_replace('_', ' ', $type));
    }

    /** Nomor WhatsApp toko dalam format wa.me (62xxx), atau null. */
    /**
     * Nomor pembayaran Midtrans yang sudah dibuat (Virtual Account / Mandiri Bill)
     * untuk pesanan yang belum dibayar.
     */
    private function midtransPaymentCode($order): ?array
    {
        $response = (array) ($order->midtrans_response ?? []);

        if ($va = data_get($response, 'va_numbers.0.va_number')) {
            return ['label' => 'Nomor Virtual Account ' . strtoupper((string) data_get($response, 'va_numbers.0.bank')), 'value' => (string) $va];
        }
        if ($va = data_get($response, 'permata_va_number')) {
            return ['label' => 'Nomor Virtual Account Permata', 'value' => (string) $va];
        }
        if ($billKey = data_get($response, 'bill_key')) {
            return ['label' => 'Kode Bayar Mandiri (Biller ' . data_get($response, 'biller_code') . ')', 'value' => (string) $billKey];
        }

        return null;
    }

    /**
     * Jenis pembayaran Midtrans untuk logo/nama (VA disimpan sebagai bank_transfer).
     */
    private function midtransDisplayType($order): ?string
    {
        $response = (array) ($order->midtrans_response ?? []);
        $type = $order->midtrans_payment_type ?: ($response['payment_type'] ?? null);

        if ($type === 'bank_transfer' && data_get($response, 'va_numbers.0.bank')) {
            return data_get($response, 'va_numbers.0.bank') . '_va';
        }
        if ((!$type || $type === 'echannel') && data_get($response, 'bill_key')) {
            return 'echannel';
        }

        return $type;
    }

    private function storeWhatsappNumber(): ?string
    {
        $number = preg_replace('/\D+/', '', (string) config('store.contact.whatsapp'));
        if (str_starts_with($number, '0')) {
            $number = '62' . substr($number, 1);
        }

        // Nomor contoh dari template tidak boleh dipakai (bisa milik orang lain)
        if (!$number || in_array($number, (array) config('store.placeholder_numbers', []), true)) {
            return null;
        }

        return $number;
    }
}
