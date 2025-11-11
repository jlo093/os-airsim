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
        Schema::create('fuel_usage', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('fuel_contract_id')->nullable()->constrained()->onDelete('set null');
            $table->date('usage_date');
            $table->decimal('quantity_tonnes', 10, 2);
            $table->decimal('price_per_ton', 8, 2);
            $table->decimal('total_cost', 12, 2);
            $table->foreignId('flight_id')->nullable()->constrained('scheduled_flights')->onDelete('set null');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['company_id', 'usage_date']);
            $table->index(['fuel_contract_id', 'usage_date']);
            $table->index('usage_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fuel_usage');
    }
};
