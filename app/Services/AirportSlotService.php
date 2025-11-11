<?php

namespace App\Services;

use App\Models\Airport;
use App\Models\AirportSlot;
use App\Models\Route;
use App\Models\ScheduledFlight;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AirportSlotService
{
    /**
     * Request a slot for a flight at a specific airport and time
     */
    public function requestSlot(
        Airport $airport, 
        Carbon $dateTime, 
        string $flightType, // 'departure' or 'arrival'
        string $flightId,
        array $flightDetails = []
    ): array {
        $slotTime = AirportSlot::getSlotTime($dateTime);
        
        // Ensure slots exist for this day
        $this->ensureSlotsExist($airport, $dateTime->toDateString());
        
        $slot = AirportSlot::where('airport_id', $airport->id)
            ->whereDate('slot_date', $dateTime->toDateString())
            ->where('slot_time', $slotTime)
            ->first();
            
        if (!$slot) {
            return [
                'success' => false,
                'message' => 'Slot not found',
                'slot' => null,
            ];
        }
        
        if (!$slot->hasAvailableCapacity($flightType, 1)) {
            return [
                'success' => false,
                'message' => $this->getSlotUnavailableMessage($slot, $flightType),
                'slot' => $slot,
                'alternatives' => $this->findAlternativeSlots($airport, $dateTime, $flightType),
            ];
        }
        
        $success = $slot->assignFlight($flightType, $flightId, array_merge($flightDetails, [
            'airport_id' => $airport->id,
            'requested_time' => $dateTime->toISOString(),
        ]));
        
        if ($success) {
            Log::info('Airport slot assigned', [
                'airport' => $airport->iata_code,
                'slot_date' => $slot->slot_date->toDateString(),
                'slot_time' => $slot->slot_time->format('H:i'),
                'flight_type' => $flightType,
                'flight_id' => $flightId,
                'remaining_capacity' => $slot->remaining_capacity,
            ]);
        }
        
        return [
            'success' => $success,
            'message' => $success ? 'Slot assigned successfully' : 'Failed to assign slot',
            'slot' => $slot->fresh(),
        ];
    }
    
    /**
     * Release a slot for a flight
     */
    public function releaseSlot(Airport $airport, Carbon $dateTime, string $flightId): bool
    {
        $slotTime = AirportSlot::getSlotTime($dateTime);
        
        $slot = AirportSlot::where('airport_id', $airport->id)
            ->whereDate('slot_date', $dateTime->toDateString())
            ->where('slot_time', $slotTime)
            ->first();
            
        if (!$slot) {
            return false;
        }
        
        $success = $slot->removeFlight($flightId);
        
        if ($success) {
            Log::info('Airport slot released', [
                'airport' => $airport->iata_code,
                'slot_date' => $slot->slot_date->toDateString(),
                'slot_time' => $slot->slot_time->format('H:i'),
                'flight_id' => $flightId,
                'remaining_capacity' => $slot->remaining_capacity,
            ]);
        }
        
        return $success;
    }
    
    /**
     * Check if a slot is available
     */
    public function isSlotAvailable(
        Airport $airport, 
        Carbon $dateTime, 
        string $flightType = 'any'
    ): bool {
        $slotTime = AirportSlot::getSlotTime($dateTime);
        
        $slot = AirportSlot::where('airport_id', $airport->id)
            ->whereDate('slot_date', $dateTime->toDateString())
            ->where('slot_time', $slotTime)
            ->first();
            
        if (!$slot) {
            // If slot doesn't exist, create slots for this day and check again
            $this->ensureSlotsExist($airport, $dateTime->toDateString());
            $slot = AirportSlot::where('airport_id', $airport->id)
                ->where('slot_date', $dateTime->toDateString())
                ->where('slot_time', $slotTime)
                ->first();
        }
        
        return $slot ? $slot->hasAvailableCapacity($flightType, 1) : false;
    }
    
    /**
     * Get slot information for a specific time
     */
    public function getSlotInfo(Airport $airport, Carbon $dateTime): ?AirportSlot
    {
        $slotTime = AirportSlot::getSlotTime($dateTime);
        
        return AirportSlot::where('airport_id', $airport->id)
            ->where('slot_date', $dateTime->toDateString())
            ->where('slot_time', $slotTime)
            ->first();
    }
    
    /**
     * Find alternative slots around the requested time
     */
    public function findAlternativeSlots(
        Airport $airport, 
        Carbon $requestedTime, 
        string $flightType, 
        int $searchWindowMinutes = 30
    ): Collection {
        $startTime = $requestedTime->copy()->subMinutes($searchWindowMinutes);
        $endTime = $requestedTime->copy()->addMinutes($searchWindowMinutes);
        
        return AirportSlot::where('airport_id', $airport->id)
            ->whereDate('slot_date', $requestedTime->toDateString())
            ->where('slot_time', '>=', AirportSlot::getSlotTime($startTime))
            ->where('slot_time', '<=', AirportSlot::getSlotTime($endTime))
            ->where('is_restricted', false)
            ->whereRaw('(total_capacity - total_used) > 0')
            ->orderBy('slot_time')
            ->get()
            ->filter(fn($slot) => $slot->hasAvailableCapacity($flightType, 1));
    }
    
    /**
     * Get slot utilization for a specific day
     */
    public function getDaySlotUtilization(Airport $airport, Carbon $date): array
    {
        $slots = AirportSlot::where('airport_id', $airport->id)
            ->whereDate('slot_date', $date->toDateString())
            ->orderBy('slot_time')
            ->get();
            
        $hourlyStats = [];
        $totalCapacity = 0;
        $totalUsed = 0;
        
        foreach ($slots as $slot) {
            $hour = $slot->slot_time->format('H');
            
            if (!isset($hourlyStats[$hour])) {
                $hourlyStats[$hour] = [
                    'hour' => $hour,
                    'capacity' => 0,
                    'used' => 0,
                    'departures' => 0,
                    'arrivals' => 0,
                    'slots' => [],
                ];
            }
            
            $hourlyStats[$hour]['capacity'] += $slot->total_capacity;
            $hourlyStats[$hour]['used'] += $slot->total_used;
            $hourlyStats[$hour]['departures'] += $slot->departures_used;
            $hourlyStats[$hour]['arrivals'] += $slot->arrivals_used;
            $hourlyStats[$hour]['slots'][] = [
                'time' => $slot->slot_time->format('H:i'),
                'capacity' => $slot->total_capacity,
                'used' => $slot->total_used,
                'utilization' => $slot->utilization_percentage,
                'is_restricted' => $slot->is_restricted,
            ];
            
            $totalCapacity += $slot->total_capacity;
            $totalUsed += $slot->total_used;
        }
        
        return [
            'date' => $date->toDateString(),
            'airport' => $airport->iata_code,
            'total_capacity' => $totalCapacity,
            'total_used' => $totalUsed,
            'overall_utilization' => $totalCapacity > 0 ? ($totalUsed / $totalCapacity) * 100 : 0,
            'hourly_stats' => array_values($hourlyStats),
        ];
    }
    
    /**
     * Ensure slots exist for a specific airport and date
     */
    public function ensureSlotsExist(Airport $airport, string $date): void
    {
        $carbonDate = Carbon::parse($date);
        
        $existingSlots = AirportSlot::where('airport_id', $airport->id)
            ->where('slot_date', $carbonDate->toDateString())
            ->count();
            
        // Should be 288 slots (24 hours * 12 five-minute intervals per hour)
        if ($existingSlots < 288) {
            AirportSlot::generateSlotsForDay($airport, $carbonDate);
        }
    }
    
    /**
     * Update slot capacities when runway status changes
     */
    public function updateAirportCapacity(Airport $airport, ?Carbon $startDate = null): int
    {
        $activeRunways = $airport->runways()->where('is_active', true)->count();
        $capacity = max(1, $activeRunways);
        
        $query = AirportSlot::where('airport_id', $airport->id);
        
        if ($startDate) {
            $query->where('slot_date', '>=', $startDate->toDateString());
        }
        
        $updatedCount = $query->update(['total_capacity' => $capacity]);
        
        Log::info('Airport slot capacity updated', [
            'airport' => $airport->iata_code,
            'active_runways' => $activeRunways,
            'new_capacity' => $capacity,
            'slots_updated' => $updatedCount,
            'start_date' => $startDate?->toDateString(),
        ]);
        
        return $updatedCount;
    }
    
    /**
     * Migrate existing scheduled flights to the slot system
     */
    public function migrateExistingFlights(Airport $airport, ?Carbon $startDate = null): array
    {
        $startDate = $startDate ?? now()->startOfDay();
        
        // Get flights departing from this airport
        $departingFlights = ScheduledFlight::where('origin_airport_id', $airport->id)
            ->where('flight_date', '>=', $startDate)
            ->whereNotIn('status', ['cancelled', 'completed'])
            ->get();
            
        // Get flights arriving at this airport  
        $arrivingFlights = ScheduledFlight::where('destination_airport_id', $airport->id)
            ->where('flight_date', '>=', $startDate)
            ->whereNotIn('status', ['cancelled', 'completed'])
            ->get();
            
        $results = [
            'departures' => ['success' => 0, 'failed' => 0, 'details' => []],
            'arrivals' => ['success' => 0, 'failed' => 0, 'details' => []],
        ];
        
        // Process departing flights
        foreach ($departingFlights as $flight) {
            $result = $this->requestSlot(
                $airport,
                $flight->scheduled_departure,
                'departure',
                "scheduled_flight_{$flight->id}",
                [
                    'flight_number' => $flight->flight_number,
                    'company_id' => $flight->company_id,
                    'aircraft_id' => $flight->aircraft_id,
                    'destination_airport_id' => $flight->destination_airport_id,
                ]
            );
            
            if ($result['success']) {
                $results['departures']['success']++;
            } else {
                $results['departures']['failed']++;
                $results['departures']['details'][] = [
                    'flight_id' => $flight->id,
                    'flight_number' => $flight->flight_number,
                    'scheduled_time' => $flight->scheduled_departure->format('Y-m-d H:i'),
                    'reason' => $result['message'],
                ];
            }
        }
        
        // Process arriving flights
        foreach ($arrivingFlights as $flight) {
            $result = $this->requestSlot(
                $airport,
                $flight->scheduled_arrival,
                'arrival',
                "scheduled_flight_{$flight->id}",
                [
                    'flight_number' => $flight->flight_number,
                    'company_id' => $flight->company_id,
                    'aircraft_id' => $flight->aircraft_id,
                    'origin_airport_id' => $flight->origin_airport_id,
                ]
            );
            
            if ($result['success']) {
                $results['arrivals']['success']++;
            } else {
                $results['arrivals']['failed']++;
                $results['arrivals']['details'][] = [
                    'flight_id' => $flight->id,
                    'flight_number' => $flight->flight_number,
                    'scheduled_time' => $flight->scheduled_arrival->format('Y-m-d H:i'),
                    'reason' => $result['message'],
                ];
            }
        }
        
        return $results;
    }
    
    /**
     * Check if a route can be scheduled at the specified times
     */
    public function canScheduleRoute(Route $route, Carbon $departureTime, Carbon $arrivalTime): array
    {
        $originAvailable = $this->isSlotAvailable($route->originAirport, $departureTime, 'departure');
        $destinationAvailable = $this->isSlotAvailable($route->destinationAirport, $arrivalTime, 'arrival');
        
        $result = [
            'can_schedule' => $originAvailable && $destinationAvailable,
            'origin_available' => $originAvailable,
            'destination_available' => $destinationAvailable,
            'issues' => [],
        ];
        
        if (!$originAvailable) {
            $result['issues'][] = "No departure slot available at {$route->originAirport->iata_code} at {$departureTime->format('H:i')}";
            $result['origin_alternatives'] = $this->findAlternativeSlots($route->originAirport, $departureTime, 'departure');
        }
        
        if (!$destinationAvailable) {
            $result['issues'][] = "No arrival slot available at {$route->destinationAirport->iata_code} at {$arrivalTime->format('H:i')}";
            $result['destination_alternatives'] = $this->findAlternativeSlots($route->destinationAirport, $arrivalTime, 'arrival');
        }
        
        return $result;
    }
    
    private function getSlotUnavailableMessage(AirportSlot $slot, string $flightType): string
    {
        if ($slot->is_restricted) {
            return "Slot is restricted: {$slot->restriction_reason}";
        }
        
        $remaining = $slot->remaining_capacity;
        $utilization = round($slot->utilization_percentage);
        
        return "Slot at capacity ({$utilization}% utilization, {$remaining} remaining)";
    }
}