<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AircraftCrewRequirement extends Model
{
    protected $fillable = [
        'aircraft_base_type_id',
        'captains_required',
        'first_officers_required',
        'flight_attendants_required',
    ];

    protected $casts = [
        'captains_required' => 'integer',
        'first_officers_required' => 'integer',
        'flight_attendants_required' => 'integer',
    ];

    public function aircraftBaseType(): BelongsTo
    {
        return $this->belongsTo(AircraftBaseType::class);
    }

    /**
     * Get total crew required for this aircraft type
     */
    public function getTotalCrewRequiredAttribute(): int
    {
        return $this->captains_required + $this->first_officers_required + $this->flight_attendants_required;
    }

    /**
     * Get crew requirements as array
     */
    public function getCrewBreakdownAttribute(): array
    {
        return [
            'captain' => $this->captains_required,
            'first_officer' => $this->first_officers_required,
            'flight_attendant' => $this->flight_attendants_required,
        ];
    }
}
