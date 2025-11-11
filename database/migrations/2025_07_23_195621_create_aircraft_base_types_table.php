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
        Schema::create('aircraft_base_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('manufacturer_id')->constrained('aircraft_manufacturers')->onDelete('cascade');
            $table->string('iata_code', 4)->unique();
            $table->string('icao_code', 4)->unique();
            $table->string('model_name');
            $table->integer('passenger_capacity');
            $table->decimal('fuel_consumption_per_hour', 8, 2);
            $table->decimal('list_price', 15, 2);
            $table->year('construction_start_year');
            $table->year('construction_end_year')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aircraft_base_types');
    }
};
