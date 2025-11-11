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
            $table->decimal('mtow_tonnes', 8, 2)->default(50)->after('range_nm');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('aircraft_base_types', function (Blueprint $table) {
            $table->dropColumn('mtow_tonnes');
        });
    }
};
