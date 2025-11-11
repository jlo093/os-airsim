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
        Schema::create('seat_types', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., 'Economy Non-Recline', 'Business Lie-Flat', 'First Suite'
            $table->string('class'); // 'economy', 'premium_economy', 'business', 'first'
            $table->string('description')->nullable();
            $table->decimal('space_factor', 3, 2); // Space multiplier (1.0 = base economy, 2.5 = business, etc.)
            $table->decimal('price_multiplier', 4, 2)->default(1.00); // Revenue multiplier vs economy
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->unique(['name', 'class']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seat_types');
    }
};
