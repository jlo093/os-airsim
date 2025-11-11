<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FlightFareBucketBooking extends Model
{
    protected $fillable = [
        'scheduled_flight_id',
        'fare_bucket_id',
        'passengers_booked',
        'total_revenue',
        'booking_details',
    ];

    protected $casts = [
        'passengers_booked' => 'integer',
        'total_revenue' => 'decimal:2',
        'booking_details' => 'array',
    ];

    public function scheduledFlight(): BelongsTo
    {
        return $this->belongsTo(ScheduledFlight::class);
    }

    public function fareBucket(): BelongsTo
    {
        return $this->belongsTo(FareBucket::class);
    }

    /**
     * Get the average fare paid per passenger in this bucket
     */
    public function getAverageFareAttribute(): float
    {
        return $this->passengers_booked > 0 ? 
            round($this->total_revenue / $this->passengers_booked, 2) : 
            0;
    }

    /**
     * Get the seat class for this booking (from fare bucket)
     */
    public function getSeatClassAttribute(): string
    {
        return $this->fareBucket->seat_class;
    }

    /**
     * Scope for specific flight
     */
    public function scopeForFlight($query, $flightId)
    {
        return $query->where('scheduled_flight_id', $flightId);
    }

    /**
     * Scope for specific seat class
     */
    public function scopeForSeatClass($query, string $seatClass)
    {
        return $query->whereHas('fareBucket', function ($bucketQuery) use ($seatClass) {
            $bucketQuery->where('seat_class', $seatClass);
        });
    }
}
