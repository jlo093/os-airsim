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
            $table->integer('minimum_runway_length_ft')->nullable()->after('mtow_tonnes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('aircraft_base_types', function (Blueprint $table) {
            $table->dropColumn('minimum_runway_length_ft');
        });
    }
};
