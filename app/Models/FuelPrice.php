<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class FuelPrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'price_per_ton',
        'price_date',
        'source',
        'notes'
    ];

    protected $casts = [
        'price_date' => 'date',
        'price_per_ton' => 'decimal:2'
    ];

    /**
     * Get the current fuel price
     */
    public static function getCurrentPrice(): ?self
    {
        return static::latest('price_date')->first();
    }

    /**
     * Get price history for the last X days
     */
    public static function getPriceHistory(int $days = 90): \Illuminate\Database\Eloquent\Collection
    {
        return static::where('price_date', '>=', now()->subDays($days))
            ->orderBy('price_date')
            ->get();
    }

    /**
     * Get price trend (positive = increasing, negative = decreasing)
     */
    public static function getPriceTrend(int $days = 30): float
    {
        $recent = static::where('price_date', '>=', now()->subDays($days))->orderBy('price_date')->get();
        
        if ($recent->count() < 2) {
            return 0;
        }

        $first = $recent->first()->price_per_ton;
        $last = $recent->last()->price_per_ton;
        
        return ($last - $first) / $first;
    }

    /**
     * Get formatted price per ton
     */
    public function getFormattedPriceAttribute(): string
    {
        return '$' . number_format($this->price_per_ton, 2) . '/ton';
    }

    /**
     * Get price change from previous day
     */
    public function getPriceChangeAttribute(): ?float
    {
        $previous = static::where('price_date', '<', $this->price_date)
            ->orderBy('price_date', 'desc')
            ->first();
        
        if (!$previous) {
            return null;
        }
        
        return $this->price_per_ton - $previous->price_per_ton;
    }

    /**
     * Get formatted price change
     */
    public function getFormattedPriceChangeAttribute(): string
    {
        $change = $this->price_change;
        if ($change === null) {
            return 'N/A';
        }
        
        $sign = $change >= 0 ? '+' : '';
        return $sign . '$' . number_format($change, 2);
    }

    /**
     * Get price change percentage
     */
    public function getPriceChangePercentageAttribute(): ?float
    {
        $change = $this->price_change;
        if ($change === null) {
            return null;
        }
        
        $previous = static::where('price_date', '<', $this->price_date)
            ->orderBy('price_date', 'desc')
            ->first();
        
        if (!$previous) {
            return null;
        }
        
        return ($change / $previous->price_per_ton) * 100;
    }
}
