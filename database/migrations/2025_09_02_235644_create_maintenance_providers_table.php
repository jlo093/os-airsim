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
        Schema::create('maintenance_providers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('maintenance_reserve_rate_per_hour', 8, 2); // Rate per flight hour in USD
            $table->boolean('is_default')->default(false);
            $table->integer('check_a_duration_hours')->default(24); // Duration required for A-check
            $table->integer('check_b_duration_hours')->default(72); // Duration required for B-check
            $table->integer('check_c_duration_hours')->default(168); // Duration required for C-check
            $table->integer('check_d_duration_hours')->default(336); // Duration required for D-check
            $table->integer('check_a_interval_hours')->default(500); // Interval between A-checks
            $table->integer('check_b_interval_hours')->default(2500); // Interval between B-checks
            $table->integer('check_c_interval_hours')->default(6000); // Interval between C-checks
            $table->integer('check_d_interval_hours')->default(12000); // Interval between D-checks
            $table->timestamps();

            $table->unique('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_providers');
    }
};
