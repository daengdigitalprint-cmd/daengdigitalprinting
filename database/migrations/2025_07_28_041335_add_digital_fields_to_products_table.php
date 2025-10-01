<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Field untuk produk digital
            $table->boolean('is_digital')->default(false)->after('is_active');
            $table->text('digital_file_path')->nullable()->after('is_digital');
            $table->string('digital_file_name')->nullable()->after('digital_file_path');
            $table->string('digital_file_size')->nullable()->after('digital_file_name');
            $table->text('digital_instructions')->nullable()->after('digital_file_size');
            $table->integer('digital_download_limit')->nullable()->after('digital_instructions');
            $table->timestamp('digital_expires_at')->nullable()->after('digital_download_limit');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'is_digital',
                'digital_file_path',
                'digital_file_name',
                'digital_file_size',
                'digital_instructions',
                'digital_download_limit',
                'digital_expires_at'
            ]);
        });
    }
};
