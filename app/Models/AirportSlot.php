<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class AirportSlot extends Model
{
    protected $fillable = [
        'airport_id',
        'slot_date',
        'slot_time',
        'total_capacity',
        'departures_used',
        'arrivals_used',
        'total_used',
        'flight_assignments',
        'is_restricted',
        'restriction_reason',
    ];

    protected $casts = [
        'slot_date' => 'date',
        'slot_time' => 'datetime:H:i',
        'total_capacity' => 'integer',
        'departures_used' => 'integer',
        'arrivals_used' => 'integer',
        'total_used' => 'integer',
        'flight_assignments' => 'array',
        'is_restricted' => 'boolean',
    ];

    public function airport()
    {
        return $this->belongsTo(Airport::class);
    }

    public function getDateTimeAttribute(): Carbon
    {
        return $this->slot_date->setTimeFromTimeString($this->slot_time->format('H:i:s'));
    }

    public function hasAvailableCapacity(string $type = 'any', int $required = 1): bool
    {
        if ($this->is_restricted) {
            return false;
        }

        return match($type) {
            'departure' => ($this->departures_used + $required) <= $this->total_capacity,
            'arrival' => ($this->arrivals_used + $required) <= $this->total_capacity,
            'any' => ($this->total_used + $required) <= $this->total_capacity,
            default => false,
        };
    }

    public function getRemainingCapacityAttribute(): int
    {
        return max(0, $this->total_capacity - $this->total_used);
    }

    public function getUtilizationPercentageAttribute(): float
    {
        return $this->total_capacity > 0 ? ($this->total_used / $this->total_capacity) * 100 : 0;
    }

    public function assignFlight(string $flightType, string $flightId, array $flightDetails = []): bool
    {
        if (!$this->hasAvailableCapacity($flightType, 1)) {
            return false;
        }

        // Add flight to assignments
        $assignments = $this->flight_assignments ?? [];
        $assignments[$flightId] = array_merge($flightDetails, [
            'type' => $flightType,
            'assigned_at' => now()->toISOString(),
        ]);

        // Update counters
        if ($flightType === 'departure') {
            $this->departures_used++;
        } elseif ($flightType === 'arrival') {
            $this->arrivals_used++;
        }
        $this->total_used = $this->departures_used + $this->arrivals_used;
        $this->flight_assignments = $assignments;

        return $this->save();
    }

    public function removeFlight(string $flightId): bool
    {
        $assignments = $this->flight_assignments ?? [];
        
        if (!isset($assignments[$flightId])) {
            return false;
        }

        $flightType = $assignments[$flightId]['type'];
        unset($assignments[$flightId]);

        // Update counters
        if ($flightType === 'departure') {
            $this->departures_used = max(0, $this->departures_used - 1);
        } elseif ($flightType === 'arrival') {
            $this->arrivals_used = max(0, $this->arrivals_used - 1);
        }
        $this->total_used = $this->departures_used + $this->arrivals_used;
        $this->flight_assignments = $assignments;

        return $this->save();
    }

    public function isFlightAssigned(string $flightId): bool
    {
        $assignments = $this->flight_assignments ?? [];
        return isset($assignments[$flightId]);
    }

    public function getAssignedFlights(?string $type = null): array
    {
        $assignments = $this->flight_assignments ?? [];
        
        if ($type) {
            return array_filter($assignments, fn($flight) => $flight['type'] === $type);
        }
        
        return $assignments;
    }

    public static function getSlotTime(Carbon $dateTime): string
    {
        // Round down to nearest 5-minute interval
        $minutes = $dateTime->minute;
        $roundedMinutes = intval($minutes / 5) * 5;
        
        return $dateTime->copy()->minute($roundedMinutes)->second(0)->format('H:i:s');
    }

    public static function generateSlotsForDay(Airport $airport, Carbon $date): void
    {
        $activeRunways = $airport->runways()->where('is_active', true)->count();
        $capacity = max(1, $activeRunways); // At least 1 capacity even with no runways defined

        // Generate slots from 00:00 to 23:55 in 5-minute intervals
        for ($hour = 0; $hour < 24; $hour++) {
            for ($minute = 0; $minute < 60; $minute += 5) {
                $slotTime = sprintf('%02d:%02d:00', $hour, $minute);
                
                self::firstOrCreate([
                    'airport_id' => $airport->id,
                    'slot_date' => $date,
                    'slot_time' => $slotTime,
                ], [
                    'total_capacity' => $capacity,
                    'departures_used' => 0,
                    'arrivals_used' => 0,
                    'total_used' => 0,
                    'flight_assignments' => [],
                ]);
            }
        }
    }
}
