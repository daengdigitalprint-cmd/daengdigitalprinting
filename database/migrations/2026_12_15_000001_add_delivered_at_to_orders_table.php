<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Waktu pembeli menandai pesanan diterima. Model Order dan tombol
     * "Konfirmasi Diterima" sudah memakai kolom ini, tetapi kolomnya belum
     * pernah dibuat sehingga konfirmasi selalu gagal.
     */
    public function up(): void
    {
        if (Schema::hasColumn('orders', 'delivered_at')) {
            return;
        }

        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('delivered_at')->nullable()->after('paid_at');
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('orders', 'delivered_at')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('delivered_at');
            });
        }
    }
};
