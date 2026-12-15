<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropUnique('carts_user_id_product_id_unique');
            $table->foreignId('user_id')->nullable()->change();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade')->change();
            $table->string('session_id')->nullable()->after('user_id');
            $table->unique(['user_id', 'session_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('session_id');
            $table->foreignId('user_id')->constrained()->onDelete('cascade')->change();
            $table->unique(['user_id', 'product_id']);
        });
    }
};
