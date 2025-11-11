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
        Schema::table('aircraft', function (Blueprint $table) {
            if (!Schema::hasColumn('aircraft', 'current_scheduled_flight_id')) {
                $table->foreignId('current_scheduled_flight_id')
                    ->nullable()
                    ->constrained('scheduled_flights')
                    ->nullOnDelete()
                    ->after('current_airport_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('aircraft', function (Blueprint $table) {
            if (Schema::hasColumn('aircraft', 'current_scheduled_flight_id')) {
                $table->dropConstrainedForeignId('current_scheduled_flight_id');
            }
        });
    }
};


