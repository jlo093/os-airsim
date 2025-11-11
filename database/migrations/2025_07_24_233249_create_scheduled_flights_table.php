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
        Schema::create('scheduled_flights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('route_id')->constrained()->onDelete('cascade');
            $table->foreignId('aircraft_id')->constrained()->onDelete('cascade');
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->string('flight_number');
            $table->date('flight_date');
            $table->datetime('scheduled_departure');
            $table->datetime('scheduled_arrival');
            $table->enum('status', ['scheduled', 'delayed', 'cancelled', 'completed'])->default('scheduled');
            $table->integer('delay_minutes')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
            
            // Index for efficient querying
            $table->index(['aircraft_id', 'flight_date']);
            $table->index(['company_id', 'flight_date']);
            $table->index(['flight_date', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scheduled_flights');
    }
};
