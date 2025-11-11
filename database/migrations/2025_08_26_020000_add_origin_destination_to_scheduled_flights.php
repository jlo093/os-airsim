<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add new columns without recreating the table
        Schema::table('scheduled_flights', function (Blueprint $table) {
            $table->foreignId('origin_airport_id')
                ->nullable()
                ->after('company_id')
                ->constrained('airports')
                ->cascadeOnDelete();
            $table->foreignId('destination_airport_id')
                ->nullable()
                ->after('origin_airport_id')
                ->constrained('airports')
                ->cascadeOnDelete();
        });

        // Backfill from routes if available
        DB::statement('UPDATE scheduled_flights SET origin_airport_id = (
            SELECT origin_airport_id FROM routes WHERE routes.id = scheduled_flights.route_id
        ) WHERE origin_airport_id IS NULL');

        DB::statement('UPDATE scheduled_flights SET destination_airport_id = (
            SELECT destination_airport_id FROM routes WHERE routes.id = scheduled_flights.route_id
        ) WHERE destination_airport_id IS NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('scheduled_flights', function (Blueprint $table) {
            $table->dropConstrainedForeignId('origin_airport_id');
            $table->dropConstrainedForeignId('destination_airport_id');
        });
    }
};


