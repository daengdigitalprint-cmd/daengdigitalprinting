<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('store_couriers', function (Blueprint $table) {
            // Kota yang dilayani kurir toko; kosong = semua kota
            $table->string('service_area', 100)->nullable()->after('estimated_days');
        });
    }

    public function down(): void
    {
        Schema::table('store_couriers', function (Blueprint $table) {
            $table->dropColumn('service_area');
        });
    }
};
