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
        Schema::create('airport_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('airport_id')->constrained()->onDelete('cascade');
            $table->date('slot_date');
            $table->time('slot_time'); // 5-minute interval start time (e.g., 06:00, 06:05, 06:10)
            $table->integer('total_capacity'); // Based on active runways
            $table->integer('departures_used')->default(0);
            $table->integer('arrivals_used')->default(0);
            $table->integer('total_used')->default(0); // departures_used + arrivals_used
            $table->json('flight_assignments')->nullable(); // Track which flights are using this slot
            $table->boolean('is_restricted')->default(false); // Manual restrictions
            $table->string('restriction_reason')->nullable();
            $table->timestamps();
            
            // Ensure one slot per airport per datetime
            $table->unique(['airport_id', 'slot_date', 'slot_time'], 'airport_slot_unique');
            
            // Index for efficient queries
            $table->index(['airport_id', 'slot_date']);
            $table->index(['slot_date', 'slot_time']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('airport_slots');
    }
};
