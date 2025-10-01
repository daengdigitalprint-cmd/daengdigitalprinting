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
        Schema::create('product_field_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('field_type'); // 'product_details' or 'specifications'
            $table->string('field_key'); // 'brand', 'processor', etc.
            $table->string('field_label'); // 'Brand', 'Processor', etc.
            $table->string('field_placeholder')->nullable(); // 'Contoh: Samsung, Apple'
            $table->boolean('is_required')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_field_templates');
    }
};
