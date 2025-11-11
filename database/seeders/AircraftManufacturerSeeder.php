<?php

namespace Database\Seeders;

use App\Models\AircraftManufacturer;
use App\Models\Airport;
use Illuminate\Database\Seeder;

class AircraftManufacturerSeeder extends Seeder
{
    public function run(): void
    {
        $manufacturers = [
            [
                'name' => 'Boeing',
                'country_code' => 'US',
                'headquarters_iata' => 'SEA', // Seattle
            ],
            [
                'name' => 'Airbus',
                'country_code' => 'FR',
                'headquarters_iata' => 'TLS', // Toulouse - need to add this airport
            ],
            [
                'name' => 'Embraer',
                'country_code' => 'BR',
                'headquarters_iata' => 'GRU', // São Paulo - need to add this airport
            ],
            [
                'name' => 'Bombardier',
                'country_code' => 'CA',
                'headquarters_iata' => 'YYZ', // Toronto
            ],
        ];

        // First, let's add the missing airports
        $missingAirports = [
            ['name' => 'Toulouse-Blagnac Airport', 'iata_code' => 'TLS', 'icao_code' => 'LFBO', 'city' => 'Toulouse', 'country_code' => 'FR', 'latitude' => 43.6294, 'longitude' => 1.3636],
            ['name' => 'São Paulo/Guarulhos International Airport', 'iata_code' => 'GRU', 'icao_code' => 'SBGR', 'city' => 'São Paulo', 'country_code' => 'BR', 'latitude' => -23.4356, 'longitude' => -46.4731],
            ['name' => 'Seattle-Tacoma International Airport', 'iata_code' => 'SEA', 'icao_code' => 'KSEA', 'city' => 'Seattle', 'country_code' => 'US', 'latitude' => 47.4502, 'longitude' => -122.3088],
        ];

        foreach ($missingAirports as $airportData) {
            $country = \App\Models\Country::where('iso_code', $airportData['country_code'])->first();
            if ($country) {
                \App\Models\Airport::firstOrCreate(
                    ['iata_code' => $airportData['iata_code']],
                    [
                        'name' => $airportData['name'],
                        'icao_code' => $airportData['icao_code'],
                        'city' => $airportData['city'],
                        'country_id' => $country->id,
                        'latitude' => $airportData['latitude'],
                        'longitude' => $airportData['longitude'],
                    ]
                );
            }
        }

        foreach ($manufacturers as $manufacturerData) {
            $airport = Airport::where('iata_code', $manufacturerData['headquarters_iata'])->first();
            
            if ($airport) {
                AircraftManufacturer::create([
                    'name' => $manufacturerData['name'],
                    'country_code' => $manufacturerData['country_code'],
                    'headquarters_airport_id' => $airport->id,
                ]);
            }
        }
    }
}