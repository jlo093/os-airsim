<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FareBucket extends Model
{
    protected $fillable = [
        'fare_structure_id',
        'bucket_code',
        'seat_class',
        'fare_type',
        'price_usd',
        'availability',
        'priority',
        'is_active',
        'restrictions',
        'description',
    ];

    protected $casts = [
        'price_usd' => 'decimal:2',
        'availability' => 'integer',
        'priority' => 'integer',
        'is_active' => 'boolean',
        'restrictions' => 'array',
    ];

    public function fareStructure(): BelongsTo
    {
        return $this->belongsTo(FareStructure::class);
    }

    // Standard fare bucket codes used in aviation
    public const BUCKET_CODES = [
        'F' => 'First Class - Full Fare',
        'A' => 'First Class - Discounted',
        'J' => 'Business Class - Full Fare',
        'C' => 'Business Class - Standard',
        'D' => 'Business Class - Discounted',
        'W' => 'Premium Economy - Full Fare',
        'S' => 'Premium Economy - Standard',
        'Y' => 'Economy - Full Fare/Flexible',
        'B' => 'Economy - Standard',
        'M' => 'Economy - Discounted',
        'H' => 'Economy - Deep Discount',
        'Q' => 'Economy - Super Saver',
        'T' => 'Economy - Advance Purchase',
        'L' => 'Economy - Lowest Fare',
    ];

    public const SEAT_CLASSES = [
        'economy' => 'Economy',
        'premium_economy' => 'Premium Economy',
        'business' => 'Business',
        'first' => 'First',
    ];

    public const FARE_TYPES = [
        'discounted' => 'Discounted',
        'standard' => 'Standard',
        'flex' => 'Flexible/Full Fare',
    ];

    public function getBucketDescriptionAttribute(): string
    {
        return self::BUCKET_CODES[$this->bucket_code] ?? "Custom fare bucket {$this->bucket_code}";
    }

    public function getSeatClassLabelAttribute(): string
    {
        return self::SEAT_CLASSES[$this->seat_class] ?? $this->seat_class;
    }

    public function getFareTypeLabelAttribute(): string
    {
        return self::FARE_TYPES[$this->fare_type] ?? $this->fare_type;
    }

    public function getFormattedPriceAttribute(): string
    {
        return '$' . number_format($this->price_usd, 2);
    }

    /**
     * Check if this bucket has availability
     */
    public function hasAvailability(int $quantity = 1): bool
    {
        return $this->is_active && $this->availability >= $quantity;
    }

    /**
     * Reduce availability when booking
     */
    public function reduceAvailability(int $quantity): bool
    {
        if (!$this->hasAvailability($quantity)) {
            return false;
        }

        $this->decrement('availability', $quantity);
        return true;
    }

    /**
     * Scope for active buckets
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for available buckets
     */
    public function scopeAvailable($query)
    {
        return $query->where('is_active', true)->where('availability', '>', 0);
    }

    /**
     * Scope for specific seat class
     */
    public function scopeForClass($query, string $seatClass)
    {
        return $query->where('seat_class', $seatClass);
    }

    /**
     * Scope ordered by booking priority
     */
    public function scopeByPriority($query)
    {
        return $query->orderBy('priority')->orderBy('price_usd');
    }
}
