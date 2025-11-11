<?php

namespace Database\Seeders;

use App\Models\AircraftBaseType;
use App\Models\AircraftManufacturer;
use Illuminate\Database\Seeder;

class SmallRegionalAircraftSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure manufacturers exist with a valid headquarters airport id
        $manufacturers = [
            ['name' => 'Britten-Norman', 'country_code' => 'GB', 'preferred_hq_iata' => 'LCY'],
            ['name' => 'LET Aircraft Industries', 'country_code' => 'CZ', 'preferred_hq_iata' => 'PRG'],
            ['name' => 'Pilatus Aircraft', 'country_code' => 'CH', 'preferred_hq_iata' => 'ZUR'],
            ['name' => 'De Havilland Canada', 'country_code' => 'CA', 'preferred_hq_iata' => 'YYZ'],
        ];

        foreach ($manufacturers as $m) {
            // Try preferred HQ airport by IATA
            $hqAirport = \App\Models\Airport::where('iata_code', $m['preferred_hq_iata'])->first();

            // Fallback: any airport in the same country
            if (!$hqAirport) {
                $hqAirport = \App\Models\Airport::whereHas('country', function ($q) use ($m) {
                    $q->where('iso_code', $m['country_code']);
                })->first();
            }

            // If still missing, skip to avoid NOT NULL violation
            if (!$hqAirport) {
                continue;
            }

            AircraftManufacturer::updateOrCreate(
                ['name' => $m['name']],
                [
                    'country_code' => $m['country_code'],
                    'headquarters_airport_id' => $hqAirport->id,
                ]
            );
        }

        $models = [
            [
                'manufacturer' => 'Britten-Norman',
                'iata_code' => 'BN2P',
                'icao_code' => 'BN2P',
                'model_name' => 'BN-2 Islander',
                'passenger_capacity' => 9,
                'fuel_consumption_per_hour' => 220.00, // kg/h approx for twin piston/turboprop variants
                'range_nm' => 650.00,
                'list_price' => 2000000.00,
                'construction_start_year' => 1965,
                'construction_end_year' => null, // Still produced in updated forms
            ],
            [
                'manufacturer' => 'LET Aircraft Industries',
                'iata_code' => 'L410',
                'icao_code' => 'L410',
                'model_name' => 'Let L-410 Turbolet',
                'passenger_capacity' => 19,
                'fuel_consumption_per_hour' => 350.00,
                'range_nm' => 810.00,
                'list_price' => 6000000.00,
                'construction_start_year' => 1969,
                'construction_end_year' => null,
            ],
            [
                'manufacturer' => 'Pilatus Aircraft',
                'iata_code' => 'PC12',
                'icao_code' => 'PC12',
                'model_name' => 'PC-12 NGX',
                'passenger_capacity' => 9,
                'fuel_consumption_per_hour' => 270.00,
                'range_nm' => 1800.00,
                'list_price' => 5300000.00,
                'construction_start_year' => 1994,
                'construction_end_year' => null,
            ],
            [
                'manufacturer' => 'De Havilland Canada',
                'iata_code' => 'DHC6',
                'icao_code' => 'DHC6',
                'model_name' => 'DHC-6 Twin Otter Series 400',
                'passenger_capacity' => 19,
                'fuel_consumption_per_hour' => 360.00,
                'range_nm' => 775.00,
                'list_price' => 7000000.00,
                'construction_start_year' => 1965,
                'construction_end_year' => null,
            ],
        ];

        foreach ($models as $data) {
            $manufacturer = AircraftManufacturer::where('name', $data['manufacturer'])->first();
            if (!$manufacturer) {
                continue;
            }

            AircraftBaseType::firstOrCreate(
                [
                    'manufacturer_id' => $manufacturer->id,
                    'iata_code' => $data['iata_code'],
                ],
                [
                    'icao_code' => $data['icao_code'],
                    'model_name' => $data['model_name'],
                    'passenger_capacity' => $data['passenger_capacity'],
                    'fuel_consumption_per_hour' => $data['fuel_consumption_per_hour'],
                    'range_nm' => $data['range_nm'],
                    'list_price' => $data['list_price'],
                    'construction_start_year' => $data['construction_start_year'],
                    'construction_end_year' => $data['construction_end_year'],
                ]
            );
        }
    }
}


