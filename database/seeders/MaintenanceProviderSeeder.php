<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MaintenanceProvider;
use App\Models\Airport;

class MaintenanceProviderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default maintenance providers
        $providers = [
            [
                'name' => 'AeroTech Maintenance Services',
                'description' => 'Premium maintenance provider with facilities at major European hubs. Specializes in narrow-body aircraft maintenance.',
                'maintenance_reserve_rate_per_hour' => 45.00,
                'is_default' => true,
                'check_a_duration_hours' => 24,
                'check_b_duration_hours' => 72,
                'check_c_duration_hours' => 168,
                'check_d_duration_hours' => 336,
                'check_a_interval_hours' => 500,
                'check_b_interval_hours' => 2500,
                'check_c_interval_hours' => 6000,
                'check_d_interval_hours' => 12000,
                'hangar_airports' => [
                    ['iata_code' => 'FRA', 'checks' => ['B', 'C', 'D']],
                    ['iata_code' => 'MUC', 'checks' => ['B', 'C', 'D']],
                    ['iata_code' => 'LHR', 'checks' => ['B', 'C', 'D']],
                    ['iata_code' => 'CDG', 'checks' => ['B', 'C', 'D']],
                    ['iata_code' => 'AMS', 'checks' => ['B', 'C']],
                    ['iata_code' => 'ZRH', 'checks' => ['B', 'C']],
                ],
            ],
            [
                'name' => 'Global Aviation Maintenance',
                'description' => 'International maintenance provider with worldwide hangar network. Higher rates but extensive coverage.',
                'maintenance_reserve_rate_per_hour' => 52.00,
                'is_default' => false,
                'check_a_duration_hours' => 20,
                'check_b_duration_hours' => 68,
                'check_c_duration_hours' => 160,
                'check_d_duration_hours' => 320,
                'check_a_interval_hours' => 500,
                'check_b_interval_hours' => 2500,
                'check_c_interval_hours' => 6000,
                'check_d_interval_hours' => 12000,
                'hangar_airports' => [
                    ['iata_code' => 'FRA', 'checks' => ['B', 'C', 'D']],
                    ['iata_code' => 'MUC', 'checks' => ['B', 'C', 'D']],
                    ['iata_code' => 'LHR', 'checks' => ['B', 'C', 'D']],
                    ['iata_code' => 'CDG', 'checks' => ['B', 'C', 'D']],
                    ['iata_code' => 'AMS', 'checks' => ['B', 'C', 'D']],
                    ['iata_code' => 'ZRH', 'checks' => ['B', 'C', 'D']],
                    ['iata_code' => 'IST', 'checks' => ['B', 'C', 'D']],
                    ['iata_code' => 'DOH', 'checks' => ['B', 'C', 'D']],
                    ['iata_code' => 'DXB', 'checks' => ['B', 'C', 'D']],
                    ['iata_code' => 'SIN', 'checks' => ['B', 'C', 'D']],
                    ['iata_code' => 'HKG', 'checks' => ['B', 'C', 'D']],
                    ['iata_code' => 'NRT', 'checks' => ['B', 'C', 'D']],
                ],
            ],
            [
                'name' => 'Budget Maintenance Solutions',
                'description' => 'Cost-effective maintenance provider. Limited hangar facilities but competitive rates.',
                'maintenance_reserve_rate_per_hour' => 38.00,
                'is_default' => false,
                'check_a_duration_hours' => 28,
                'check_b_duration_hours' => 76,
                'check_c_duration_hours' => 180,
                'check_d_duration_hours' => 360,
                'check_a_interval_hours' => 500,
                'check_b_interval_hours' => 2500,
                'check_c_interval_hours' => 6000,
                'check_d_interval_hours' => 12000,
                'hangar_airports' => [
                    ['iata_code' => 'FRA', 'checks' => ['B', 'C']],
                    ['iata_code' => 'MUC', 'checks' => ['B', 'C']],
                    ['iata_code' => 'DUS', 'checks' => ['B']],
                    ['iata_code' => 'HAM', 'checks' => ['B']],
                    ['iata_code' => 'CGN', 'checks' => ['B']],
                    ['iata_code' => 'STR', 'checks' => ['B']],
                ],
            ],
            [
                'name' => 'Regional Aviation Services',
                'description' => 'Specialized in regional aircraft maintenance with competitive rates and good service.',
                'maintenance_reserve_rate_per_hour' => 42.00,
                'is_default' => false,
                'check_a_duration_hours' => 22,
                'check_b_duration_hours' => 70,
                'check_c_duration_hours' => 165,
                'check_d_duration_hours' => 330,
                'check_a_interval_hours' => 500,
                'check_b_interval_hours' => 2500,
                'check_c_interval_hours' => 6000,
                'check_d_interval_hours' => 12000,
                'hangar_airports' => [
                    ['iata_code' => 'FRA', 'checks' => ['B', 'C', 'D']],
                    ['iata_code' => 'MUC', 'checks' => ['B', 'C', 'D']],
                    ['iata_code' => 'LHR', 'checks' => ['B', 'C']],
                    ['iata_code' => 'CDG', 'checks' => ['B', 'C']],
                    ['iata_code' => 'AMS', 'checks' => ['B', 'C']],
                    ['iata_code' => 'ZRH', 'checks' => ['B', 'C']],
                    ['iata_code' => 'VIE', 'checks' => ['B', 'C']],
                    ['iata_code' => 'CPH', 'checks' => ['B', 'C']],
                    ['iata_code' => 'ARN', 'checks' => ['B']],
                    ['iata_code' => 'OSL', 'checks' => ['B']],
                ],
            ],
        ];

        foreach ($providers as $providerData) {
            $hangarAirports = $providerData['hangar_airports'];
            unset($providerData['hangar_airports']);

            $provider = MaintenanceProvider::create($providerData);

            // Attach hangar airports
            foreach ($hangarAirports as $airportData) {
                $airport = Airport::where('iata_code', $airportData['iata_code'])->first();
                if ($airport) {
                    $provider->hangarAirports()->attach($airport->id, [
                        'check_types_supported' => json_encode($airportData['checks'])
                    ]);
                }
            }
        }
    }
}
