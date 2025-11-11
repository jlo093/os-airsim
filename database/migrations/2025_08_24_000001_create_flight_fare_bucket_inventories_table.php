<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('flight_fare_bucket_inventories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scheduled_flight_id')->constrained()->cascadeOnDelete();
            $table->foreignId('fare_bucket_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('initial_availability');
            $table->unsignedInteger('availability_remaining');
            $table->timestamps();

            $table->unique(['scheduled_flight_id', 'fare_bucket_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flight_fare_bucket_inventories');
    }
};


