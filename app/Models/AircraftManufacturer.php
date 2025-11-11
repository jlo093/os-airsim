<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AircraftManufacturer extends Model
{
    protected $fillable = [
        'name',
        'country_code',
        'headquarters_airport_id',
    ];

    public function headquartersAirport()
    {
        return $this->belongsTo(Airport::class, 'headquarters_airport_id');
    }

    public function aircraftBaseTypes()
    {
        return $this->hasMany(AircraftBaseType::class, 'manufacturer_id');
    }
}
