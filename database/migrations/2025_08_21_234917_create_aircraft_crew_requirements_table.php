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
        Schema::create('aircraft_crew_requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aircraft_base_type_id')->constrained()->onDelete('cascade');
            $table->integer('captains_required')->default(1);
            $table->integer('first_officers_required')->default(1);
            $table->integer('flight_attendants_required');
            $table->timestamps();
            
            $table->unique('aircraft_base_type_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aircraft_crew_requirements');
    }
};
