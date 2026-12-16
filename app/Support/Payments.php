<?php

namespace App\Support;

use App\Models\BankAccount;

/**
 * Kesiapan metode pembayaran. Di situs live, kunci Midtrans sandbox dan
 * rekening contoh dari template tidak boleh ditawarkan ke pembeli: pembeli
 * akan mendapat kode bayar palsu atau mentransfer ke rekening yang salah.
 */
class Payments
{
    public static function midtransAvailable(): bool
    {
        $serverKey = (string) config('midtrans.server_key');
        $clientKey = (string) config('midtrans.client_key');
        if ($serverKey === '' || $clientKey === '') {
            return false;
        }

        // Sandbox tetap boleh di lokal/staging untuk pengujian, dan di situs
        // live hanya bila pemilik toko menyalakan mode uji coba.
        return (bool) config('midtrans.is_production')
            || !app()->environment('production')
            || (bool) config('midtrans.sandbox_on_live');
    }

    /**
     * Pembayaran Midtrans yang ditawarkan di situs live bukan pembayaran
     * sungguhan (kunci sandbox lewat mode uji coba).
     */
    public static function testMode(): bool
    {
        return app()->environment('production')
            && !(bool) config('midtrans.is_production')
            && self::midtransAvailable();
    }

    public static function hasManualTransfer(): bool
    {
        return BankAccount::active()->real()->exists();
    }

    /**
     * Pengaturan yang membuat toko belum bisa menerima pembayaran, untuk
     * peringatan di dashboard admin.
     *
     * @return array<int, array{message: string, href: string}>
     */
    public static function setupIssues(): array
    {
        $issues = [];

        if (self::testMode()) {
            $issues[] = [
                'message' => 'Mode uji coba Midtrans sedang menyala: pembeli mendapat VA/QRIS sandbox yang tidak bisa dibayar sungguhan. Matikan setelah selesai menguji, atau isi kunci production.',
                'href' => '/admin/settings',
            ];
        } elseif (app()->environment('production') && !(bool) config('midtrans.is_production')) {
            $issues[] = [
                'message' => 'Pembayaran otomatis (VA/QRIS) disembunyikan: kunci Midtrans masih mode uji coba (sandbox). Isi kunci production agar pembeli bisa bayar otomatis.',
                'href' => '/admin/settings',
            ];
        }

        if (!self::hasManualTransfer()) {
            $issues[] = [
                'message' => 'Belum ada rekening bank asli yang aktif untuk transfer manual. Rekening contoh dari template tidak ditampilkan ke pembeli.',
                'href' => '/admin/bank-accounts',
            ];
        }

        $wa = preg_replace('/\D+/', '', (string) config('store.contact.whatsapp'));
        if (str_starts_with($wa, '0')) {
            $wa = '62' . substr($wa, 1);
        }
        if ($wa === '' || in_array($wa, (array) config('store.placeholder_numbers', []), true)) {
            $issues[] = [
                'message' => 'Nomor WhatsApp toko belum diisi (masih nomor contoh). Tombol WhatsApp disembunyikan dari pembeli.',
                'href' => '/admin/settings',
            ];
        }

        return $issues;
    }
}
