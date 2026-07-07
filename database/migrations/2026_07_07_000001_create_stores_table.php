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
        Schema::create('stores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('address')->nullable();
            $table->integer('city_id')->nullable();
            $table->decimal('balance', 15, 2)->default(0.00);
            $table->string('status')->default('pending'); // pending, active, rejected
            $table->string('logo')->nullable();
            $table->string('banner')->nullable();
            $table->text('notes')->nullable(); // for rejection reason
            $table->json('operational_hours')->nullable();
            $table->text('shipping_area')->nullable();
            $table->timestamps();

            // Indexing
            $table->index('user_id');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stores');
    }
};
