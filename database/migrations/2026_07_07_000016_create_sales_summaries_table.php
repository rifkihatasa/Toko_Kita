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
        Schema::create('sales_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores')->onDelete('cascade');
            $table->date('date');
            $table->decimal('total_sales', 15, 2)->default(0.00);
            $table->integer('total_orders')->default(0);
            $table->decimal('total_cogs', 15, 2)->default(0.00);
            $table->decimal('gross_profit', 15, 2)->default(0.00);
            $table->timestamps();

            // Composite unique index to avoid duplicate summaries per store/day
            $table->unique(['store_id', 'date']);
            // Indexing for search optimization
            $table->index('date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_summaries');
    }
};
