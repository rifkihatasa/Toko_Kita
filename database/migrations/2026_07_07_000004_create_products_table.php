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
            $table->foreignId('store_id')->constrained('stores')->onDelete('cascade');
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('set null');
            $table->foreignId('store_category_id')->nullable()->constrained('store_categories')->onDelete('set null');
            $table->string('name');
            $table->string('slug');
            $table->string('sku')->unique();
            $table->text('description')->nullable();
            
            // Financial columns (codebase compatible price/discount + class diagram compatible purchase/selling price)
            $table->decimal('price', 15, 2);
            $table->decimal('discount', 5, 2)->default(0.00);
            $table->decimal('purchase_price', 15, 2)->default(0.00);
            $table->decimal('selling_price', 15, 2)->default(0.00);

            $table->integer('weight')->default(0); // in grams
            $table->integer('stock')->default(0);
            $table->integer('min_stock')->default(0); // low stock alert threshold
            $table->boolean('is_active')->default(true);
            $table->string('image')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexing
            $table->index('store_id');
            $table->index('category_id');
            $table->index('store_category_id');
            $table->index('is_active');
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
