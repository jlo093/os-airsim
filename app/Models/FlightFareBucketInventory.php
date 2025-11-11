<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FlightFareBucketInventory extends Model
{
    protected $fillable = [
        'scheduled_flight_id',
        'fare_bucket_id',
        'initial_availability',
        'availability_remaining',
    ];

    protected $casts = [
        'initial_availability' => 'integer',
        'availability_remaining' => 'integer',
    ];

    public function scheduledFlight(): BelongsTo
    {
        return $this->belongsTo(ScheduledFlight::class);
    }

    public function fareBucket(): BelongsTo
    {
        return $this->belongsTo(FareBucket::class);
    }
}


