<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ulasan asli dari marketplace (mis. Shopee), terpisah dari ulasan pembeli website
        Schema::create('marketplace_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('source', 20)->default('shopee');
            $table->string('reviewer', 60);
            $table->unsignedTinyInteger('rating');
            $table->text('comment')->nullable();
            $table->string('variation', 120)->nullable();
            $table->dateTime('reviewed_at');
            $table->timestamps();

            $table->unique(['product_id', 'source', 'reviewer', 'reviewed_at'], 'marketplace_reviews_unique');
        });

        Schema::table('products', function (Blueprint $table) {
            // Ringkasan penilaian di marketplace (rata-rata & jumlah seluruh penilaian)
            $table->decimal('marketplace_rating', 2, 1)->nullable()->after('shopee_link');
            $table->unsignedInteger('marketplace_rating_count')->default(0)->after('marketplace_rating');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['marketplace_rating', 'marketplace_rating_count']);
        });
        Schema::dropIfExists('marketplace_reviews');
    }
};
