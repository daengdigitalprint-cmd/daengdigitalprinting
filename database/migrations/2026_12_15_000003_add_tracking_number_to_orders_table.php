<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Nomor resi dari kurir, diisi admin saat pesanan dikirim dan
     * ditampilkan ke pembeli di detail pesanan. Sebelumnya admin hanya
     * melihat resi buatan ("JNE" + ID pesanan) yang bukan data asli.
     */
    public function up(): void
    {
        if (Schema::hasColumn('orders', 'tracking_number')) {
            return;
        }

        Schema::table('orders', function (Blueprint $table) {
            $table->string('tracking_number', 64)->nullable()->after('shipping_method');
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('orders', 'tracking_number')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('tracking_number');
            });
        }
    }
};
