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
        Schema::table('seat_types', function (Blueprint $table) {
            $table->json('comfort_ratings')->nullable()->after('price_multiplier')
                ->comment('Comfort ratings for different fare classes and distances: {economy: {short: 1-10, medium: 1-10, long: 1-10}, ...}');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('seat_types', function (Blueprint $table) {
            $table->dropColumn('comfort_ratings');
        });
    }
};
