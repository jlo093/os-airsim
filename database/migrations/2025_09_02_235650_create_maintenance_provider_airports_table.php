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
        Schema::create('maintenance_provider_airports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maintenance_provider_id')->constrained()->onDelete('cascade');
            $table->foreignId('airport_id')->constrained()->onDelete('cascade');
            $table->json('check_types_supported'); // Array of check types: ['B', 'C', 'D']
            $table->timestamps();

            $table->unique(['maintenance_provider_id', 'airport_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_provider_airports');
    }
};
