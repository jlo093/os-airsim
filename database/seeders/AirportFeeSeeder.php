<?php

namespace Database\Seeders;

use App\Models\Airport;
use App\Models\AirportFee;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AirportFeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultFees = AirportFee::getDefaultFees();
        $airportsWithoutFees = Airport::whereDoesntHave('fees')->get();
        
        $count = 0;
        foreach ($airportsWithoutFees as $airport) {
            AirportFee::create(array_merge($defaultFees, [
                'airport_id' => $airport->id,
            ]));
            $count++;
        }
        
        $this->command->info("Created default fee structures for {$count} airports.");
    }
}
