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
        Schema::table('seat_map_configurations', function (Blueprint $table) {
            $table->decimal('unit_cost', 10, 2)->default(0)->after('seat_count')
                ->comment('Cost per individual seat in this configuration');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('seat_map_configurations', function (Blueprint $table) {
            $table->dropColumn('unit_cost');
        });
    }
};
