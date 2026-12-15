<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pembeli tamu (tanpa akun) juga bisa mengunduh produk digital yang sudah
     * dibayar, jadi catatan unduhan tidak selalu punya user_id.
     */
    public function up(): void
    {
        Schema::table('digital_downloads', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('digital_downloads', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable(false)->change();
        });
    }
};
