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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category');
            $table->json('specs')->nullable(); // Store specifications as JSON
            $table->json('sizes'); // Store multiple sizes/varieties as JSON
            $table->text('description');
            $table->string('slug')->unique();
            $table->json('images')->nullable(); // Store multiple image URLs as JSON
            $table->decimal('price', 10, 2)->nullable(); // Base price
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
