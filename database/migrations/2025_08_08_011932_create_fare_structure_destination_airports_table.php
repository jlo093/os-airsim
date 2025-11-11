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
        Schema::create('fare_structure_destination_airports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fare_structure_id')->constrained()->onDelete('cascade');
            $table->foreignId('airport_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            
            // Ensure unique combination
            $table->unique(['fare_structure_id', 'airport_id'], 'fare_destination_unique');
            
            // Index for performance
            $table->index(['fare_structure_id']);
            $table->index(['airport_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fare_structure_destination_airports');
    }
};
