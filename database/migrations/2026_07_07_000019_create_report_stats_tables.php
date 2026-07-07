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
        // 1. Monthly Sales Summaries table
        Schema::create('monthly_sales_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores')->onDelete('cascade');
            $table->integer('month');
            $table->integer('year');
            $table->decimal('total_sales', 15, 2)->default(0.00);
            $table->integer('total_orders')->default(0);
            $table->decimal('total_cogs', 15, 2)->default(0.00);
            $table->decimal('gross_profit', 15, 2)->default(0.00);
            $table->timestamps();

            // Composite unique index
            $table->unique(['store_id', 'month', 'year'], 'idx_monthly_sales_store_date');
        });

        // 2. Product Sales Stats table
        Schema::create('product_sales_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->unique()->constrained('products')->onDelete('cascade');
            $table->integer('total_qty_sold')->default(0);
            $table->decimal('total_revenue', 15, 2)->default(0.00);
            $table->timestamps();
        });

        // 3. Seller Performance Stats table
        Schema::create('seller_performance_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->unique()->constrained('stores')->onDelete('cascade');
            $table->decimal('total_revenue', 15, 2)->default(0.00);
            $table->integer('completed_orders_count')->default(0);
            $table->integer('cancelled_orders_count')->default(0);
            $table->timestamps();
        });

        // 4. Voucher Usage Stats table
        Schema::create('voucher_usage_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('voucher_id')->unique()->constrained('vouchers')->onDelete('cascade');
            $table->integer('times_used')->default(0);
            $table->decimal('total_discount_given', 15, 2)->default(0.00);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voucher_usage_stats');
        Schema::dropIfExists('seller_performance_stats');
        Schema::dropIfExists('product_sales_stats');
        Schema::dropIfExists('monthly_sales_summaries');
    }
};
