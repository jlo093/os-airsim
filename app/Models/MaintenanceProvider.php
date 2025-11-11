<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class MaintenanceProvider extends Model
{
    protected $fillable = [
        'name',
        'description',
        'maintenance_reserve_rate_per_hour', // Rate per flight hour in USD
        'is_default', // Whether this is the default provider for new companies
        'check_a_duration_hours', // Duration required for A-check in hours
        'check_b_duration_hours', // Duration required for B-check in hours
        'check_c_duration_hours', // Duration required for C-check in hours
        'check_d_duration_hours', // Duration required for D-check in hours
        'check_a_interval_hours', // Interval between A-checks in flight hours
        'check_b_interval_hours', // Interval between B-checks in flight hours
        'check_c_interval_hours', // Interval between C-checks in flight hours
        'check_d_interval_hours', // Interval between D-checks in flight hours
    ];

    protected $casts = [
        'maintenance_reserve_rate_per_hour' => 'decimal:2',
        'is_default' => 'boolean',
        'check_a_duration_hours' => 'integer',
        'check_b_duration_hours' => 'integer',
        'check_c_duration_hours' => 'integer',
        'check_d_duration_hours' => 'integer',
        'check_a_interval_hours' => 'integer',
        'check_b_interval_hours' => 'integer',
        'check_c_interval_hours' => 'integer',
        'check_d_interval_hours' => 'integer',
    ];

    /**
     * Hangar airports where this provider can perform major checks (B/C/D)
     */
    public function hangarAirports(): BelongsToMany
    {
        return $this->belongsToMany(Airport::class, 'maintenance_provider_airports')
                    ->withPivot('check_types_supported')
                    ->withTimestamps();
    }

    /**
     * Companies using this maintenance provider
     */
    public function companies()
    {
        return $this->hasMany(CompanyMaintenanceProvider::class);
    }

    /**
     * Get the maintenance cost for a given number of flight hours
     */
    public function calculateMaintenanceCost(float $flightHours): float
    {
        return $flightHours * $this->maintenance_reserve_rate_per_hour;
    }

    /**
     * Check if this provider can perform a specific check type at an airport
     */
    public function canPerformCheckAtAirport(string $checkType, int $airportId): bool
    {
        $airport = $this->hangarAirports()->where('airport_id', $airportId)->first();

        if (!$airport) {
            return false;
        }

        $supportedChecks = json_decode($airport->pivot->check_types_supported, true) ?? [];

        return in_array($checkType, $supportedChecks);
    }

    /**
     * Get the next check due for an aircraft based on current flight hours
     */
    public function getNextCheckDue(float $currentFlightHours): array
    {
        $checks = [
            'A' => [
                'interval' => $this->check_a_interval_hours,
                'duration' => $this->check_a_duration_hours,
            ],
            'B' => [
                'interval' => $this->check_b_interval_hours,
                'duration' => $this->check_b_duration_hours,
            ],
            'C' => [
                'interval' => $this->check_c_interval_hours,
                'duration' => $this->check_c_duration_hours,
            ],
            'D' => [
                'interval' => $this->check_d_interval_hours,
                'duration' => $this->check_d_duration_hours,
            ],
        ];

        // Calculate next due hours for each check type
        foreach ($checks as $type => &$check) {
            $interval = (float) $check['interval'];
            $modulo = fmod($currentFlightHours, $interval);

            // If modulo is 0 (or very close to 0), the check is exactly due
            if (abs($modulo) < 0.01) {
                $check['next_due'] = 0.0;
            } else {
                $check['next_due'] = $interval - $modulo;
            }
        }
        unset($check); // Break reference

        // Find the check with the least hours until due
        $nextCheck = null;
        $minHoursUntilDue = PHP_FLOAT_MAX;

        foreach ($checks as $type => $check) {
            if ($check['next_due'] < $minHoursUntilDue) {
                $minHoursUntilDue = $check['next_due'];
                $nextCheck = $type;
            }
        }

        return [
            'next_check_type' => $nextCheck,
            'hours_until_due' => $minHoursUntilDue,
            'all_checks' => $checks,
        ];
    }

    /**
     * Get default provider for new companies
     */
    public static function getDefaultProvider()
    {
        return self::where('is_default', true)->first();
    }
}
