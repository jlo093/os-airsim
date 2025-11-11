<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $traffic_level
 */
class Airport extends Model
{
    protected $fillable = [
        'name',
        'iata_code',
        'icao_code',
        'city',
        'country_id',
        'latitude',
        'longitude',
        'timezone',
        'elevation_ft',
        'traffic_level',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'elevation_ft' => 'integer',
        'traffic_level' => 'integer',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function companies()
    {
        return $this->hasMany(Company::class, 'home_airport_id');
    }

    public function fees()
    {
        return $this->hasOne(AirportFee::class);
    }

    public function getFeesWithDefaults()
    {
        return $this->fees ?? new AirportFee(AirportFee::getDefaultFees());
    }

    public function runways()
    {
        return $this->hasMany(Runway::class);
    }

    public function slots()
    {
        return $this->hasMany(AirportSlot::class);
    }

    public function getTrafficLevel(): int
    {
        return $this->traffic_level ?? 5;
    }

    /**
     * Get the maximum runway length at this airport (active runways only).
     *
     * @return int|null Runway length in feet, or null if no active runways
     */
    public function getMaxRunwayLength(): ?int
    {
        return $this->runways()
            ->where('is_active', true)
            ->max('length_ft');
    }

    /**
     * Check if this airport can accommodate the given aircraft type based on runway length.
     *
     * @param AircraftBaseType $aircraftType
     * @return bool True if airport has a runway long enough for the aircraft
     */
    public function canAccommodateAircraft(AircraftBaseType $aircraftType): bool
    {
        // If aircraft has no runway requirement, it can use any airport
        if (is_null($aircraftType->minimum_runway_length_ft)) {
            return true;
        }

        $maxRunwayLength = $this->getMaxRunwayLength();

        // If airport has no active runways, no aircraft can land
        if (is_null($maxRunwayLength)) {
            return false;
        }

        return $maxRunwayLength >= $aircraftType->minimum_runway_length_ft;
    }
}
