<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('store_couriers', function (Blueprint $table) {
            $table->boolean('free_shipping')->default(false)->after('price_per_kg');
            // 0 = tanpa minimal belanja
            $table->unsignedInteger('free_shipping_min_order')->default(0)->after('free_shipping');
            // Kosong = semua kota
            $table->string('free_shipping_city', 100)->nullable()->after('free_shipping_min_order');
        });
    }

    public function down(): void
    {
        Schema::table('store_couriers', function (Blueprint $table) {
            $table->dropColumn(['free_shipping', 'free_shipping_min_order', 'free_shipping_city']);
        });
    }
};
