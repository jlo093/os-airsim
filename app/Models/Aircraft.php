<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $current_scheduled_flight_id
 * @property int $current_airport_id
 * @property string $registration
 */
class Aircraft extends Model
{
    protected $fillable = [
        'company_id',
        'base_type_id',
        'registration',
        'purchase_price',
        'current_airport_id',
        'current_scheduled_flight_id',
        'status',
        'for_sale',
        'sale_price',
        'ownership_type',
        'weekly_lease_rate',
        'lease_start_date',
        'lease_end_date',
        'next_payment_due',
        'lease_term_weeks',
        'seat_map_id',
        'total_flight_hours',
        'last_a_check',
        'last_b_check',
        'last_c_check',
        'last_d_check',
        'needs_maintenance',
        'maintenance_due_date',
        'maintenance_notes',
    ];

    protected function casts(): array
    {
        return [
            'purchase_price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'for_sale' => 'boolean',
            'weekly_lease_rate' => 'decimal:2',
            'lease_start_date' => 'date',
            'lease_end_date' => 'date',
            'next_payment_due' => 'date',
            'total_flight_hours' => 'decimal:2',
            'last_a_check' => 'datetime',
            'last_b_check' => 'datetime',
            'last_c_check' => 'datetime',
            'last_d_check' => 'datetime',
            'needs_maintenance' => 'boolean',
            'maintenance_due_date' => 'datetime',
        ];
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function baseType()
    {
        return $this->belongsTo(AircraftBaseType::class, 'base_type_id');
    }

    public function currentAirport()
    {
        return $this->belongsTo(Airport::class, 'current_airport_id');
    }

    public function routes()
    {
        return $this->hasMany(Route::class);
    }

    public function scheduledFlights()
    {
        return $this->hasMany(ScheduledFlight::class);
    }

    public function currentScheduledFlight()
    {
        return $this->belongsTo(ScheduledFlight::class, 'current_scheduled_flight_id');
    }

    public function getFullNameAttribute(): string
    {
        return $this->baseType->full_name . ' (' . $this->registration . ')';
    }

    public function isAvailableForSale(): bool
    {
        return $this->for_sale && $this->status === 'on_ground';
    }

    public function leasePayments()
    {
        return $this->hasMany(AircraftLeasePayment::class);
    }

    public function isLeased(): bool
    {
        return $this->ownership_type === 'leased';
    }

    public function isPurchased(): bool
    {
        return $this->ownership_type === 'purchased';
    }

    public function isLeaseActive(): bool
    {
        return $this->isLeased() &&
            $this->lease_end_date &&
            $this->lease_end_date->isFuture();
    }

    public function getDaysUntilLeaseExpiry(): int
    {
        if (!$this->isLeased() || !$this->lease_end_date) {
            return 0;
        }

        return now()->diffInDays($this->lease_end_date, false);
    }

    public function canBeListedForSale(): bool
    {
        return $this->isPurchased() && $this->status === 'on_ground';
    }

    public function canBeTerminated(): bool
    {
        return $this->isLeased() && $this->isLeaseActive();
    }

    public function seatMap()
    {
        return $this->belongsTo(SeatMap::class);
    }

    public function getPassengerCapacityAttribute(): int
    {
        if ($this->seatMap) {
            return $this->seatMap->total_seats;
        }

        return $this->baseType->passenger_capacity;
    }

    public function getSeatsByClassAttribute(): array
    {
        if ($this->seatMap) {
            return $this->seatMap->seats_by_class;
        }

        return ['economy' => $this->baseType->passenger_capacity];
    }

    // Legacy repositioning flights removed. Use scheduled flights only.
    public function activeFlight()
    {
        return $this->belongsTo(ScheduledFlight::class, 'current_scheduled_flight_id');
    }

    public function isOnFlight(): bool
    {
        return $this->activeFlight()->exists();
    }

    public function canBeRelocated(): bool
    {
        return $this->status === 'on_ground' && !$this->isOnFlight();
    }

    /**
     * Get the current maintenance provider for this aircraft's company
     */
    public function getMaintenanceProvider()
    {
        $selection = $this->company->getOrCreateMaintenanceProviderSelection();
        return $selection ? $selection->maintenanceProvider : null;
    }

    /**
     * Add flight hours to the aircraft
     */
    public function addFlightHours(float $hours): void
    {
        $this->increment('total_flight_hours', $hours);
        $this->checkMaintenanceRequirements();
    }

    /**
     * Check if maintenance is required based on flight hours and intervals
     */
    public function checkMaintenanceRequirements(): void
    {
        $provider = $this->getMaintenanceProvider();
        if (!$provider) {
            return;
        }

        $nextCheck = $provider->getNextCheckDue($this->total_flight_hours);

        $this->update([
            'needs_maintenance' => $nextCheck['hours_until_due'] <= 0,
            'maintenance_due_date' => $nextCheck['hours_until_due'] <= 0 ? now() : null,
        ]);
    }

    /**
     * Perform a maintenance check
     */
    public function performMaintenanceCheck(string $checkType): void
    {
        $checkField = 'last_' . strtolower($checkType) . '_check';

        $this->update([
            $checkField => now(),
            'needs_maintenance' => false,
            'maintenance_due_date' => null,
            'maintenance_notes' => "Completed {$checkType} check on " . now()->format('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Get maintenance status information
     */
    public function getMaintenanceStatus(): array
    {
        $provider = $this->getMaintenanceProvider();
        $totalFlightHours = $this->total_flight_hours ?? 0;

        if (!$provider) {
            return [
                'provider' => null,
                'next_check_type' => null,
                'hours_until_due' => null,
                'needs_maintenance' => false,
                'total_flight_hours' => $totalFlightHours,
                'maintenance_due_date' => null,
                'status' => 'no_provider',
                'last_checks' => [
                    'A' => $this->last_a_check,
                    'B' => $this->last_b_check,
                    'C' => $this->last_c_check,
                    'D' => $this->last_d_check,
                ],
            ];
        }

        $nextCheck = $provider->getNextCheckDue($totalFlightHours);

        return [
            'provider' => $provider,
            'next_check_type' => $nextCheck['next_check_type'],
            'hours_until_due' => $nextCheck['hours_until_due'],
            'needs_maintenance' => $this->needs_maintenance,
            'total_flight_hours' => $totalFlightHours,
            'maintenance_due_date' => $this->maintenance_due_date,
            'status' => $this->needs_maintenance ? 'due' : 'ok',
            'last_checks' => [
                'A' => $this->last_a_check,
                'B' => $this->last_b_check,
                'C' => $this->last_c_check,
                'D' => $this->last_d_check,
            ],
        ];
    }

    /**
     * Calculate maintenance cost for a given flight time
     */
    public function calculateMaintenanceCost(float $flightHours): float
    {
        $provider = $this->getMaintenanceProvider();
        return $provider ? $provider->calculateMaintenanceCost($flightHours) : 0;
    }
}
