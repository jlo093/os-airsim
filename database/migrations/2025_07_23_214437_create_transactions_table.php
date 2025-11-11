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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->string('type'); // 'income', 'expense', 'transfer'
            $table->string('category'); // 'aircraft_purchase', 'aircraft_sale', 'lease_payment', 'capital_injection', etc.
            $table->decimal('amount', 15, 2);
            $table->decimal('balance_after', 15, 2);
            $table->text('description');
            $table->json('metadata')->nullable(); // Store additional data like aircraft_id, etc.
            $table->timestamps();
            
            $table->index(['company_id', 'created_at']);
            $table->index(['company_id', 'type']);
            $table->index(['company_id', 'category']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
