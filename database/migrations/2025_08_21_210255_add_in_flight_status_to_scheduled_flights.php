<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // For SQLite, we need to recreate the table with the new enum values
        // First, create a new table with the updated status enum
        Schema::create('scheduled_flights_new', function (Blueprint $table) {
            $table->id();
            $table->foreignId('route_id')->constrained()->onDelete('cascade');
            $table->foreignId('aircraft_id')->constrained()->onDelete('cascade');
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->string('flight_number');
            $table->date('flight_date');
            $table->datetime('scheduled_departure');
            $table->datetime('scheduled_arrival');
            $table->datetime('actual_departure')->nullable();
            $table->datetime('actual_arrival')->nullable();
            $table->enum('status', ['scheduled', 'delayed', 'in_flight', 'cancelled', 'completed'])->default('scheduled');
            $table->integer('delay_minutes')->default(0);
            $table->text('notes')->nullable();
            $table->integer('economy_capacity')->default(0);
            $table->integer('premium_economy_capacity')->default(0);
            $table->integer('business_capacity')->default(0);
            $table->integer('first_capacity')->default(0);
            $table->integer('economy_booked')->default(0);
            $table->integer('premium_economy_booked')->default(0);
            $table->integer('business_booked')->default(0);
            $table->integer('first_booked')->default(0);
            $table->timestamps();
            
            // Index for efficient querying
            $table->index(['aircraft_id', 'flight_date']);
            $table->index(['company_id', 'flight_date']);
            $table->index(['flight_date', 'status']);
        });

        // Copy data from old table to new table with explicit column mapping
        DB::statement("
            INSERT INTO scheduled_flights_new 
            (id, route_id, aircraft_id, company_id, flight_number, flight_date, scheduled_departure, scheduled_arrival, actual_departure, actual_arrival, status, delay_minutes, notes, economy_capacity, premium_economy_capacity, business_capacity, first_capacity, economy_booked, premium_economy_booked, business_booked, first_booked, created_at, updated_at)
            SELECT 
            id, route_id, aircraft_id, company_id, flight_number, flight_date, scheduled_departure, scheduled_arrival, actual_departure, actual_arrival, status, delay_minutes, notes, economy_capacity, premium_economy_capacity, business_capacity, first_capacity, economy_booked, premium_economy_booked, business_booked, first_booked, created_at, updated_at
            FROM scheduled_flights
        ");

        // Drop old table and rename new one
        Schema::dropIfExists('scheduled_flights');
        Schema::rename('scheduled_flights_new', 'scheduled_flights');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Create table with original status enum values
        Schema::create('scheduled_flights_old', function (Blueprint $table) {
            $table->id();
            $table->foreignId('route_id')->constrained()->onDelete('cascade');
            $table->foreignId('aircraft_id')->constrained()->onDelete('cascade');
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->string('flight_number');
            $table->date('flight_date');
            $table->datetime('scheduled_departure');
            $table->datetime('scheduled_arrival');
            $table->datetime('actual_departure')->nullable();
            $table->datetime('actual_arrival')->nullable();
            $table->enum('status', ['scheduled', 'delayed', 'cancelled', 'completed'])->default('scheduled');
            $table->integer('delay_minutes')->default(0);
            $table->text('notes')->nullable();
            $table->integer('economy_capacity')->default(0);
            $table->integer('premium_economy_capacity')->default(0);
            $table->integer('business_capacity')->default(0);
            $table->integer('first_capacity')->default(0);
            $table->integer('economy_booked')->default(0);
            $table->integer('premium_economy_booked')->default(0);
            $table->integer('business_booked')->default(0);
            $table->integer('first_booked')->default(0);
            $table->timestamps();
            
            // Index for efficient querying
            $table->index(['aircraft_id', 'flight_date']);
            $table->index(['company_id', 'flight_date']);
            $table->index(['flight_date', 'status']);
        });

        // Copy data, converting 'in_flight' back to 'scheduled'
        DB::statement("INSERT INTO scheduled_flights_old SELECT id, route_id, aircraft_id, company_id, flight_number, flight_date, scheduled_departure, scheduled_arrival, actual_departure, actual_arrival, CASE WHEN status = 'in_flight' THEN 'scheduled' ELSE status END, delay_minutes, notes, economy_capacity, premium_economy_capacity, business_capacity, first_capacity, economy_booked, premium_economy_booked, business_booked, first_booked, created_at, updated_at FROM scheduled_flights");

        // Drop current table and rename old one
        Schema::dropIfExists('scheduled_flights');
        Schema::rename('scheduled_flights_old', 'scheduled_flights');
    }
};
