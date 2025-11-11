<?php

namespace App\Services;

use App\Models\Aircraft;
use App\Models\AircraftFlight;
use App\Models\ScheduledFlight;
use App\Models\Airport;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class FlightSchedulingService
{
    public function checkAndUpdateFlightStatus(ScheduledFlight $flight): array
    {
        $aircraft = $flight->aircraft;
        $route = $flight->route;
        $departureAirportId = $route->origin_airport_id;

        // If flight is not scheduled, skip processing
        if ($flight->status !== 'scheduled') {
            return ['updated' => false, 'action' => 'skipped'];
        }

        // Check if aircraft is at the correct airport
        if ($aircraft->current_airport_id === $departureAirportId) {
            // Aircraft is at correct location, no action needed
            return ['updated' => false, 'action' => 'unchanged'];
        }

        // Check if aircraft is currently on a flight to the departure airport
        $inboundFlight = $this->getInboundFlightToAirport($aircraft, $departureAirportId, $flight->scheduled_departure);

        if ($inboundFlight) {
            // Aircraft is en route to departure airport - delay the flight
            $this->delayFlight($flight, $inboundFlight);
            return ['updated' => true, 'action' => 'delayed'];
        } else {
            // Aircraft is not at departure airport and not en route
            // Check if repositioning is feasible within 3-hour threshold
            $repositionResult = $this->evaluateRepositioning($aircraft, $departureAirportId, $flight);

            if ($repositionResult['feasible']) {
                // Schedule repositioning and delay the flight
                $this->scheduleRepositioning($aircraft, $departureAirportId, $flight, $repositionResult);
                return ['updated' => true, 'action' => 'repositioned'];
            } else {
                // Repositioning would cause >3 hour delay - cancel flight
                $this->cancelFlight($flight, 'Aircraft repositioning would exceed 3-hour delay threshold');
                return ['updated' => true, 'action' => 'cancelled'];
            }
        }
    }

    private function getInboundFlightToAirport(Aircraft $aircraft, int $airportId, Carbon $beforeTime): ?AircraftFlight
    {
        return AircraftFlight::where('aircraft_id', $aircraft->id)
            ->where('arrival_airport_id', $airportId)
            ->where('arrival_time', '<=', $beforeTime)
            ->whereIn('status', ['scheduled', 'taxiing_departure', 'in_flight', 'taxiing_arrival'])
            ->orderBy('arrival_time', 'desc')
            ->first();
    }

    private function delayFlight(ScheduledFlight $flight, AircraftFlight $inboundFlight): void
    {
        // Calculate delay based on inbound flight arrival time plus turnaround time
        $turnaroundMinutes = 30; // Minimum turnaround time
        $earliestDeparture = $inboundFlight->arrival_time->addMinutes($turnaroundMinutes);

        // Calculate delay in minutes
        $delayMinutes = max(0, $earliestDeparture->diffInMinutes($flight->scheduled_departure));

        if ($delayMinutes > 0) {
            $flight->update([
                'status' => 'delayed',
                'delay_minutes' => $delayMinutes,
                'actual_departure' => $flight->scheduled_departure->addMinutes($delayMinutes),
                'actual_arrival' => $flight->scheduled_arrival->addMinutes($delayMinutes),
                'notes' => "Delayed due to aircraft arriving from previous flight"
            ]);
        }
    }

    private function cancelFlight(ScheduledFlight $flight, string $reason): void
    {
        $flight->update([
            'status' => 'cancelled',
            'notes' => $reason
        ]);
    }

    private function evaluateRepositioning(Aircraft $aircraft, int $destinationAirportId, ScheduledFlight $flight): array
    {
        $currentAirport = Airport::find($aircraft->current_airport_id);
        $destinationAirport = Airport::find($destinationAirportId);

        if (!$currentAirport || !$destinationAirport) {
            return ['feasible' => false, 'reason' => 'Airport not found'];
        }

        // Calculate repositioning flight time (simplified calculation)
        $distance = $this->calculateDistance($currentAirport, $destinationAirport);
        $flightTimeMinutes = $this->calculateFlightTime($distance);

        // Add buffer times
        $preparationTime = 30; // Pre-flight preparation
        $turnaroundTime = 30;  // Post-arrival turnaround
        $totalRepositionTime = $flightTimeMinutes + $preparationTime + $turnaroundTime;

        // Calculate total delay caused by repositioning
        $now = Carbon::now();
        $originalDeparture = $flight->scheduled_departure;
        $earliestRepositionDeparture = $now->copy()->addMinutes($preparationTime);
        $repositionArrival = $earliestRepositionDeparture->copy()->addMinutes($flightTimeMinutes);
        $newFlightDeparture = $repositionArrival->copy()->addMinutes($turnaroundTime);

        $delayMinutes = max(0, $newFlightDeparture->diffInMinutes($originalDeparture));
        $delayHours = $delayMinutes / 60;

        return [
            'feasible' => $delayHours <= 3.0,
            'delay_minutes' => $delayMinutes,
            'delay_hours' => $delayHours,
            'reposition_departure' => $earliestRepositionDeparture,
            'reposition_arrival' => $repositionArrival,
            'new_flight_departure' => $newFlightDeparture,
            'flight_time_minutes' => $flightTimeMinutes,
            'distance_nm' => $distance,
            'reason' => $delayHours > 3.0 ? "Repositioning would cause {$delayHours} hour delay (>3h threshold)" : 'Within threshold'
        ];
    }

    private function scheduleRepositioning(Aircraft $aircraft, int $destinationAirportId, ScheduledFlight $flight, array $repositionData): void
    {
        // Guard against overlapping or duplicate auto-repositioning flights
        $repositionStart = $repositionData['reposition_departure'];
        $repositionEnd = $repositionData['reposition_arrival'];

        $overlappingExisting = AircraftFlight::where('aircraft_id', $aircraft->id)
            ->whereIn('status', ['scheduled', 'taxiing_departure', 'in_flight', 'taxiing_arrival'])
            ->where(function ($q) use ($repositionStart, $repositionEnd) {
                // Overlap if existing departs before our end and arrives after our start
                $q->where(function ($w) use ($repositionStart, $repositionEnd) {
                    $w->where('scheduled_departure', '<', $repositionEnd)
                      ->where('arrival_time', '>', $repositionStart);
                })->orWhere(function ($w) use ($repositionStart, $repositionEnd) {
                    // Fallback to departure_time column if used
                    $w->whereNotNull('departure_time')
                      ->where('departure_time', '<', $repositionEnd)
                      ->where('arrival_time', '>', $repositionStart);
                });
            })
            ->orderBy('scheduled_departure')
            ->first();

        if ($overlappingExisting) {
            // Do not create another repositioning; delay original flight based on existing arrival + turnaround
            $turnaroundMinutes = 30;
            $newDeparture = $overlappingExisting->arrival_time->copy()->addMinutes($turnaroundMinutes);
            $delayMinutes = max(0, $newDeparture->diffInMinutes($flight->scheduled_departure));

            $flight->update([
                'status' => 'delayed',
                'delay_minutes' => $delayMinutes,
                'actual_departure' => $newDeparture,
                'actual_arrival' => $flight->scheduled_arrival->copy()->addMinutes($delayMinutes),
                'notes' => 'Delayed due to existing automatic aircraft repositioning'
            ]);

            return;
        }

        // Create one repositioning flight
        AircraftFlight::create([
            'aircraft_id' => $aircraft->id,
            'departure_airport_id' => $aircraft->current_airport_id,
            'arrival_airport_id' => $destinationAirportId,
            'departure_time' => $repositionData['reposition_departure'],
            'arrival_time' => $repositionData['reposition_arrival'],
            'status' => 'scheduled',
            'distance_nm' => $repositionData['distance_nm'],
            'flight_time_minutes' => $repositionData['flight_time_minutes'],
            'cruise_time_minutes' => max(0, $repositionData['flight_time_minutes'] - 20),
            'scheduled_departure' => $repositionData['reposition_departure'],
            'notes' => 'Automatic repositioning flight for scheduled service',
        ]);

        // Delay the original flight
        $flight->update([
            'status' => 'delayed',
            'delay_minutes' => $repositionData['delay_minutes'],
            'actual_departure' => $repositionData['new_flight_departure'],
            'actual_arrival' => $flight->scheduled_arrival->addMinutes($repositionData['delay_minutes']),
            'notes' => "Delayed {$repositionData['delay_minutes']} minutes due to automatic aircraft repositioning"
        ]);
    }

    private function calculateDistance(Airport $from, Airport $to): float
    {
        // Haversine formula for great circle distance
        $earthRadius = 3443.89; // Nautical miles

        $lat1 = deg2rad($from->latitude);
        $lon1 = deg2rad($from->longitude);
        $lat2 = deg2rad($to->latitude);
        $lon2 = deg2rad($to->longitude);

        $deltaLat = $lat2 - $lat1;
        $deltaLon = $lon2 - $lon1;

        $a = sin($deltaLat/2) * sin($deltaLat/2) +
             cos($lat1) * cos($lat2) *
             sin($deltaLon/2) * sin($deltaLon/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));

        return $earthRadius * $c;
    }

    private function calculateFlightTime(float $distanceNm): int
    {
        // Simplified flight time calculation
        // Assumes average commercial aircraft speed of ~450 knots
        // Plus time for takeoff/landing procedures
        $cruiseSpeed = 450; // knots
        $takeoffLandingTime = 20; // minutes for takeoff and landing

        $cruiseTimeHours = $distanceNm / $cruiseSpeed;
        $cruiseTimeMinutes = $cruiseTimeHours * 60;

        return (int) round($cruiseTimeMinutes + $takeoffLandingTime);
    }

    public function processUpcomingFlights(int $hoursAhead = 24): array
    {
        $cutoffTime = Carbon::now()->addHours($hoursAhead);

        $flights = ScheduledFlight::with(['aircraft', 'route'])
            ->where('status', 'scheduled')
            ->where('scheduled_departure', '<=', $cutoffTime)
            ->get();

        $processed = [
            'total' => $flights->count(),
            'delayed' => 0,
            'cancelled' => 0,
            'repositioned' => 0,
            'unchanged' => 0
        ];

        foreach ($flights as $flight) {
            $result = $this->checkAndUpdateFlightStatus($flight);

            switch ($result['action']) {
                case 'delayed':
                    $processed['delayed']++;
                    break;
                case 'cancelled':
                    $processed['cancelled']++;
                    break;
                case 'repositioned':
                    $processed['repositioned']++;
                    $processed['delayed']++; // Repositioned flights are also delayed
                    break;
                case 'unchanged':
                case 'skipped':
                default:
                    $processed['unchanged']++;
                    break;
            }
        }

        return $processed;
    }
}
