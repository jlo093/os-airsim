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
        Schema::create('credit_purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->decimal('credits_amount', 10, 2); // Amount of credits purchased
            $table->decimal('price', 10, 2); // Price paid in real currency
            $table->string('currency', 3)->default('EUR'); // Currency code (EUR, USD, etc.)
            $table->enum('status', ['pending', 'processing', 'completed', 'failed', 'refunded'])->default('pending');
            $table->string('revolut_order_id')->nullable()->unique(); // Revolut order ID
            $table->string('revolut_public_id')->nullable(); // Revolut public ID for tracking
            $table->string('payment_method')->nullable(); // Payment method used
            $table->json('revolut_response')->nullable(); // Store full Revolut response for debugging
            $table->timestamp('completed_at')->nullable(); // When payment was completed
            $table->timestamps();

            $table->index('user_id');
            $table->index('status');
            $table->index('revolut_order_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('credit_purchases');
    }
};
