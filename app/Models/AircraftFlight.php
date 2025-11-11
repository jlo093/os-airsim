<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class AircraftFlight extends Model
{
    protected $fillable = [
        'aircraft_id',
        'departure_airport_id',
        'arrival_airport_id',
        'flight_type',
        'status',
        'distance_nm',
        'flight_time_minutes',
        'cruise_time_minutes',
        'scheduled_departure',
        'actual_departure',
        'takeoff_time',
        'landing_time',
        'arrival_time',
        'notes',
    ];

    protected $casts = [
        'distance_nm' => 'decimal:2',
        'scheduled_departure' => 'datetime',
        'actual_departure' => 'datetime',
        'takeoff_time' => 'datetime',
        'landing_time' => 'datetime',
        'arrival_time' => 'datetime',
    ];

    public function aircraft(): BelongsTo
    {
        return $this->belongsTo(Aircraft::class);
    }

    public function departureAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'departure_airport_id');
    }

    public function arrivalAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'arrival_airport_id');
    }

    public function getEstimatedTimeOfArrivalAttribute(): ?Carbon
    {
        if ($this->status === 'completed' && $this->arrival_time) {
            return $this->arrival_time;
        }

        if ($this->actual_departure) {
            return $this->actual_departure->addMinutes($this->flight_time_minutes);
        }

        return $this->scheduled_departure->addMinutes($this->flight_time_minutes);
    }

    public function getFlightProgressAttribute(): float
    {
        if ($this->status === 'completed') {
            return 100.0;
        }

        if ($this->status === 'scheduled') {
            return 0.0;
        }

        $startTime = $this->actual_departure ?: $this->scheduled_departure;
        $totalDuration = $this->flight_time_minutes;
        $elapsed = now()->diffInMinutes($startTime);

        return min(100.0, max(0.0, ($elapsed / $totalDuration) * 100));
    }

    public function getRemainingTimeMinutesAttribute(): int
    {
        if ($this->status === 'completed') {
            return 0;
        }

        $eta = $this->estimated_time_of_arrival;
        return max(0, now()->diffInMinutes($eta, false));
    }

    public function getCurrentPhaseAttribute(): string
    {
        switch ($this->status) {
            case 'scheduled':
                return 'Scheduled';
            case 'taxiing_departure':
                return 'Taxiing for Departure';
            case 'in_flight':
                return 'In Flight';
            case 'taxiing_arrival':
                return 'Taxiing to Gate';
            case 'completed':
                return 'Completed';
            case 'cancelled':
                return 'Cancelled';
            default:
                return 'Unknown';
        }
    }

    public static function calculateFlightTime(Airport $departure, Airport $arrival, AircraftBaseType $aircraftType): array
    {
        // Calculate great circle distance
        $distance = self::calculateGreatCircleDistance(
            $departure->latitude,
            $departure->longitude,
            $arrival->latitude,
            $arrival->longitude
        );

        // Use aircraft type's cruise speed, with fallback to 500 knots if not set
        $cruiseSpeedKnots = $aircraftType->cruise_speed_kts ?? 500;

        // Calculate cruise time in minutes
        $cruiseTimeMinutes = round(($distance / $cruiseSpeedKnots) * 60);

        // Add taxi time (20 minutes before + 20 minutes after)
        $totalFlightTimeMinutes = $cruiseTimeMinutes + 40;

        return [
            'distance_nm' => round($distance, 2),
            'cruise_time_minutes' => $cruiseTimeMinutes,
            'flight_time_minutes' => $totalFlightTimeMinutes,
        ];
    }

    private static function calculateGreatCircleDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        // Convert degrees to radians
        $lat1 = deg2rad($lat1);
        $lon1 = deg2rad($lon1);
        $lat2 = deg2rad($lat2);
        $lon2 = deg2rad($lon2);

        // Haversine formula
        $deltaLat = $lat2 - $lat1;
        $deltaLon = $lon2 - $lon1;

        $a = sin($deltaLat / 2) ** 2 + cos($lat1) * cos($lat2) * sin($deltaLon / 2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        // Earth's radius in nautical miles
        $earthRadiusNM = 3440.065;

        return $earthRadiusNM * $c;
    }

    public function isActive(): bool
    {
        return in_array($this->status, ['scheduled', 'taxiing_departure', 'in_flight', 'taxiing_arrival']);
    }
}
