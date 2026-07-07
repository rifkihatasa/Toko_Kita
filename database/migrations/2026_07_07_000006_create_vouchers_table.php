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
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->nullable()->constrained('stores')->onDelete('cascade');
            $table->string('code')->unique();
            $table->string('discount_type'); // fixed, percentage
            $table->decimal('discount_value', 15, 2);
            $table->decimal('min_spend', 15, 2)->default(0.00);
            $table->decimal('max_discount', 15, 2)->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('quota')->default(0);
            $table->timestamps();

            // Indexing
            $table->index('store_id');
            $table->index('code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
