<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // Added missing import for DB facade

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->string('iata_code', 2)->nullable()->after('name');
        });

        // Populate existing companies with a temporary IATA code
        DB::table('companies')->update(['iata_code' => 'XX']);

        // Make the column not nullable and add unique constraint
        Schema::table('companies', function (Blueprint $table) {
            $table->string('iata_code', 2)->nullable(false)->change();
            $table->unique('iata_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropUnique(['iata_code']);
            $table->dropColumn('iata_code');
        });
    }
};
