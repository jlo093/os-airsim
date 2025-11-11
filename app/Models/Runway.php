<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Runway extends Model
{
    protected $fillable = [
        'airport_id',
        'designator',
        'length_ft',
        'width_ft',
        'surface_type',
        'heading_degrees',
        'elevation_ft',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'length_ft' => 'integer',
        'width_ft' => 'integer',
        'heading_degrees' => 'decimal:2',
        'elevation_ft' => 'integer',
        'is_active' => 'boolean',
    ];

    public function airport()
    {
        return $this->belongsTo(Airport::class);
    }

    protected static function booted()
    {
        static::saved(function (Runway $runway) {
            // Update airport slot capacity when runway status changes
            if ($runway->wasChanged('is_active')) {
                app(\App\Services\AirportSlotService::class)->updateAirportCapacity(
                    $runway->airport, 
                    now()->startOfDay()
                );
            }
        });

        static::deleted(function (Runway $runway) {
            // Update airport slot capacity when runway is deleted
            app(\App\Services\AirportSlotService::class)->updateAirportCapacity(
                $runway->airport, 
                now()->startOfDay()
            );
        });
    }
}
