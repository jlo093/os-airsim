<?php

namespace App\Http\Controllers;

use App\Models\Airport;
use App\Models\ScheduledFlight;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LiveMapController extends Controller
{
    public function index()
    {
        return view('live-map.index');
    }

    public function getFlights(): JsonResponse
    {
        $now = Carbon::now();

        // Get all active flights
        $scheduledFlights = ScheduledFlight::with([
            'originAirport',
            'destinationAirport',
            'aircraft.baseType',
            'aircraft.company'
        ])
        ->whereIn('status', ['in_flight', 'taxiing_departure', 'taxiing_arrival'])
        ->where(function($query) use ($now) {
            $query->where('actual_departure', '<=', $now)
                  ->orWhere('scheduled_departure', '<=', $now);
        })
        ->where(function($query) use ($now) {
            $query->where('actual_arrival', '>=', $now)
                  ->orWhere('scheduled_arrival', '>=', $now);
        })
        ->get();

        $flights = collect();

        // Process flights
        foreach ($scheduledFlights as $flight) {
            $flightData = $this->calculateFlightPosition($flight, 'scheduled');
            if ($flightData) {
                $flights->push($flightData);
            }
        }

        // If no flights found, add some demo flights for testing
        if ($flights->isEmpty()) {
            $flights = $this->getDemoFlights();
        }

        return response()->json($flights);
    }

    public function getAirports(): JsonResponse
    {
        // Get all airports with their basic information
        $airports = Airport::with('country')
            ->select('id', 'name', 'iata_code', 'icao_code', 'city', 'country_id', 
                     'latitude', 'longitude', 'elevation_ft', 'traffic_level')
            ->where('latitude', '!=', null)
            ->where('longitude', '!=', null)
            ->get();

        $airportData = $airports->map(function ($airport) {
            // Determine airport size category based on traffic level
            $sizeCategory = 'small';
            $trafficLevel = $airport->getTrafficLevel();
            
            if ($trafficLevel >= 8) {
                $sizeCategory = 'major';
            } elseif ($trafficLevel >= 6) {
                $sizeCategory = 'medium';
            }

            // Count active flights from/to this airport
            $activeFlights = ScheduledFlight::where(function($query) use ($airport) {
                $query->where('origin_airport_id', $airport->id)
                      ->orWhere('destination_airport_id', $airport->id);
            })
            ->whereIn('status', ['scheduled', 'delayed', 'in_flight', 'taxiing_departure', 'taxiing_arrival'])
            ->count();

            return [
                'id' => $airport->id,
                'iata_code' => $airport->iata_code,
                'icao_code' => $airport->icao_code,
                'name' => $airport->name,
                'city' => $airport->city,
                'country' => $airport->country->name ?? 'Unknown',
                'latitude' => (float) $airport->latitude,
                'longitude' => (float) $airport->longitude,
                'elevation_ft' => $airport->elevation_ft,
                'traffic_level' => $trafficLevel,
                'size_category' => $sizeCategory,
                'active_flights' => $activeFlights,
            ];
        });

        return response()->json($airportData);
    }

    private function calculateFlightPosition($flight, string $type): ?array
    {
        $now = Carbon::now();
        
        if ($type === 'scheduled') {
            $departure = $flight->actual_departure ?? $flight->scheduled_departure;
            $arrival = $flight->actual_arrival ?? $flight->scheduled_arrival;
            $originAirport = $flight->originAirport ?? $flight->route?->originAirport;
            $destinationAirport = $flight->destinationAirport ?? $flight->route?->destinationAirport;
            $flightNumber = ($flight->aircraft->company->iata_code ?? 'XX') . $flight->flight_number;
        } else {
            $departure = $flight->actual_departure ?? $flight->scheduled_departure;
            $arrival = $flight->arrival_time;
            $originAirport = $flight->departureAirport;
            $destinationAirport = $flight->arrivalAirport;
            $flightNumber = 'FERRY';
        }

        // Only show flights that are actually in progress
        if ($now->lt($departure) || $now->gt($arrival)) {
            return null;
        }

        // Calculate flight progress (0 to 1)
        $totalDuration = $departure->diffInMinutes($arrival);
        $elapsedTime = $departure->diffInMinutes($now);
        $progress = $totalDuration > 0 ? min(1, max(0, $elapsedTime / $totalDuration)) : 0;

        // Calculate current position using linear interpolation
        $originLat = $originAirport->latitude;
        $originLng = $originAirport->longitude;
        $destLat = $destinationAirport->latitude;
        $destLng = $destinationAirport->longitude;

        $currentLat = $originLat + ($destLat - $originLat) * $progress;
        $currentLng = $originLng + ($destLng - $originLng) * $progress;

        // Calculate remaining time
        $remainingMinutes = $arrival->diffInMinutes($now);

        return [
            'id' => $type . '_' . $flight->id,
            'type' => $type,
            'flight_number' => $flightNumber,
            'aircraft_type' => $flight->aircraft->baseType->iata_code,
            'airline' => $flight->aircraft->company->name,
            'airline_iata' => $flight->aircraft->company->iata_code ?? 'XX',
            'origin' => [
                'code' => $originAirport->iata_code,
                'name' => $originAirport->name,
                'lat' => $originLat,
                'lng' => $originLng,
            ],
            'destination' => [
                'code' => $destinationAirport->iata_code,
                'name' => $destinationAirport->name,
                'lat' => $destLat,
                'lng' => $destLng,
            ],
            'current_position' => [
                'lat' => $currentLat,
                'lng' => $currentLng,
            ],
            'progress' => $progress,
            'status' => $flight->status,
            'departure_time' => $departure->toISOString(),
            'arrival_time' => $arrival->toISOString(),
            'remaining_minutes' => $remainingMinutes,
            'altitude' => $this->calculateAltitude($progress),
            'speed' => $this->calculateSpeed($flight->aircraft->baseType->iata_code, $progress),
        ];
    }

    private function calculateAltitude(float $progress): int
    {
        // Simulate realistic altitude profile
        if ($progress < 0.1) {
            // Takeoff and climb
            return (int) (30000 * ($progress / 0.1));
        } elseif ($progress > 0.9) {
            // Descent and landing
            return (int) (30000 * ((1 - $progress) / 0.1));
        } else {
            // Cruise altitude
            return 35000 + rand(-5000, 5000); // Add some variation
        }
    }

    private function calculateSpeed(string $aircraftType, float $progress): int
    {
        // Base cruise speeds for different aircraft types
        $baseSpeeds = [
            'B738' => 450,
            'B739' => 450,
            'A320' => 450,
            'A321' => 450,
            'B777' => 500,
            'B787' => 485,
            'A330' => 470,
            'A350' => 480,
        ];

        $cruiseSpeed = $baseSpeeds[$aircraftType] ?? 450;

        if ($progress < 0.1) {
            // Takeoff and climb - slower
            return (int) ($cruiseSpeed * 0.6);
        } elseif ($progress > 0.9) {
            // Descent - slower
            return (int) ($cruiseSpeed * 0.7);
        } else {
            // Cruise speed with some variation
            return $cruiseSpeed + rand(-20, 20);
        }
    }

    private function getDemoFlights(): \Illuminate\Support\Collection
    {
        // Demo flights for testing the map when no real flights exist
        $demoFlights = [
            [
                'id' => 'demo_1',
                'type' => 'scheduled',
                'flight_number' => 'FR104',
                'aircraft_type' => 'B738',
                'airline' => 'Ryanair',
                'airline_iata' => 'FR',
                'origin' => [
                    'code' => 'DUB',
                    'name' => 'Dublin Airport',
                    'lat' => 53.4213,
                    'lng' => -6.2701,
                ],
                'destination' => [
                    'code' => 'STN',
                    'name' => 'London Stansted',
                    'lat' => 51.8848,
                    'lng' => 0.2350,
                ],
                'current_position' => [
                    'lat' => 52.0,
                    'lng' => -3.0,
                ],
                'progress' => 0.4,
                'status' => 'in_flight',
                'departure_time' => Carbon::now()->subMinutes(60)->toISOString(),
                'arrival_time' => Carbon::now()->addMinutes(30)->toISOString(),
                'remaining_minutes' => 30,
                'altitude' => 35000,
                'speed' => 450,
            ],
            [
                'id' => 'demo_2',
                'type' => 'scheduled',
                'flight_number' => 'LH441',
                'aircraft_type' => 'A320',
                'airline' => 'Lufthansa',
                'airline_iata' => 'LH',
                'origin' => [
                    'code' => 'FRA',
                    'name' => 'Frankfurt Airport',
                    'lat' => 50.1109,
                    'lng' => 8.6821,
                ],
                'destination' => [
                    'code' => 'BCN',
                    'name' => 'Barcelona Airport',
                    'lat' => 41.2971,
                    'lng' => 2.0785,
                ],
                'current_position' => [
                    'lat' => 45.0,
                    'lng' => 5.0,
                ],
                'progress' => 0.6,
                'status' => 'in_flight',
                'departure_time' => Carbon::now()->subMinutes(90)->toISOString(),
                'arrival_time' => Carbon::now()->addMinutes(20)->toISOString(),
                'remaining_minutes' => 20,
                'altitude' => 37000,
                'speed' => 460,
            ],
            [
                'id' => 'demo_3',
                'type' => 'repositioning',
                'flight_number' => 'FERRY',
                'aircraft_type' => 'B739',
                'airline' => 'Ryanair',
                'airline_iata' => 'FR',
                'origin' => [
                    'code' => 'MAD',
                    'name' => 'Madrid Airport',
                    'lat' => 40.4719,
                    'lng' => -3.5626,
                ],
                'destination' => [
                    'code' => 'FCO',
                    'name' => 'Rome Fiumicino',
                    'lat' => 41.8003,
                    'lng' => 12.2389,
                ],
                'current_position' => [
                    'lat' => 41.2,
                    'lng' => 4.0,
                ],
                'progress' => 0.3,
                'status' => 'in_flight',
                'departure_time' => Carbon::now()->subMinutes(45)->toISOString(),
                'arrival_time' => Carbon::now()->addMinutes(75)->toISOString(),
                'remaining_minutes' => 75,
                'altitude' => 33000,
                'speed' => 445,
            ],
        ];

        return collect($demoFlights);
    }
}