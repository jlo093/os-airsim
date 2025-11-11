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
            $table->foreignId('seat_map_id')->nullable()->constrained()->onDelete('set null');
            $table->index('seat_map_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('aircraft', function (Blueprint $table) {
            $table->dropForeign(['seat_map_id']);
            $table->dropIndex(['seat_map_id']);
            $table->dropColumn('seat_map_id');
        });
    }
};
