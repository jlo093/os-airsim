<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

/**
 * @property int $id
 * @property Airport $originAirport
 */
class Route extends Model
{
    protected $fillable = [
        'company_id',
        'origin_airport_id',
        'destination_airport_id',
        'aircraft_id',
        'flight_number',
        'departure_time',
        'arrival_time',
        'flight_duration_minutes',
        'distance_nm',
        'operating_days',
        'effective_from',
        'effective_until',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'departure_time' => 'datetime:H:i',
        'arrival_time' => 'datetime:H:i',
        'operating_days' => 'array',
        'effective_from' => 'date',
        'effective_until' => 'date',
        'is_active' => 'boolean',
        'distance_nm' => 'decimal:2',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function originAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'origin_airport_id');
    }

    public function destinationAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'destination_airport_id');
    }

    public function aircraft(): BelongsTo
    {
        return $this->belongsTo(Aircraft::class);
    }

    public function scheduledFlights()
    {
        return $this->hasMany(ScheduledFlight::class);
    }

    public function getRouteCodeAttribute(): string
    {
        return $this->originAirport->iata_code . ' → ' . $this->destinationAirport->iata_code;
    }

    public function getFullFlightNumberAttribute(): string
    {
        // Use company IATA code if available, otherwise first 2 letters of company name
        $companyCode = strtoupper(substr($this->company->name, 0, 2));
        return $companyCode . $this->flight_number;
    }

    public function getOperatingDaysTextAttribute(): string
    {
        if (empty($this->operating_days)) {
            return 'No days selected';
        }

        $allDays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
        $shortDays = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

        if (count($this->operating_days) === 7) {
            return 'Daily';
        }

        if (count($this->operating_days) === 5 &&
            !in_array('saturday', $this->operating_days) &&
            !in_array('sunday', $this->operating_days)) {
            return 'Weekdays';
        }

        if (count($this->operating_days) === 2 &&
            in_array('saturday', $this->operating_days) &&
            in_array('sunday', $this->operating_days)) {
            return 'Weekends';
        }

        $days = [];
        foreach ($allDays as $index => $day) {
            if (in_array($day, $this->operating_days)) {
                $days[] = $shortDays[$index];
            }
        }

        return implode(', ', $days);
    }

    public function getFormattedDurationAttribute(): string
    {
        $hours = floor($this->flight_duration_minutes / 60);
        $minutes = $this->flight_duration_minutes % 60;

        if ($hours > 0) {
            return $hours . 'h ' . $minutes . 'm';
        }

        return $minutes . 'm';
    }

    public function isEffectiveOn(Carbon $date): bool
    {
        if (!$this->is_active) {
            return false;
        }

        if ($date->lt($this->effective_from)) {
            return false;
        }

        if ($this->effective_until && $date->gt($this->effective_until)) {
            return false;
        }

        $dayName = strtolower($date->format('l'));
        return in_array($dayName, $this->operating_days);
    }

    public function operatesOnDay(string $day): bool
    {
        return in_array(strtolower($day), $this->operating_days);
    }

    public static function calculateFlightDetails(Airport $origin, Airport $destination, AircraftBaseType $aircraftType): array
    {
        return AircraftFlight::calculateFlightTime($origin, $destination, $aircraftType);
    }

    /**
     * Check if two time ranges overlap
     */
    public static function timesOverlap(string $start1, string $end1, string $start2, string $end2): bool
    {
        $start1Min = self::parseTimeToMinutes($start1);
        $end1Min = self::parseTimeToMinutes($end1);
        $start2Min = self::parseTimeToMinutes($start2);
        $end2Min = self::parseTimeToMinutes($end2);

        // Handle overnight ranges by extending end past midnight
        if ($end1Min <= $start1Min) {
            $end1Min += 24 * 60;
        }
        if ($end2Min <= $start2Min) {
            $end2Min += 24 * 60;
        }

        // Overlap if first starts before second ends AND first ends after second starts
        return ($start1Min < $end2Min) && ($end1Min > $start2Min);
    }

    /**
     * Check for scheduling conflicts on an aircraft for a specific time period
     */
    public static function hasSchedulingConflict($aircraft, string $departureTime, string $arrivalTime): array
    {
        $conflictingRoutes = $aircraft->routes()
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('effective_until')
                    ->orWhere('effective_until', '>=', now());
            })
            ->get()
            ->filter(function ($existingRoute) use ($departureTime, $arrivalTime) {
                return self::timesOverlap($departureTime, $arrivalTime, $existingRoute->departure_time, $existingRoute->arrival_time);
            });

        return [
            'hasConflict' => $conflictingRoutes->isNotEmpty(),
            'conflictingRoutes' => $conflictingRoutes,
            'conflictDetails' => $conflictingRoutes->map(function ($route) {
                return "{$route->originAirport->iata_code}-{$route->destinationAirport->iata_code} ({$route->departure_time}-{$route->arrival_time})";
            })->join(', ')
        ];
    }

    /**
     * Convert a time representation to minutes since midnight.
     * Accepts 'H:i', 'H:i:s', full datetime strings, or Carbon instances.
     */
    private static function parseTimeToMinutes($time): int
    {
        if ($time instanceof Carbon) {
            return ((int) $time->hour) * 60 + ((int) $time->minute);
        }

        if (is_string($time)) {
            $value = trim($time);
            // Fast-path for HH:MM or H:MM (optional seconds)
            if (preg_match('/^\d{1,2}:\d{2}(:\d{2})?$/', $value)) {
                $parts = explode(':', $value);
                $hours = (int) ($parts[0] ?? 0);
                $minutes = (int) ($parts[1] ?? 0);
                return ($hours * 60) + $minutes;
            }

            // Fallback to Carbon parser for other formats
            try {
                $c = Carbon::parse($value);
                return ((int) $c->hour) * 60 + ((int) $c->minute);
            } catch (\Throwable $e) {
                // Swallow parse errors and fall through to default
            }
        }

        // Safe default to prevent exceptions upstream
        return 0;
    }

    public const DAYS_OF_WEEK = [
        'monday' => 'Monday',
        'tuesday' => 'Tuesday',
        'wednesday' => 'Wednesday',
        'thursday' => 'Thursday',
        'friday' => 'Friday',
        'saturday' => 'Saturday',
        'sunday' => 'Sunday',
    ];
}
