<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Route;
use App\Models\ScheduledFlight;
use App\Models\Aircraft;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ScheduledFlightSeeder extends Seeder
{
    public function run(): void
    {
        $ryanair = Company::where('name', 'Ryanair')->first();
        
        if (!$ryanair) {
            echo "Ryanair company not found. Please run RyanairSeeder first.\n";
            return;
        }

        $routes = $ryanair->routes()->with(['originAirport', 'destinationAirport'])->get();
        $aircraft = $ryanair->aircraft()->get();

        if ($routes->isEmpty() || $aircraft->isEmpty()) {
            echo "No routes or aircraft found for Ryanair. Please ensure RyanairSeeder has been run.\n";
            return;
        }

        // Create flights for today, tomorrow, and yesterday
        $dates = [
            today()->subDay(), // Yesterday
            today(),          // Today
            today()->addDay(), // Tomorrow
        ];

        foreach ($dates as $date) {
            foreach ($routes as $route) {
                // Get a random aircraft for this flight
                $randomAircraft = $aircraft->random();
                
                // Calculate scheduled times based on route departure/arrival times
                $departureTime = Carbon::parse($route->departure_time);
                $arrivalTime = Carbon::parse($route->arrival_time);
                
                $scheduledDeparture = $date->copy()
                    ->setHour($departureTime->hour)
                    ->setMinute($departureTime->minute);
                
                $scheduledArrival = $date->copy()
                    ->setHour($arrivalTime->hour)
                    ->setMinute($arrivalTime->minute);
                
                // If arrival is before departure, it's next day
                if ($scheduledArrival < $scheduledDeparture) {
                    $scheduledArrival->addDay();
                }

                // Determine flight status based on date and time
                $status = $this->determineFlightStatus($scheduledDeparture, $scheduledArrival);
                
                // Get seat configuration from aircraft
                $seatsByClass = $randomAircraft->seats_by_class;
                $economyCapacity = $seatsByClass['economy'] ?? 189;
                
                // Generate random bookings (60-95% load factor)
                $loadFactor = rand(60, 95) / 100;
                $economyBooked = (int) round($economyCapacity * $loadFactor);

                ScheduledFlight::create([
                    'route_id' => $route->id,
                    'aircraft_id' => $randomAircraft->id,
                    'company_id' => $ryanair->id,
                    'flight_number' => $route->flight_number,
                    'flight_date' => $date,
                    'scheduled_departure' => $scheduledDeparture,
                    'scheduled_arrival' => $scheduledArrival,
                    'status' => $status,
                    'economy_capacity' => $economyCapacity,
                    'economy_booked' => $economyBooked,
                    'premium_economy_capacity' => 0,
                    'business_capacity' => 0,
                    'first_capacity' => 0,
                    'premium_economy_booked' => 0,
                    'business_booked' => 0,
                    'first_booked' => 0,
                    'delay_minutes' => $status === 'delayed' ? rand(15, 120) : 0,
                    'notes' => $this->generateFlightNotes($status),
                ]);
            }
        }

        echo "Created scheduled flights for Ryanair\n";
    }

    private function determineFlightStatus(Carbon $scheduledDeparture, Carbon $scheduledArrival): string
    {
        $now = now();
        
        // Past flights
        if ($scheduledArrival < $now) {
            // 95% completed, 5% cancelled
            return rand(1, 100) <= 95 ? 'completed' : 'cancelled';
        }
        
        // Future flights
        if ($scheduledDeparture > $now) {
            // 90% scheduled, 8% delayed, 2% cancelled
            $rand = rand(1, 100);
            if ($rand <= 90) return 'scheduled';
            if ($rand <= 98) return 'delayed';
            return 'cancelled';
        }
        
        // Current flights (between departure and arrival)
        // 70% in flight, 25% delayed, 5% scheduled (still at gate)
        $rand = rand(1, 100);
        if ($rand <= 70) return 'in_flight';
        if ($rand <= 95) return 'delayed';
        return 'scheduled';
    }

    private function generateFlightNotes(string $status): ?string
    {
        switch ($status) {
            case 'delayed':
                $reasons = [
                    'Air traffic control delay',
                    'Weather conditions',
                    'Technical maintenance',
                    'Crew availability',
                    'Airport congestion',
                ];
                return $reasons[array_rand($reasons)];
                
            case 'cancelled':
                $reasons = [
                    'Severe weather conditions',
                    'Technical issue',
                    'Airport closure',
                    'Crew shortage',
                ];
                return $reasons[array_rand($reasons)];
                
            case 'completed':
                return rand(1, 100) <= 20 ? 'Flight arrived early' : null;
                
            default:
                return null;
        }
    }
}