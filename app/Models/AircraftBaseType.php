<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class AircraftBaseType extends Model implements HasMedia
{
    use InteractsWithMedia;
    protected $fillable = [
        'manufacturer_id',
        'iata_code',
        'icao_code',
        'model_name',
        'passenger_capacity',
        'fuel_consumption_per_hour',
        'range_nm',
        'mtow_tonnes',
        'list_price',
        'construction_start_year',
        'construction_end_year',
    ];

    protected function casts(): array
    {
        return [
            'fuel_consumption_per_hour' => 'decimal:2',
            'range_nm' => 'decimal:2',
            'mtow_tonnes' => 'decimal:2',
            'list_price' => 'decimal:2',
        ];
    }

    public function manufacturer()
    {
        return $this->belongsTo(AircraftManufacturer::class);
    }

    public function aircraft()
    {
        return $this->hasMany(Aircraft::class, 'base_type_id');
    }

    public function crewRequirement()
    {
        return $this->hasOne(AircraftCrewRequirement::class);
    }

    public function isInProduction(): bool
    {
        return is_null($this->construction_end_year);
    }

    public function getFullNameAttribute(): string
    {
        return $this->manufacturer->name . ' ' . $this->model_name;
    }

    public function seatMaps()
    {
        return $this->hasMany(SeatMap::class);
    }

    public function getDefaultSeatMapAttribute()
    {
        return $this->seatMaps()->where('is_default', true)->first();
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('images')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->singleFile();
    }
}
