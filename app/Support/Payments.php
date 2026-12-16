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
    /**
     * Metode Midtrans yang bisa ditawarkan di checkout, dengan urutan tampil.
     * Kunci = nilai midtrans_payment_type pesanan.
     */
    public const CHANNELS = [
        'qris' => 'QRIS',
        'bca_va' => 'BCA Virtual Account',
        'echannel' => 'Mandiri Bill Payment',
        'bni_va' => 'BNI Virtual Account',
        'bri_va' => 'BRI Virtual Account',
    ];

    /**
     * Nilai enabled_payments Snap untuk tiap metode. "qris" di Snap hanya
     * tampil di desktop; "other_qris" tampil di desktop maupun HP.
     */
    public const SNAP_CHANNELS = [
        'qris' => 'other_qris',
        'bca_va' => 'bca_va',
        'echannel' => 'echannel',
        'bni_va' => 'bni_va',
        'bri_va' => 'bri_va',
    ];

    /**
     * Metode Midtrans yang dinyalakan admin, dalam urutan CHANNELS.
     *
     * @return list<string>
     */
    public static function enabledChannels(): array
    {
        $configured = config('midtrans.enabled_channels');
        $list = is_array($configured) ? $configured : explode(',', (string) $configured);
        $list = array_map(fn ($c) => strtolower(trim((string) $c)), $list);

        return array_values(array_filter(array_keys(self::CHANNELS), fn ($c) => in_array($c, $list, true)));
    }

    /**
     * Nilai enabled_payments untuk Snap: metode yang dipilih pembeli bila
     * dinyalakan admin, selain itu semua metode yang dinyalakan.
     *
     * @return list<string>
     */
    public static function snapEnabledPayments(?string $paymentType): array
    {
        $enabled = self::enabledChannels();
        $type = strtolower((string) $paymentType);
        // Nama lama dari halaman pesanan: "bca" -> "bca_va", "mandiri" -> "echannel"
        $type = ['bca' => 'bca_va', 'bni' => 'bni_va', 'bri' => 'bri_va', 'mandiri' => 'echannel', 'other_qris' => 'qris'][$type] ?? $type;

        $chosen = in_array($type, $enabled, true) ? [$type] : $enabled;

        return array_map(fn ($c) => self::SNAP_CHANNELS[$c], $chosen);
    }

    /**
     * Kunci sandbox Midtrans diawali "SB-".
     */
    public static function isSandboxKey(?string $key): bool
    {
        return str_starts_with((string) $key, 'SB-');
    }

    public static function midtransAvailable(): bool
    {
        $serverKey = (string) config('midtrans.server_key');
        $clientKey = (string) config('midtrans.client_key');
        if ($serverKey === '' || $clientKey === '' || self::enabledChannels() === []) {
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
     * Ringkasan kesiapan pembayaran untuk halaman admin.
     *
     * state: live (VA/QRIS sungguhan), test (mode uji coba di situs live),
     * sandbox (pengujian di lokal/staging), hidden (kunci sandbox di situs
     * live, disembunyikan dari pembeli), off (kunci belum diisi atau tidak
     * ada metode yang dinyalakan).
     *
     * @return array<string, mixed>
     */
    public static function status(): array
    {
        $hasKeys = (string) config('midtrans.server_key') !== '' && (string) config('midtrans.client_key') !== '';
        $isProduction = (bool) config('midtrans.is_production');

        $state = match (true) {
            ! $hasKeys || self::enabledChannels() === [] => 'off',
            $isProduction => 'live',
            self::testMode() => 'test',
            self::midtransAvailable() => 'sandbox',
            default => 'hidden',
        };

        return [
            'midtrans' => $state,
            'channels' => self::enabledChannels(),
            'manual_accounts' => BankAccount::active()->real()->count(),
            'placeholder_accounts' => BankAccount::active()->count() - BankAccount::active()->real()->count(),
        ];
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
                'href' => '/admin/settings/payments',
            ];
        } elseif (app()->environment('production') && !(bool) config('midtrans.is_production')) {
            $issues[] = [
                'message' => 'Pembayaran otomatis (VA/QRIS) disembunyikan: kunci Midtrans masih mode uji coba (sandbox). Isi kunci production agar pembeli bisa bayar otomatis.',
                'href' => '/admin/settings/payments',
            ];
        }

        if (!self::hasManualTransfer()) {
            $issues[] = [
                'message' => 'Belum ada rekening bank asli yang aktif untuk transfer manual. Rekening contoh dari template tidak ditampilkan ke pembeli.',
                'href' => '/admin/bank-accounts',
            ];
        }

        // Ongkir ekspedisi gagal (kuota api.co.id habis, API key ditolak)
        $shipping = \Illuminate\Support\Facades\Cache::get(\App\Services\ApiCoIdShippingService::PROBLEM_CACHE_KEY);
        if (is_array($shipping) && !empty($shipping['message'])) {
            $issues[] = ['message' => $shipping['message'], 'href' => '/admin/settings/shipping'];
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
