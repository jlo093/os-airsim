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
        Schema::create('fuel_prices', function (Blueprint $table) {
            $table->id();
            $table->decimal('price_per_ton', 8, 2); // Price per tonne in USD
            $table->date('price_date'); // Date of the price
            $table->string('source', 100)->nullable(); // Source of the price data
            $table->text('notes')->nullable(); // Additional notes
            $table->timestamps();
            
            // Indexes
            $table->index('price_date');
            $table->index(['price_date', 'source']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fuel_prices');
    }
};
