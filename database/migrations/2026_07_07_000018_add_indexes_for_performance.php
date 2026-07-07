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
            // Composite index for daily sales trend filtering and sorting (R3)
            $table->index(['store_id', 'status', 'created_at'], 'idx_store_status_created');
            
            // Index for date range filtering in Excel exports (R6) and Profit Statements (R9)
            $table->index('created_at', 'idx_orders_created_at');
        });

        Schema::table('products', function (Blueprint $table) {
            // Composite index for critical stock alerts on store specific items (R2)
            $table->index(['store_id', 'stock', 'min_stock', 'deleted_at'], 'idx_store_stock_alert');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('idx_store_status_created');
            $table->dropIndex('idx_orders_created_at');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('idx_store_stock_alert');
        });
    }
};
