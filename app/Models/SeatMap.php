<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SeatMap extends Model
{
    protected $fillable = [
        'user_id',
        'aircraft_base_type_id',
        'name',
        'description',
        'is_default',
        'is_active',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function aircraftBaseType(): BelongsTo
    {
        return $this->belongsTo(AircraftBaseType::class);
    }

    public function aircraft(): HasMany
    {
        return $this->hasMany(Aircraft::class);
    }

    public function configurations(): HasMany
    {
        return $this->hasMany(SeatMapConfiguration::class);
    }

    public function getTotalSeatsAttribute(): int
    {
        return $this->configurations->sum('seat_count');
    }

    public function getTotalSpaceUsedAttribute(): float
    {
        return $this->configurations->sum(function ($config) {
            return $config->seat_count * $config->seatType->space_factor;
        });
    }

    public function getSeatsByClassAttribute(): array
    {
        return $this->configurations()
            ->with('seatType')
            ->get()
            ->groupBy('seatType.class')
            ->map(function ($configs) {
                return $configs->sum('seat_count');
            })
            ->toArray();
    }

    public function getTotalCostAttribute(): float
    {
        return $this->configurations->sum(function ($config) {
            return $config->seat_count * $config->seatType->unit_cost;
        });
    }
}
