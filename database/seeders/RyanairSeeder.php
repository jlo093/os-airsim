<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use App\Models\Airport;
use App\Models\Aircraft;
use App\Models\AircraftBaseType;
use App\Models\Route;
use App\Models\SeatMap;
use App\Models\SeatMapConfiguration;
use App\Models\SeatType;
use Illuminate\Database\Seeder;

class RyanairSeeder extends Seeder
{
    public function run(): void
    {
        // Create Ryanair user account
        $ryanairUser = User::create([
            'name' => 'Ryanair Management',
            'email' => 'management@ryanair.com',
            'password' => bcrypt('password123'),
        ]);

        // Get Dublin Airport as home base
        $dublinAirport = Airport::where('iata_code', 'DUB')->first();
        if (!$dublinAirport) {
            throw new \Exception('Dublin Airport (DUB) not found. Please run AirportSeeder first.');
        }

        // Create Ryanair company
        $ryanair = Company::create([
            'name' => 'Ryanair',
            'iata_code' => 'FR',
            'user_id' => $ryanairUser->id,
            'home_airport_id' => $dublinAirport->id,
            'capital' => 50000000.00, // €50 million starting capital
            'balance' => 50000000.00,
        ]);

        // Get aircraft base types that Ryanair uses
        $boeing737_800 = AircraftBaseType::where('iata_code', 'B738')->first();
        $boeing737_max = AircraftBaseType::where('iata_code', 'B739')->first(); // Using B739 as closest to MAX

        if (!$boeing737_800 || !$boeing737_max) {
            throw new \Exception('Required aircraft types (B738, B739) not found. Please run AircraftBaseTypeSeeder first.');
        }

        // Create all-economy seat maps for Ryanair aircraft
        $this->createRyanairSeatMaps($boeing737_800, $boeing737_max);

        // Create Ryanair's aircraft fleet
        $this->createRyanairFleet($ryanair, $boeing737_800, $boeing737_max, $dublinAirport);

        // Create Ryanair's route network
        $this->createRyanairRoutes($ryanair);
    }

    private function createRyanairSeatMaps($boeing737_800, $boeing737_max): void
    {
        $economySeatType = SeatType::where('class', 'economy')->first();
        
        if (!$economySeatType) {
            throw new \Exception('Economy seat type not found. Please run SeatTypeSeeder first.');
        }

        // Create seat map for Boeing 737-800 (Ryanair configuration: 189 seats)
        $seatMap737_800 = SeatMap::create([
            'aircraft_base_type_id' => $boeing737_800->id,
            'name' => 'Ryanair 737-800 All Economy',
            'description' => 'Ryanair standard all-economy configuration for Boeing 737-800',
            'is_default' => true,
            'is_active' => true,
        ]);

        SeatMapConfiguration::create([
            'seat_map_id' => $seatMap737_800->id,
            'seat_type_id' => $economySeatType->id,
            'seat_count' => 189,
        ]);

        // Create seat map for Boeing 737 MAX 8200 (Ryanair configuration: 197 seats)
        $seatMapMax = SeatMap::create([
            'aircraft_base_type_id' => $boeing737_max->id,
            'name' => 'Ryanair 737 MAX All Economy',
            'description' => 'Ryanair high-density all-economy configuration for Boeing 737 MAX',
            'is_default' => true,
            'is_active' => true,
        ]);

        SeatMapConfiguration::create([
            'seat_map_id' => $seatMapMax->id,
            'seat_type_id' => $economySeatType->id,
            'seat_count' => 197,
        ]);
    }

    private function createRyanairFleet($ryanair, $boeing737_800, $boeing737_max, $baseAirport): void
    {
        $seatMap737_800 = SeatMap::where('aircraft_base_type_id', $boeing737_800->id)
            ->where('name', 'LIKE', '%Ryanair%')
            ->first();
        
        $seatMapMax = SeatMap::where('aircraft_base_type_id', $boeing737_max->id)
            ->where('name', 'LIKE', '%Ryanair%')
            ->first();

        // Create Boeing 737-800 fleet (representing a portion of their 410 aircraft)
        $boeing737Registrations = [
            'EI-DCL', 'EI-DCM', 'EI-DCN', 'EI-DCP', 'EI-DCR', 'EI-DCS', 'EI-DCT', 'EI-DCU',
            'EI-DCV', 'EI-DCW', 'EI-DCX', 'EI-DCY', 'EI-DCZ', 'EI-DDA', 'EI-DDB', 'EI-DDC',
            'EI-DDD', 'EI-DDE', 'EI-DDF', 'EI-DDG', 'EI-DDH', 'EI-DDI', 'EI-DDJ', 'EI-DDK',
            'EI-DWA', 'EI-DWB', 'EI-DWC', 'EI-DWD', 'EI-DWE', 'EI-DWF', 'EI-DWG', 'EI-DWH',
            'EI-DWI', 'EI-DWJ', 'EI-DWK', 'EI-DWL', 'EI-DWM', 'EI-DWN', 'EI-DWO', 'EI-DWP',
        ];

        foreach ($boeing737Registrations as $registration) {
            Aircraft::create([
                'company_id' => $ryanair->id,
                'base_type_id' => $boeing737_800->id,
                'registration' => $registration,
                'purchase_price' => 89000000.00, // Slightly below list price
                'current_airport_id' => $baseAirport->id,
                'status' => 'on_ground',
                'for_sale' => false,
                'ownership_type' => 'purchased',
                'seat_map_id' => $seatMap737_800->id,
            ]);
        }

        // Create Boeing 737 MAX 8200 fleet (representing a portion of their 157 aircraft)
        $boeingMaxRegistrations = [
            'EI-IGH', 'EI-IGI', 'EI-IGJ', 'EI-IGK', 'EI-IGL', 'EI-IGM', 'EI-IGN', 'EI-IGO',
            'EI-IGP', 'EI-IGQ', 'EI-IGR', 'EI-IGS', 'EI-IGT', 'EI-IGU', 'EI-IGV', 'EI-IGW',
            'EI-IGX', 'EI-IGY', 'EI-IGZ', 'EI-IHA', 'EI-IHB', 'EI-IHC', 'EI-IHD', 'EI-IHE',
        ];

        foreach ($boeingMaxRegistrations as $registration) {
            Aircraft::create([
                'company_id' => $ryanair->id,
                'base_type_id' => $boeing737_max->id,
                'registration' => $registration,
                'purchase_price' => 95000000.00, // Slightly below list price
                'current_airport_id' => $baseAirport->id,
                'status' => 'on_ground',
                'for_sale' => false,
                'ownership_type' => 'purchased',
                'seat_map_id' => $seatMapMax->id,
            ]);
        }
    }

    private function createRyanairRoutes($ryanair): void
    {
        // Get key airports for Ryanair's route network
        $airports = [
            'DUB' => Airport::where('iata_code', 'DUB')->first(),
            'STN' => Airport::where('iata_code', 'STN')->first(),
            'BGY' => Airport::where('iata_code', 'BGY')->first(),
            'FCO' => Airport::where('iata_code', 'FCO')->first(),
            'BCN' => Airport::where('iata_code', 'BCN')->first(),
            'MAD' => Airport::where('iata_code', 'MAD')->first(),
            'BER' => Airport::where('iata_code', 'BER')->first(),
            'MAN' => Airport::where('iata_code', 'MAN')->first(),
            'EDI' => Airport::where('iata_code', 'EDI')->first(),
            'AGP' => Airport::where('iata_code', 'AGP')->first(),
            'LIS' => Airport::where('iata_code', 'LIS')->first(),
            'CGN' => Airport::where('iata_code', 'CGN')->first(),
        ];

        // Filter out null airports
        $airports = array_filter($airports);
        
        if (empty($airports)) {
            throw new \Exception('Required airports not found. Please run AirportSeeder first.');
        }

        // Get all available aircraft for route assignment
        $aircraftCollection = Aircraft::where('company_id', $ryanair->id)->get();
        
        if ($aircraftCollection->isEmpty()) {
            throw new \Exception('No aircraft available for route assignment.');
        }

        // Define round-trip route pairs with logical scheduling
        $routePairs = [
            [
                'outbound' => ['origin' => 'DUB', 'destination' => 'STN', 'departure' => '06:00', 'arrival' => '07:20', 'duration' => 80, 'distance' => 280],
                'return' => ['origin' => 'STN', 'destination' => 'DUB', 'departure' => '08:00', 'arrival' => '09:20', 'duration' => 80, 'distance' => 280],
                'flight_numbers' => ['104', '105']
            ],
            [
                'outbound' => ['origin' => 'DUB', 'destination' => 'MAN', 'departure' => '09:45', 'arrival' => '10:55', 'duration' => 70, 'distance' => 260],
                'return' => ['origin' => 'MAN', 'destination' => 'DUB', 'departure' => '11:30', 'arrival' => '12:40', 'duration' => 70, 'distance' => 260],
                'flight_numbers' => ['112', '113']
            ],
            [
                'outbound' => ['origin' => 'DUB', 'destination' => 'BCN', 'departure' => '13:15', 'arrival' => '16:45', 'duration' => 150, 'distance' => 950],
                'return' => ['origin' => 'BCN', 'destination' => 'DUB', 'departure' => '17:30', 'arrival' => '19:00', 'duration' => 150, 'distance' => 950],
                'flight_numbers' => ['130', '131']
            ],
            [
                'outbound' => ['origin' => 'STN', 'destination' => 'MAD', 'departure' => '07:00', 'arrival' => '09:55', 'duration' => 115, 'distance' => 720],
                'return' => ['origin' => 'MAD', 'destination' => 'STN', 'departure' => '10:40', 'arrival' => '12:35', 'duration' => 115, 'distance' => 720],
                'flight_numbers' => ['212', '213']
            ],
            [
                'outbound' => ['origin' => 'STN', 'destination' => 'FCO', 'departure' => '13:20', 'arrival' => '16:50', 'duration' => 150, 'distance' => 900],
                'return' => ['origin' => 'FCO', 'destination' => 'STN', 'departure' => '17:35', 'arrival' => '19:05', 'duration' => 150, 'distance' => 900],
                'flight_numbers' => ['216', '217']
            ],
            [
                'outbound' => ['origin' => 'STN', 'destination' => 'BGY', 'departure' => '09:00', 'arrival' => '12:00', 'duration' => 120, 'distance' => 750],
                'return' => ['origin' => 'BGY', 'destination' => 'STN', 'departure' => '12:45', 'arrival' => '14:45', 'duration' => 120, 'distance' => 750],
                'flight_numbers' => ['218', '219']
            ],
            [
                'outbound' => ['origin' => 'DUB', 'destination' => 'EDI', 'departure' => '14:00', 'arrival' => '15:00', 'duration' => 60, 'distance' => 220],
                'return' => ['origin' => 'EDI', 'destination' => 'DUB', 'departure' => '15:45', 'arrival' => '16:45', 'duration' => 60, 'distance' => 220],
                'flight_numbers' => ['120', '121']
            ],
            [
                'outbound' => ['origin' => 'STN', 'destination' => 'BER', 'departure' => '15:30', 'arrival' => '18:25', 'duration' => 115, 'distance' => 650],
                'return' => ['origin' => 'BER', 'destination' => 'STN', 'departure' => '19:10', 'arrival' => '21:05', 'duration' => 115, 'distance' => 650],
                'flight_numbers' => ['230', '231']
            ],
            [
                'outbound' => ['origin' => 'DUB', 'destination' => 'AGP', 'departure' => '11:30', 'arrival' => '15:15', 'duration' => 165, 'distance' => 1100],
                'return' => ['origin' => 'AGP', 'destination' => 'DUB', 'departure' => '16:00', 'arrival' => '17:45', 'duration' => 165, 'distance' => 1100],
                'flight_numbers' => ['142', '143']
            ],
            [
                'outbound' => ['origin' => 'STN', 'destination' => 'CGN', 'departure' => '10:00', 'arrival' => '12:45', 'duration' => 105, 'distance' => 550],
                'return' => ['origin' => 'CGN', 'destination' => 'STN', 'departure' => '13:30', 'arrival' => '15:15', 'duration' => 105, 'distance' => 550],
                'flight_numbers' => ['220', '221']
            ],
            [
                'outbound' => ['origin' => 'DUB', 'destination' => 'LIS', 'departure' => '08:30', 'arrival' => '11:30', 'duration' => 120, 'distance' => 850],
                'return' => ['origin' => 'LIS', 'destination' => 'DUB', 'departure' => '12:15', 'arrival' => '15:15', 'duration' => 120, 'distance' => 850],
                'flight_numbers' => ['144', '145']
            ],
            [
                'outbound' => ['origin' => 'BGY', 'destination' => 'BCN', 'departure' => '06:45', 'arrival' => '08:30', 'duration' => 105, 'distance' => 550],
                'return' => ['origin' => 'BCN', 'destination' => 'BGY', 'departure' => '09:15', 'arrival' => '11:00', 'duration' => 105, 'distance' => 550],
                'flight_numbers' => ['304', '305']
            ],
            [
                'outbound' => ['origin' => 'BGY', 'destination' => 'MAD', 'departure' => '11:45', 'arrival' => '14:00', 'duration' => 135, 'distance' => 800],
                'return' => ['origin' => 'MAD', 'destination' => 'BGY', 'departure' => '14:45', 'arrival' => '17:00', 'duration' => 135, 'distance' => 800],
                'flight_numbers' => ['308', '309']
            ],
            [
                'outbound' => ['origin' => 'MAN', 'destination' => 'BCN', 'departure' => '08:00', 'arrival' => '11:30', 'duration' => 150, 'distance' => 850],
                'return' => ['origin' => 'BCN', 'destination' => 'MAN', 'departure' => '12:15', 'arrival' => '14:45', 'duration' => 150, 'distance' => 850],
                'flight_numbers' => ['404', '405']
            ],
            [
                'outbound' => ['origin' => 'EDI', 'destination' => 'BCN', 'departure' => '09:30', 'arrival' => '13:15', 'duration' => 165, 'distance' => 950],
                'return' => ['origin' => 'BCN', 'destination' => 'EDI', 'departure' => '14:00', 'arrival' => '16:45', 'duration' => 165, 'distance' => 950],
                'flight_numbers' => ['412', '413']
            ],
            [
                'outbound' => ['origin' => 'STN', 'destination' => 'LIS', 'departure' => '16:30', 'arrival' => '19:30', 'duration' => 120, 'distance' => 850],
                'return' => ['origin' => 'LIS', 'destination' => 'STN', 'departure' => '20:15', 'arrival' => '22:15', 'duration' => 120, 'distance' => 850],
                'flight_numbers' => ['240', '241']
            ],
            [
                'outbound' => ['origin' => 'DUB', 'destination' => 'BGY', 'departure' => '16:30', 'arrival' => '19:30', 'duration' => 120, 'distance' => 750],
                'return' => ['origin' => 'BGY', 'destination' => 'DUB', 'departure' => '20:15', 'arrival' => '22:15', 'duration' => 120, 'distance' => 750],
                'flight_numbers' => ['150', '151']
            ],
            [
                'outbound' => ['origin' => 'MAN', 'destination' => 'MAD', 'departure' => '15:00', 'arrival' => '18:00', 'duration' => 120, 'distance' => 800],
                'return' => ['origin' => 'MAD', 'destination' => 'MAN', 'departure' => '18:45', 'arrival' => '20:45', 'duration' => 120, 'distance' => 800],
                'flight_numbers' => ['408', '409']
            ],
            [
                'outbound' => ['origin' => 'BGY', 'destination' => 'BER', 'departure' => '17:30', 'arrival' => '19:15', 'duration' => 105, 'distance' => 550],
                'return' => ['origin' => 'BER', 'destination' => 'BGY', 'departure' => '20:00', 'arrival' => '21:45', 'duration' => 105, 'distance' => 550],
                'flight_numbers' => ['312', '313']
            ],
            [
                'outbound' => ['origin' => 'BCN', 'destination' => 'CGN', 'departure' => '20:30', 'arrival' => '22:25', 'duration' => 115, 'distance' => 700],
                'return' => ['origin' => 'CGN', 'destination' => 'BCN', 'departure' => '06:15', 'arrival' => '08:10', 'duration' => 115, 'distance' => 700],
                'flight_numbers' => ['504', '505']
            ],
        ];

        // Create aircraft schedules ensuring 4-6 routes per aircraft
        $this->assignRoutesToAircraft($ryanair, $aircraftCollection, $routePairs, $airports);
    }

    private function assignRoutesToAircraft($ryanair, $aircraftCollection, $routePairs, $airports): void
    {
        $aircraftSchedules = [];
        $usedFlightNumbers = [];
        
        // Initialize aircraft schedules
        foreach ($aircraftCollection as $aircraft) {
            $aircraftSchedules[$aircraft->id] = [
                'current_location' => 'DUB',
                'route_count' => 0,
                'daily_schedule' => []
            ];
        }
        
        // Repeat route assignment until each aircraft has 4-6 routes
        while ($this->hasAircraftNeedingRoutes($aircraftSchedules)) {
            foreach ($routePairs as $routePair) {
                // Find aircraft that needs more routes and can handle this route pair
                $aircraft = $this->findSuitableAircraft($aircraftCollection, $aircraftSchedules, $routePair);
                
                if ($aircraft) {
                    $aircraftId = $aircraft->id;
                    $schedule = &$aircraftSchedules[$aircraftId];
                    
                    // Position aircraft if needed
                    if ($schedule['current_location'] !== $routePair['outbound']['origin']) {
                        $schedule['current_location'] = $routePair['outbound']['origin'];
                    }

                    // Generate unique flight numbers
                    $outboundFlightNumber = $this->generateUniqueFlightNumber($routePair['flight_numbers'][0], $usedFlightNumbers);
                    $returnFlightNumber = $this->generateUniqueFlightNumber($routePair['flight_numbers'][1], $usedFlightNumbers);

                    // Create both flights in the route pair
                    $this->createRoute($ryanair, $airports, $aircraft, $routePair['outbound'], $outboundFlightNumber);
                    $this->createRoute($ryanair, $airports, $aircraft, $routePair['return'], $returnFlightNumber);

                    // Update schedule
                    $schedule['route_count'] += 2; // Each pair counts as 2 routes
                    $schedule['daily_schedule'][] = [
                        'departure' => $routePair['outbound']['departure'],
                        'arrival' => $routePair['return']['arrival']
                    ];
                    $schedule['current_location'] = $routePair['return']['destination'];
                }
            }
        }
    }

    private function generateUniqueFlightNumber($baseNumber, &$usedFlightNumbers): string
    {
        $flightNumber = $baseNumber;
        $suffix = 0;
        
        while (in_array($flightNumber, $usedFlightNumbers)) {
            $suffix++;
            $flightNumber = $baseNumber . chr(64 + $suffix); // A, B, C, etc.
        }
        
        $usedFlightNumbers[] = $flightNumber;
        return $flightNumber;
    }

    private function hasAircraftNeedingRoutes($aircraftSchedules): bool
    {
        foreach ($aircraftSchedules as $schedule) {
            if ($schedule['route_count'] < 4) {
                return true;
            }
        }
        return false;
    }

    private function findSuitableAircraft($aircraftCollection, $aircraftSchedules, $routePair)
    {
        foreach ($aircraftCollection as $aircraft) {
            $schedule = $aircraftSchedules[$aircraft->id];
            
            // Check if aircraft needs more routes (4-6 range)
            if ($schedule['route_count'] >= 6) {
                continue;
            }
            
            // Check if route pair can be scheduled
            if ($this->canScheduleRoutePair($schedule['daily_schedule'], $routePair)) {
                return $aircraft;
            }
        }
        return null;
    }

    private function canScheduleRoutePair($dailySchedule, $routePair): bool
    {
        $outboundDeparture = strtotime($routePair['outbound']['departure']);
        $returnArrival = strtotime($routePair['return']['arrival']);

        foreach ($dailySchedule as $existingBlock) {
            $existingStart = strtotime($existingBlock['departure']);
            $existingEnd = strtotime($existingBlock['arrival']);

            // Check for overlap with 1-hour buffer
            if (($outboundDeparture >= ($existingStart - 3600) && $outboundDeparture <= ($existingEnd + 3600)) ||
                ($returnArrival >= ($existingStart - 3600) && $returnArrival <= ($existingEnd + 3600))) {
                return false;
            }
        }
        return true;
    }

    private function createRoute($ryanair, $airports, $aircraft, $routeData, $flightNumber): void
    {
        if (!isset($airports[$routeData['origin']]) || !isset($airports[$routeData['destination']])) {
            return;
        }

        Route::create([
            'company_id' => $ryanair->id,
            'origin_airport_id' => $airports[$routeData['origin']]->id,
            'destination_airport_id' => $airports[$routeData['destination']]->id,
            'aircraft_id' => $aircraft->id,
            'flight_number' => $flightNumber,
            'departure_time' => $routeData['departure'],
            'arrival_time' => $routeData['arrival'],
            'flight_duration_minutes' => $routeData['duration'],
            'distance_nm' => $routeData['distance'],
            'operating_days' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'],
            'effective_from' => now()->subDays(30),
            'effective_until' => now()->addYear(),
            'is_active' => true,
            'notes' => 'Ryanair scheduled service',
        ]);
    }
}