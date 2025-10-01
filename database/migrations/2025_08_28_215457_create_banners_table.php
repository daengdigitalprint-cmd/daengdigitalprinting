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
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->string('type')->default('main'); // main, small
            $table->string('position')->default('left'); // left, right
            $table->string('button_text')->nullable();
            $table->string('button_url')->nullable();
            $table->string('badge_text')->nullable();
            $table->string('badge_position')->default('top-right'); // top-right, top-left
            $table->string('gradient_from')->default('blue-600');
            $table->string('gradient_to')->default('blue-700');
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
