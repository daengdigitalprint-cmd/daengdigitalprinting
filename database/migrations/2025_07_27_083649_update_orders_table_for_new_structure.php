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
        Schema::table('orders', function (Blueprint $table) {
            // Drop old columns
            $table->dropColumn([
                'total_amount',
                'shipping_city',
                'shipping_postal_code',
                'shipping_phone'
            ]);
            
            // Add new columns
            $table->integer('total')->after('order_number');
            $table->json('shipping_method')->nullable()->after('shipping_address');
            $table->json('bank_account')->nullable()->after('shipping_method');
            $table->json('voucher_data')->nullable()->after('bank_account');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Drop new columns
            $table->dropColumn([
                'total',
                'shipping_method',
                'bank_account',
                'voucher_data'
            ]);
            
            // Add back old columns
            $table->integer('total_amount')->after('order_number');
            $table->string('shipping_city')->after('shipping_address');
            $table->string('shipping_postal_code')->after('shipping_city');
            $table->string('shipping_phone')->after('shipping_postal_code');
        });
    }
};
