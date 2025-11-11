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
        Schema::create('fare_structures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('origin_airport_id')->constrained('airports')->onDelete('cascade');
            $table->foreignId('destination_airport_id')->constrained('airports')->onDelete('cascade');
            $table->string('name')->nullable(); // Optional name for the fare structure
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_template')->default(false); // For saving as template
            $table->string('template_name')->nullable(); // Name when saved as template
            $table->timestamps();
            
            // Ensure unique fare structure per company per route pair
            $table->unique(['company_id', 'origin_airport_id', 'destination_airport_id'], 'unique_company_route_fare');
            
            // Indexes for performance
            $table->index(['company_id', 'is_active']);
            $table->index(['is_template']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fare_structures');
    }
};
