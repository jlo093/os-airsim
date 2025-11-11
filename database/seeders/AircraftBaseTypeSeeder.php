<?php

namespace Database\Seeders;

use App\Models\AircraftBaseType;
use App\Models\AircraftManufacturer;
use Illuminate\Database\Seeder;

class AircraftBaseTypeSeeder extends Seeder
{
    public function run(): void
    {
        $aircraftTypes = [
            // Boeing Aircraft
            [
                'manufacturer' => 'Boeing',
                'iata_code' => 'B738',
                'icao_code' => 'B738',
                'model_name' => '737-800',
                'passenger_capacity' => 189,
                'fuel_consumption_per_hour' => 2500.00,
                'range_nm' => 3115.00,
                'list_price' => 106000000.00,
                'construction_start_year' => 1996,
                'construction_end_year' => null, // Still in production
            ],
            [
                'manufacturer' => 'Boeing',
                'iata_code' => 'B739',
                'icao_code' => 'B739',
                'model_name' => '737-900',
                'passenger_capacity' => 220,
                'fuel_consumption_per_hour' => 2600.00,
                'range_nm' => 2965.00,
                'list_price' => 112000000.00,
                'construction_start_year' => 2000,
                'construction_end_year' => null,
            ],
            [
                'manufacturer' => 'Boeing',
                'iata_code' => 'B77W',
                'icao_code' => 'B77W',
                'model_name' => '777-300ER',
                'passenger_capacity' => 396,
                'fuel_consumption_per_hour' => 9600.00,
                'range_nm' => 7370.00,
                'list_price' => 375000000.00,
                'construction_start_year' => 2003,
                'construction_end_year' => null,
            ],
            [
                'manufacturer' => 'Boeing',
                'iata_code' => 'B788',
                'icao_code' => 'B788',
                'model_name' => '787-8 Dreamliner',
                'passenger_capacity' => 242,
                'fuel_consumption_per_hour' => 6800.00,
                'range_nm' => 7305.00,
                'list_price' => 248000000.00,
                'construction_start_year' => 2007,
                'construction_end_year' => null,
            ],

            // Airbus Aircraft
            [
                'manufacturer' => 'Airbus',
                'iata_code' => 'A320',
                'icao_code' => 'A320',
                'model_name' => 'A320',
                'passenger_capacity' => 180,
                'fuel_consumption_per_hour' => 2300.00,
                'range_nm' => 3200.00,
                'list_price' => 101000000.00,
                'construction_start_year' => 1984,
                'construction_end_year' => null,
            ],
            [
                'manufacturer' => 'Airbus',
                'iata_code' => 'A321',
                'icao_code' => 'A321',
                'model_name' => 'A321',
                'passenger_capacity' => 220,
                'fuel_consumption_per_hour' => 2500.00,
                'range_nm' => 3200.00,
                'list_price' => 129000000.00,
                'construction_start_year' => 1989,
                'construction_end_year' => null,
            ],
            [
                'manufacturer' => 'Airbus',
                'iata_code' => 'A330',
                'icao_code' => 'A333',
                'model_name' => 'A330-300',
                'passenger_capacity' => 335,
                'fuel_consumption_per_hour' => 7500.00,
                'range_nm' => 6350.00,
                'list_price' => 264000000.00,
                'construction_start_year' => 1992,
                'construction_end_year' => null,
            ],
            [
                'manufacturer' => 'Airbus',
                'iata_code' => 'A350',
                'icao_code' => 'A359',
                'model_name' => 'A350-900',
                'passenger_capacity' => 325,
                'fuel_consumption_per_hour' => 8000.00,
                'range_nm' => 8100.00,
                'list_price' => 317000000.00,
                'construction_start_year' => 2005,
                'construction_end_year' => null,
            ],
            [
                'manufacturer' => 'Airbus',
                'iata_code' => 'A380',
                'icao_code' => 'A388',
                'model_name' => 'A380-800',
                'passenger_capacity' => 853,
                'fuel_consumption_per_hour' => 12000.00,
                'range_nm' => 8000.00,
                'list_price' => 445000000.00,
                'construction_start_year' => 2005,
                'construction_end_year' => 2021, // Production ended
            ],

            // Embraer Aircraft
            [
                'manufacturer' => 'Embraer',
                'iata_code' => 'E190',
                'icao_code' => 'E190',
                'model_name' => 'E-Jet E190',
                'passenger_capacity' => 106,
                'fuel_consumption_per_hour' => 1200.00,
                'range_nm' => 2400.00,
                'list_price' => 51000000.00,
                'construction_start_year' => 2002,
                'construction_end_year' => null,
            ],
            [
                'manufacturer' => 'Embraer',
                'iata_code' => 'E295',
                'icao_code' => 'E295',
                'model_name' => 'E-Jet E2-195',
                'passenger_capacity' => 146,
                'fuel_consumption_per_hour' => 1400.00,
                'range_nm' => 2600.00,
                'list_price' => 67000000.00,
                'construction_start_year' => 2013,
                'construction_end_year' => null,
            ],

            // Bombardier Aircraft
            [
                'manufacturer' => 'Bombardier',
                'iata_code' => 'DH8D',
                'icao_code' => 'DH8D',
                'model_name' => 'Q400',
                'passenger_capacity' => 78,
                'fuel_consumption_per_hour' => 1100.00,
                'range_nm' => 1200.00,
                'list_price' => 32000000.00,
                'construction_start_year' => 1998,
                'construction_end_year' => 2022, // Production ended
            ],
        ];

        foreach ($aircraftTypes as $aircraftData) {
            $manufacturer = AircraftManufacturer::where('name', $aircraftData['manufacturer'])->first();
            
            if ($manufacturer) {
                AircraftBaseType::create([
                    'manufacturer_id' => $manufacturer->id,
                    'iata_code' => $aircraftData['iata_code'],
                    'icao_code' => $aircraftData['icao_code'],
                    'model_name' => $aircraftData['model_name'],
                    'passenger_capacity' => $aircraftData['passenger_capacity'],
                    'fuel_consumption_per_hour' => $aircraftData['fuel_consumption_per_hour'],
                    'range_nm' => $aircraftData['range_nm'],
                    'list_price' => $aircraftData['list_price'],
                    'construction_start_year' => $aircraftData['construction_start_year'],
                    'construction_end_year' => $aircraftData['construction_end_year'],
                ]);
            }
        }
    }
}