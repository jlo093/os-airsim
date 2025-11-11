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
        Schema::create('aircraft_flights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aircraft_id')->constrained()->onDelete('cascade');
            $table->foreignId('departure_airport_id')->constrained('airports')->onDelete('cascade');
            $table->foreignId('arrival_airport_id')->constrained('airports')->onDelete('cascade');
            $table->string('flight_type')->default('ferry'); // ferry, commercial, etc.
            $table->enum('status', ['scheduled', 'taxiing_departure', 'in_flight', 'taxiing_arrival', 'completed', 'cancelled']);
            $table->decimal('distance_nm', 8, 2); // Distance in nautical miles
            $table->integer('flight_time_minutes'); // Total flight time including taxi
            $table->integer('cruise_time_minutes'); // Pure flight time without taxi
            $table->timestamp('scheduled_departure');
            $table->timestamp('actual_departure')->nullable();
            $table->timestamp('takeoff_time')->nullable();
            $table->timestamp('landing_time')->nullable();
            $table->timestamp('arrival_time')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['aircraft_id', 'status']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aircraft_flights');
    }
};
