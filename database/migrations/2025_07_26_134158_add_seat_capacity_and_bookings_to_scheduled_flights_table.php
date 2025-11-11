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
        Schema::table('scheduled_flights', function (Blueprint $table) {
            // Seat capacity columns (total seats available per class)
            $table->integer('economy_capacity')->default(0)->after('actual_arrival');
            $table->integer('premium_economy_capacity')->default(0)->after('economy_capacity');
            $table->integer('business_capacity')->default(0)->after('premium_economy_capacity');
            $table->integer('first_capacity')->default(0)->after('business_capacity');
            
            // Seats booked columns (number of passengers booked per class)
            $table->integer('economy_booked')->default(0)->after('first_capacity');
            $table->integer('premium_economy_booked')->default(0)->after('economy_booked');
            $table->integer('business_booked')->default(0)->after('premium_economy_booked');
            $table->integer('first_booked')->default(0)->after('business_booked');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('scheduled_flights', function (Blueprint $table) {
            $table->dropColumn([
                'economy_capacity', 'premium_economy_capacity', 'business_capacity', 'first_capacity',
                'economy_booked', 'premium_economy_booked', 'business_booked', 'first_booked'
            ]);
        });
    }
};
