<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // ─── Relationships ─────────────────────────────────────────
            $table->foreignId('category_id')
                ->constrained('product_categories')
                ->restrictOnDelete();

            // ─── Identity ──────────────────────────────────────────────
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('sku')->nullable()->unique();

            // ─── Descriptions ──────────────────────────────────────────
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();

            // ─── Pricing ───────────────────────────────────────────────
            $table->decimal('price', 15, 2);                        // selling price
            $table->decimal('compare_at_price', 15, 2)->nullable(); // original price (for % off display)
            $table->decimal('cost_price', 15, 2)->nullable();       // COGS, for margin calc

            // ─── Inventory ─────────────────────────────────────────────
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('low_stock_threshold')->default(5);

            // ─── Physical ──────────────────────────────────────────────
            $table->decimal('weight', 8, 2)->nullable();            // in grams
            $table->decimal('length', 8, 2)->nullable();            // cm
            $table->decimal('width', 8, 2)->nullable();             // cm
            $table->decimal('height', 8, 2)->nullable();            // cm

            // ─── Media ─────────────────────────────────────────────────
            $table->string('thumbnail')->nullable();                 // main image path
            $table->json('images')->nullable();                      // additional image paths

            // ─── Status & Flags ────────────────────────────────────────
            $table->enum('status', ['active', 'draft', 'archived'])->default('draft');
            $table->boolean('is_featured')->default(false);

            // ─── SEO ───────────────────────────────────────────────────
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // ─── Indexes ───────────────────────────────────────────────
            $table->index(['status', 'is_featured']);
            $table->index('category_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
