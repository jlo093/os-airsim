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
            $table->decimal('range_nm', 8, 2)->after('fuel_consumption_per_hour')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('aircraft_base_types', function (Blueprint $table) {
            $table->dropColumn('range_nm');
        });
    }
};