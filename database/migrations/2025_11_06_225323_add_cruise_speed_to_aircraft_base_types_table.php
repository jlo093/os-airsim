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
        Schema::table('aircraft_base_types', function (Blueprint $table) {
            $table->integer('cruise_speed_kts')->default(500)->after('minimum_runway_length_ft');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('aircraft_base_types', function (Blueprint $table) {
            $table->dropColumn('cruise_speed_kts');
        });
    }
};
