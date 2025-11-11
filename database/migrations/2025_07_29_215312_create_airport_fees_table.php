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
        Schema::create('airport_fees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('airport_id')->constrained()->onDelete('cascade');
            
            // Landing/take-off fees
            $table->decimal('landing_fee_per_tonne', 8, 2)->default(0);
            $table->decimal('landing_fee_cap', 10, 2)->nullable();
            
            // Parking fees by aircraft category (per hour)
            $table->decimal('parking_fee_cat_a', 8, 2)->default(0); // Small aircraft
            $table->decimal('parking_fee_cat_b', 8, 2)->default(0); // Light jets
            $table->decimal('parking_fee_cat_c', 8, 2)->default(0); // Medium jets
            $table->decimal('parking_fee_cat_d', 8, 2)->default(0); // Heavy aircraft
            $table->decimal('parking_fee_cat_e', 8, 2)->default(0); // Super heavy
            $table->decimal('parking_fee_cat_f', 8, 2)->default(0); // Cargo/freight
            
            // Free parking hours
            $table->integer('free_parking_hours')->default(0);
            
            // Passenger charges
            $table->decimal('passenger_facilities_charge', 8, 2)->default(0);
            $table->decimal('passenger_security_charge', 8, 2)->default(0);
            
            $table->timestamps();
            
            // Ensure one fee structure per airport
            $table->unique('airport_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('airport_fees');
    }
};
