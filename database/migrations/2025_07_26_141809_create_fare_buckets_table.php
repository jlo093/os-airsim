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
        Schema::create('fare_buckets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fare_structure_id')->constrained()->onDelete('cascade');
            $table->char('bucket_code', 1); // Single letter: Y, C, F, W, etc.
            $table->enum('seat_class', ['economy', 'premium_economy', 'business', 'first']);
            $table->enum('fare_type', ['discounted', 'standard', 'flex']); // Fare flexibility
            $table->decimal('price_usd', 10, 2); // Price in USD
            $table->integer('availability'); // Number of seats available at this fare
            $table->integer('priority')->default(1); // Booking priority (1 = highest)
            $table->boolean('is_active')->default(true);
            $table->json('restrictions')->nullable(); // JSON for additional restrictions
            $table->text('description')->nullable();
            $table->timestamps();
            
            // Ensure unique bucket code per fare structure
            $table->unique(['fare_structure_id', 'bucket_code']);
            
            // Indexes for performance
            $table->index(['fare_structure_id', 'seat_class']);
            $table->index(['fare_structure_id', 'is_active', 'priority']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fare_buckets');
    }
};
