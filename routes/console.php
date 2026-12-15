<?php

use App\Models\Order;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
 * Pesanan yang tidak dibayar menahan stok (stok dipotong saat pesanan dibuat).
 * Batalkan otomatis setelah batas waktu; stok dikembalikan oleh hook di
 * Order::booted(). Batas Midtrans dibuat lebih longgar dari masa berlaku
 * Snap/VA (24 jam) agar notifikasi pembayaran yang telat tidak tertinggal.
 * Bila pembayaran Midtrans tetap masuk setelah dibatalkan, notifikasi akan
 * mengaktifkan pesanan lagi dan memotong stok kembali.
 */
Artisan::command('orders:expire-unpaid {--dry-run : Hanya tampilkan, jangan batalkan}', function () {
    $cutoffs = [
        'bank_transfer' => now()->subHours((int) config('store.unpaid_order_hours.bank_transfer', 24)),
        'midtrans' => now()->subHours((int) config('store.unpaid_order_hours.midtrans', 48)),
    ];

    $total = 0;
    foreach ($cutoffs as $method => $cutoff) {
        $orders = Order::where('status', 'pending')
            ->whereNull('paid_at')
            ->where('payment_method', $method)
            ->where('created_at', '<', $cutoff)
            ->orderBy('id')
            ->get();

        foreach ($orders as $order) {
            $total++;
            if ($this->option('dry-run')) {
                $this->line("Akan dibatalkan: #{$order->id} {$order->order_number} ({$method}, {$order->created_at})");
                continue;
            }

            // Cek ulang di dalam update agar tidak menimpa pesanan yang baru dibayar
            $fresh = Order::whereKey($order->id)->where('status', 'pending')->whereNull('paid_at')->first();
            if ($fresh) {
                $fresh->update(['status' => 'cancelled']);
            }
        }
    }

    if (!$this->option('dry-run') && $total > 0) {
        Log::info('Unpaid orders expired', ['count' => $total]);
    }

    $this->info(($this->option('dry-run') ? 'Akan dibatalkan: ' : 'Dibatalkan: ') . $total . ' pesanan.');
})->purpose('Batalkan pesanan belum dibayar yang melewati batas waktu (stok dikembalikan)');

Schedule::command('orders:expire-unpaid')->hourly()->withoutOverlapping();
