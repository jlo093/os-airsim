<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SeatType extends Model
{
    protected $fillable = [
        'name',
        'class',
        'description',
        'space_factor',
        'price_multiplier',
        'unit_cost',
        'comfort_ratings',
        'is_active',
    ];

    protected $casts = [
        'space_factor' => 'decimal:2',
        'price_multiplier' => 'decimal:2',
        'unit_cost' => 'decimal:2',
        'comfort_ratings' => 'array',
        'is_active' => 'boolean',
    ];

    public function seatMapConfigurations(): HasMany
    {
        return $this->hasMany(SeatMapConfiguration::class);
    }

    public const CLASSES = [
        'economy' => 'Economy',
        'premium_economy' => 'Premium Economy',
        'business' => 'Business',
        'first' => 'First',
    ];

    public function getClassLabelAttribute(): string
    {
        return self::CLASSES[$this->class] ?? $this->class;
    }

    public const DISTANCE_CATEGORIES = [
        'short' => 'Short Haul (< 1500 km)',
        'medium' => 'Medium Haul (1500-4000 km)',
        'long' => 'Long Haul (> 4000 km)',
    ];

    /**
     * Get comfort rating for a specific fare class and distance
     */
    public function getComfortRating(string $fareClass, string $distance): ?int
    {
        return $this->comfort_ratings[$fareClass][$distance] ?? null;
    }

    /**
     * Set comfort rating for a specific fare class and distance
     */
    public function setComfortRating(string $fareClass, string $distance, int $rating): void
    {
        $ratings = $this->comfort_ratings ?? [];
        $ratings[$fareClass][$distance] = max(1, min(10, $rating)); // Clamp between 1-10
        $this->comfort_ratings = $ratings;
    }
}
