<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FareStructure extends Model
{
    protected $fillable = [
        'company_id',
        'origin_airport_id', // Deprecated - use originAirports relationship
        'destination_airport_id', // Deprecated - use destinationAirports relationship
        'name',
        'description',
        'is_active',
        'is_template',
        'template_name',
        'route_type',
        'allows_stopovers',
        'max_stopovers',
        'route_restrictions',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_template' => 'boolean',
        'allows_stopovers' => 'boolean',
        'route_restrictions' => 'array',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    // Legacy single airport relationships (for backward compatibility)
    public function originAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'origin_airport_id');
    }

    public function destinationAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'destination_airport_id');
    }

    // New many-to-many relationships
    public function originAirports(): BelongsToMany
    {
        return $this->belongsToMany(Airport::class, 'fare_structure_origin_airports');
    }

    public function destinationAirports(): BelongsToMany
    {
        return $this->belongsToMany(Airport::class, 'fare_structure_destination_airports');
    }

    public function viaAirports(): BelongsToMany
    {
        return $this->belongsToMany(Airport::class, 'fare_structure_via_airports')
            ->withPivot('sequence_order')
            ->orderByPivot('sequence_order');
    }

    public function fareBuckets(): HasMany
    {
        return $this->hasMany(FareBucket::class);
    }

    public function activeBuckets(): HasMany
    {
        return $this->hasMany(FareBucket::class)->where('is_active', true)->orderBy('priority');
    }

    public function getRouteCodeAttribute(): string
    {
        // For backward compatibility, try legacy fields first
        if ($this->origin_airport_id && $this->destination_airport_id) {
            return $this->originAirport->iata_code . '-' . $this->destinationAirport->iata_code;
        }
        
        // Use new many-to-many relationships
        $origins = $this->originAirports->pluck('iata_code')->join(',');
        $destinations = $this->destinationAirports->pluck('iata_code')->join(',');
        $via = $this->viaAirports->pluck('iata_code')->join(',');
        
        $routeCode = "({$origins})-({$destinations})";
        if (!empty($via)) {
            $routeCode = "({$origins})-[{$via}]-({$destinations})";
        }
        
        return $routeCode;
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->name ?: $this->route_code;
    }

    /**
     * Get buckets grouped by seat class
     */
    public function getBucketsByClassAttribute(): array
    {
        return $this->activeBuckets
            ->groupBy('seat_class')
            ->map(function ($buckets) {
                return $buckets->sortBy('priority');
            })
            ->toArray();
    }

    /**
     * Get the lowest fare for a specific class
     */
    public function getLowestFare(string $seatClass): ?FareBucket
    {
        return $this->activeBuckets()
            ->where('seat_class', $seatClass)
            ->orderBy('price_usd')
            ->first();
    }

    /**
     * Get available buckets for a specific class
     */
    public function getAvailableBuckets(string $seatClass): \Illuminate\Database\Eloquent\Collection
    {
        // Availability is computed on the fly; return all active buckets for the class
        return $this->activeBuckets()
            ->where('seat_class', $seatClass)
            ->get();
    }

    /**
     * Dynamically select a fare bucket for a flight and class based on current load and timing.
     * Availability is computed on the fly from class capacity and existing bookings.
     */
    public function selectBucketForFlight(ScheduledFlight $flight, string $seatClass, int $quantity = 1, ?int $daysBeforeDeparture = null): ?FareBucket
    {
        $buckets = $this->activeBuckets()
            ->where('seat_class', $seatClass)
            ->orderBy('price_usd')
            ->get();

        if ($buckets->isEmpty()) {
            return null;
        }

        // Compute class-level load factor
        $capacity = (int) ($flight->{$seatClass . '_capacity'} ?? 0);
        if ($capacity <= 0) {
            return null;
        }

        // Booked seats derived from bookings breakdown if available; fallback to legacy counters
        $bookedFromBreakdown = $flight->seats_booked[$seatClass] ?? null;
        $legacyBooked = (int) ($flight->{$seatClass . '_booked'} ?? 0);
        $booked = $bookedFromBreakdown !== null ? (int) $bookedFromBreakdown : $legacyBooked;
        $loadFactor = max(0.0, min(1.0, $capacity > 0 ? ($booked / $capacity) : 0.0));

        // Time proximity factor (if not provided, estimate relative to 120-day window)
        if ($daysBeforeDeparture === null && $flight->flight_date) {
            $daysBeforeDeparture = max(0, now()->diffInDays($flight->flight_date, false));
        }
        $timePressure = $daysBeforeDeparture !== null ? (1.0 - max(0.0, min(1.0, $daysBeforeDeparture / 120.0))) : 0.0;

        // Progress from cheapest to most expensive based on load and time pressure
        $progress = max($loadFactor, $timePressure);
        $index = (int) floor($progress * max(0, ($buckets->count() - 1)));
        $index = max(0, min($index, $buckets->count() - 1));

        return $buckets->values()->get($index);
    }

    /**
     * Create a copy of this fare structure (for templates)
     */
    public function createCopy(array $overrides = []): self
    {
        $copy = $this->replicate(['id', 'created_at', 'updated_at']);
        $copy->fill($overrides);
        $copy->is_template = false;
        $copy->template_name = null;
        $copy->save();

        // Copy all fare buckets
        foreach ($this->fareBuckets as $bucket) {
            $bucketCopy = $bucket->replicate(['id', 'fare_structure_id', 'created_at', 'updated_at']);
            $bucketCopy->fare_structure_id = $copy->id;
            $bucketCopy->save();
        }

        return $copy;
    }

    /**
     * Scope for active fare structures
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for templates
     */
    public function scopeTemplates($query)
    {
        return $query->where('is_template', true);
    }

    /**
     * Scope for specific company
     */
    public function scopeForCompany($query, $companyId)
    {
        return $query->where('company_id', $companyId);
    }

    /**
     * Check if this fare structure applies to a specific route
     */
    public function appliesTo(int $originAirportId, int $destinationAirportId, array $viaAirportIds = []): bool
    {
        // Check legacy format first
        if ($this->origin_airport_id && $this->destination_airport_id) {
            return $this->origin_airport_id === $originAirportId && 
                   $this->destination_airport_id === $destinationAirportId;
        }
        
        // Check new multi-airport format
        $originMatch = $this->originAirports->contains($originAirportId);
        $destinationMatch = $this->destinationAirports->contains($destinationAirportId);
        
        if (!$originMatch || !$destinationMatch) {
            return false;
        }
        
        // Check via airports if specified
        if (!empty($viaAirportIds)) {
            $fareViaAirports = $this->viaAirports->pluck('id')->toArray();
            
            // If fare structure has via airports, route must match them
            if (!empty($fareViaAirports)) {
                return array_diff($viaAirportIds, $fareViaAirports) === [] &&
                       array_diff($fareViaAirports, $viaAirportIds) === [];
            }
            
            // If route has via airports but fare doesn't allow stopovers
            if (!$this->allows_stopovers) {
                return false;
            }
        }
        
        return true;
    }

    /**
     * Get all valid routes for this fare structure
     */
    public function getValidRoutesAttribute(): array
    {
        $routes = [];
        
        // Legacy format
        if ($this->origin_airport_id && $this->destination_airport_id) {
            return [[
                'origin' => $this->originAirport,
                'destination' => $this->destinationAirport,
                'via' => []
            ]];
        }
        
        // New multi-airport format
        foreach ($this->originAirports as $origin) {
            foreach ($this->destinationAirports as $destination) {
                $routes[] = [
                    'origin' => $origin,
                    'destination' => $destination,
                    'via' => $this->viaAirports->toArray()
                ];
            }
        }
        
        return $routes;
    }

    /**
     * Sync airports for this fare structure
     */
    public function syncAirports(array $originIds, array $destinationIds, array $viaData = []): void
    {
        $this->originAirports()->sync($originIds);
        $this->destinationAirports()->sync($destinationIds);
        
        // Via airports with sequence order
        $viaSync = [];
        foreach ($viaData as $index => $airportId) {
            $viaSync[$airportId] = ['sequence_order' => $index + 1];
        }
        $this->viaAirports()->sync($viaSync);
        
        // Clear legacy fields when using new system
        if (!empty($originIds) || !empty($destinationIds)) {
            $this->update([
                'origin_airport_id' => null,
                'destination_airport_id' => null
            ]);
        }
    }

    /**
     * Get formatted route description
     */
    public function getRouteDescriptionAttribute(): string
    {
        if ($this->origin_airport_id && $this->destination_airport_id) {
            return $this->originAirport->name . ' → ' . $this->destinationAirport->name;
        }
        
        $origins = $this->originAirports->pluck('name')->join(', ');
        $destinations = $this->destinationAirports->pluck('name')->join(', ');
        $via = $this->viaAirports->pluck('name')->join(' → ');
        
        $description = $origins . ' → ' . $destinations;
        if (!empty($via)) {
            $description = $origins . ' → ' . $via . ' → ' . $destinations;
        }
        
        return $description;
    }

    /**
     * Determine if this fare structure covers a specific route leg (including connections).
     * A leg can be:
     * - direct: origin -> destination
     * - first connection: any origin -> first via airport
     * - intermediate connection: via[i] -> via[i+1]
     * - final connection: last via airport -> any destination
     */
    public function coversRouteLeg(int $originAirportId, int $destinationAirportId): bool
    {
        // Legacy format supports only direct origin-destination matching
        if ($this->origin_airport_id && $this->destination_airport_id) {
            return $this->origin_airport_id === $originAirportId &&
                   $this->destination_airport_id === $destinationAirportId;
        }

        $originIds = $this->originAirports->pluck('id')->toArray();
        $destinationIds = $this->destinationAirports->pluck('id')->toArray();
        $via = $this->viaAirports; // ordered by sequence_order

        // Direct origin -> destination
        if (in_array($originAirportId, $originIds, true) && in_array($destinationAirportId, $destinationIds, true)) {
            return true;
        }

        // Origin -> first via
        if ($via->isNotEmpty() && in_array($originAirportId, $originIds, true) && $via->first()->id === $destinationAirportId) {
            return true;
        }

        // Intermediate via legs
        for ($i = 0; $i < ($via->count() - 1); $i++) {
            if ($via[$i]->id === $originAirportId && $via[$i + 1]->id === $destinationAirportId) {
                return true;
            }
        }

        // Last via -> destination
        if ($via->isNotEmpty() && $via->last()->id === $originAirportId && in_array($destinationAirportId, $destinationIds, true)) {
            return true;
        }

        return false;
    }
}
