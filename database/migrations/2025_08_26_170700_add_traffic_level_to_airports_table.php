<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('airports', function (Blueprint $table) {
            $table->unsignedTinyInteger('traffic_level')->nullable()->after('elevation_ft');
        });

        // Optional backfill for common airports; full coverage handled by seeders
        $levels = [
            // US
            'JFK' => 9, 'LAX' => 9, 'ORD' => 9, 'MIA' => 8, 'DFW' => 9, 'SFO' => 9, 'DEN' => 9, 'SEA' => 8, 'LAS' => 8, 'BOS' => 7,
            // UK/DE/FR hubs
            'LHR' => 9, 'LGW' => 8, 'MAN' => 7, 'STN' => 7, 'EDI' => 6, 'BHX' => 6,
            'FRA' => 9, 'MUC' => 8, 'BER' => 7, 'DUS' => 7, 'HAM' => 6, 'CGN' => 6,
            'CDG' => 9, 'ORY' => 8, 'NCE' => 7, 'LYS' => 6, 'MRS' => 6,
        ];

        foreach ($levels as $iata => $level) {
            DB::table('airports')->where('iata_code', $iata)->update(['traffic_level' => $level]);
        }
    }

    public function down(): void
    {
        Schema::table('airports', function (Blueprint $table) {
            $table->dropColumn('traffic_level');
        });
    }
};


