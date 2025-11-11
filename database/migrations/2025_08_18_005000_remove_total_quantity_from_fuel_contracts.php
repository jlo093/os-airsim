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
        Schema::table('fuel_contracts', function (Blueprint $table) {
            if (Schema::hasColumn('fuel_contracts', 'total_quantity_tonnes')) {
                $table->dropColumn('total_quantity_tonnes');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fuel_contracts', function (Blueprint $table) {
            $table->decimal('total_quantity_tonnes', 10, 2)->after('price_per_ton');
        });
    }
};
