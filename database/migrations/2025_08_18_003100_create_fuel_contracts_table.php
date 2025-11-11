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
        Schema::create('fuel_contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->string('supplier_name', 100); // Name of the fuel supplier
            $table->integer('contract_length_months'); // Contract length in months
            $table->decimal('price_per_ton', 8, 2); // Price per tonne
            // Removed total_quantity_tonnes - contracts now apply to all fuel purchases during the period
            $table->date('start_date'); // Contract start date
            $table->date('end_date'); // Contract end date
            $table->enum('status', ['active', 'expired', 'cancelled'])->default('active');
            $table->text('notes')->nullable(); // Additional notes
            $table->timestamps();
            
            // Indexes
            $table->index(['company_id', 'status']);
            $table->index('end_date');
            $table->index(['company_id', 'status', 'end_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fuel_contracts');
    }
};
