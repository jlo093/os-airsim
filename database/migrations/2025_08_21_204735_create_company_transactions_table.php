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
        Schema::create('company_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['income', 'expense', 'transfer', 'adjustment']);
            $table->string('category'); // flight_operations, fuel, maintenance, etc.
            $table->decimal('amount', 15, 2);
            $table->text('description');
            $table->string('reference_type')->nullable(); // Model class name
            $table->unsignedBigInteger('reference_id')->nullable(); // Model ID
            $table->json('metadata')->nullable(); // Additional data like cost breakdown
            $table->timestamps();

            // Indexes for better performance
            $table->index(['company_id', 'type']);
            $table->index(['company_id', 'category']);
            $table->index(['reference_type', 'reference_id']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_transactions');
    }
};