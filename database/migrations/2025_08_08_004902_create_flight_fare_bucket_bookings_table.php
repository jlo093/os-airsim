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
        Schema::create('flight_fare_bucket_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scheduled_flight_id')->constrained()->onDelete('cascade');
            $table->foreignId('fare_bucket_id')->constrained()->onDelete('cascade');
            $table->integer('passengers_booked')->default(0); // Number of passengers in this bucket
            $table->decimal('total_revenue', 10, 2)->default(0); // Revenue from this bucket
            $table->json('booking_details')->nullable(); // Store additional booking details
            $table->timestamps();
            
            // Ensure unique combination per flight and fare bucket
            $table->unique(['scheduled_flight_id', 'fare_bucket_id'], 'flight_bucket_unique');
            
            // Indexes for performance
            $table->index(['scheduled_flight_id']);
            $table->index(['fare_bucket_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flight_fare_bucket_bookings');
    }
};
