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
        Schema::create('runways', function (Blueprint $table) {
            $table->id();
            $table->foreignId('airport_id')->constrained()->onDelete('cascade');
            $table->string('designator'); // e.g., "07L/25R"
            $table->integer('length_ft')->nullable(); // Length in feet
            $table->integer('width_ft')->nullable(); // Width in feet
            $table->string('surface_type')->nullable(); // Asphalt, Concrete, Grass, etc.
            $table->decimal('heading_degrees', 5, 2)->nullable(); // Magnetic heading
            $table->integer('elevation_ft')->nullable(); // Runway elevation
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('runways');
    }
};
