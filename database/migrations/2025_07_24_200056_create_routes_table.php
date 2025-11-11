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
        Schema::create('routes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('origin_airport_id')->constrained('airports')->onDelete('cascade');
            $table->foreignId('destination_airport_id')->constrained('airports')->onDelete('cascade');
            $table->foreignId('aircraft_id')->constrained()->onDelete('cascade');
            $table->string('flight_number', 4); // Max 4 digits (9999)
            $table->time('departure_time');
            $table->time('arrival_time');
            $table->integer('flight_duration_minutes');
            $table->decimal('distance_nm', 8, 2);
            $table->json('operating_days'); // Array of days: ['monday', 'tuesday', etc.]
            $table->date('effective_from');
            $table->date('effective_until')->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
            
            // Ensure unique flight numbers per company
            $table->unique(['company_id', 'flight_number']);
            // Index for performance
            $table->index(['company_id', 'is_active']);
            $table->index(['aircraft_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('routes');
    }
};
