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
        Schema::create('seat_map_configurations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seat_map_id')->constrained()->onDelete('cascade');
            $table->foreignId('seat_type_id')->constrained()->onDelete('cascade');
            $table->integer('seat_count'); // Number of seats of this type
            $table->timestamps();
            
            $table->unique(['seat_map_id', 'seat_type_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seat_map_configurations');
    }
};
