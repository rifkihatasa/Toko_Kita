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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('buyer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('store_id')->constrained('stores')->onDelete('cascade');
            $table->foreignId('voucher_id')->nullable()->constrained('vouchers')->onDelete('set null');
            $table->string('invoice_number')->unique();
            
            // Financial columns
            $table->decimal('total_amount', 15, 2);
            $table->decimal('discount_amount', 15, 2)->default(0.00);
            $table->decimal('shipping_cost', 15, 2)->default(0.00);
            $table->decimal('grand_total', 15, 2)->default(0.00);

            // Status and tracking
            $table->string('status')->default('pending'); // pending, paid, processed, shipping, completed, cancelled, returned
            $table->string('payment_status')->default('pending'); // pending, paid, failed, waiting_verification
            
            // Shipping details (codebase columns + class diagram aliases)
            $table->text('shipping_address');
            $table->string('shipping_courier');
            $table->string('shipping_receipt_number')->nullable();
            $table->string('courier')->nullable(); // Class diagram equivalent
            $table->string('waybill')->nullable(); // Class diagram equivalent
            
            // Payment details
            $table->string('snap_token')->nullable();
            $table->string('payment_proof')->nullable();

            $table->text('notes')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            // Indexing for search and reporting
            $table->index('buyer_id');
            $table->index('store_id');
            $table->index('invoice_number');
            $table->index('status');
            $table->index('payment_status');
            $table->index(['store_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
