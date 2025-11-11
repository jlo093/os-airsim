<?php

namespace Database\Seeders;

use App\Models\AircraftBaseType;
use App\Models\AircraftCrewRequirement;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AircraftCrewRequirementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define crew requirements by aircraft type
        $crewRequirements = [
            // Boeing aircraft
            'B738' => ['captains' => 1, 'first_officers' => 1, 'flight_attendants' => 4],
            'B739' => ['captains' => 1, 'first_officers' => 1, 'flight_attendants' => 4],
            'B77W' => ['captains' => 1, 'first_officers' => 1, 'flight_attendants' => 10],
            'B788' => ['captains' => 1, 'first_officers' => 1, 'flight_attendants' => 8],
            'B789' => ['captains' => 1, 'first_officers' => 1, 'flight_attendants' => 9],
            
            // Airbus aircraft
            'A320' => ['captains' => 1, 'first_officers' => 1, 'flight_attendants' => 4],
            'A321' => ['captains' => 1, 'first_officers' => 1, 'flight_attendants' => 5],
            'A330' => ['captains' => 1, 'first_officers' => 1, 'flight_attendants' => 8],
            'A350' => ['captains' => 1, 'first_officers' => 1, 'flight_attendants' => 9],
            'A359' => ['captains' => 1, 'first_officers' => 1, 'flight_attendants' => 10],
            'A380' => ['captains' => 1, 'first_officers' => 1, 'flight_attendants' => 16], // Very large aircraft
            
            // Regional aircraft
            'AT72' => ['captains' => 1, 'first_officers' => 1, 'flight_attendants' => 2],
            'E190' => ['captains' => 1, 'first_officers' => 1, 'flight_attendants' => 3],
            'E295' => ['captains' => 1, 'first_officers' => 1, 'flight_attendants' => 3], // E195-E2
            'CRJ9' => ['captains' => 1, 'first_officers' => 1, 'flight_attendants' => 2],
            'DH8D' => ['captains' => 1, 'first_officers' => 1, 'flight_attendants' => 2], // Q400
            
            // Small aircraft
            'BN2P' => ['captains' => 1, 'first_officers' => 0, 'flight_attendants' => 0], // Islander (small aircraft, single pilot)
            'PC12' => ['captains' => 1, 'first_officers' => 0, 'flight_attendants' => 0], // PC-12 NGX (single pilot)
            'DHC6' => ['captains' => 1, 'first_officers' => 1, 'flight_attendants' => 0], // Twin Otter (twin pilot, no FA)
        ];

        foreach ($crewRequirements as $iataCode => $requirements) {
            $aircraftType = AircraftBaseType::where('iata_code', $iataCode)->first();
            
            if ($aircraftType) {
                AircraftCrewRequirement::updateOrCreate(
                    ['aircraft_base_type_id' => $aircraftType->id],
                    [
                        'captains_required' => $requirements['captains'],
                        'first_officers_required' => $requirements['first_officers'],
                        'flight_attendants_required' => $requirements['flight_attendants'],
                    ]
                );
                
                echo "Set crew requirements for {$aircraftType->full_name} ({$iataCode}): ";
                echo "{$requirements['captains']} captain(s), {$requirements['first_officers']} FO(s), {$requirements['flight_attendants']} FA(s)\n";
            }
        }
    }
}
