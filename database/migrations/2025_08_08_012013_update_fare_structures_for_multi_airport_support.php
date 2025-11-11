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
        Schema::table('fare_structures', function (Blueprint $table) {
            // Drop the unique constraint that prevents multiple fare structures per route
            $table->dropUnique('unique_company_route_fare');
            
            // Make origin and destination airport nullable (will be deprecated in favor of pivot tables)
            $table->foreignId('origin_airport_id')->nullable()->change();
            $table->foreignId('destination_airport_id')->nullable()->change();
            
            // Add new fields for enhanced functionality
            $table->enum('route_type', ['point_to_point', 'multi_city', 'circular'])->default('point_to_point');
            $table->boolean('allows_stopovers')->default(false);
            $table->integer('max_stopovers')->nullable();
            $table->json('route_restrictions')->nullable(); // Additional routing restrictions
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fare_structures', function (Blueprint $table) {
            // Restore the unique constraint
            $table->unique(['company_id', 'origin_airport_id', 'destination_airport_id'], 'unique_company_route_fare');
            
            // Make origin and destination airport non-nullable again
            $table->foreignId('origin_airport_id')->nullable(false)->change();
            $table->foreignId('destination_airport_id')->nullable(false)->change();
            
            // Remove new fields
            $table->dropColumn(['route_type', 'allows_stopovers', 'max_stopovers', 'route_restrictions']);
        });
    }
};
