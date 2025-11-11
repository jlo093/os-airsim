<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class FuelHedgingContract extends Model
{
    protected $fillable = [
        'company_id',
        'contract_type',
        'fuel_type',
        'region',
        'quantity_kg',
        'hedged_price_per_kg',
        'total_value',
        'premium_paid',
        'start_date',
        'end_date',
        'settlement_date',
        'status',
        'counterparty',
        'strike_price',
        'option_type',
        'notional_value',
        'margin_requirement',
        'unrealized_pnl',
        'realized_pnl',
        'terms',
        'notes',
    ];

    protected $casts = [
        'quantity_kg' => 'decimal:2',
        'hedged_price_per_kg' => 'decimal:4',
        'total_value' => 'decimal:2',
        'premium_paid' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'settlement_date' => 'date',
        'strike_price' => 'decimal:4',
        'notional_value' => 'decimal:2',
        'margin_requirement' => 'decimal:2',
        'unrealized_pnl' => 'decimal:2',
        'realized_pnl' => 'decimal:2',
        'terms' => 'array',
    ];

    // Contract types
    public const CONTRACT_TYPES = [
        'futures' => 'Futures Contract',
        'options' => 'Options Contract',
        'swaps' => 'Swap Contract',
        'forwards' => 'Forward Contract',
        'caps' => 'Cap Contract',
        'floors' => 'Floor Contract',
        'collars' => 'Collar Contract',
    ];

    // Option types
    public const OPTION_TYPES = [
        'call' => 'Call Option',
        'put' => 'Put Option',
    ];

    // Status values
    public const STATUSES = [
        'active' => 'Active',
        'expired' => 'Expired',
        'settled' => 'Settled',
        'cancelled' => 'Cancelled',
        'pending' => 'Pending',
    ];

    /**
     * Get the company that owns this contract
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get all transactions related to this contract
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(FuelHedgingTransaction::class);
    }

    /**
     * Check if contract is active
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if contract is expired
     */
    public function isExpired(): bool
    {
        return $this->status === 'expired' || $this->end_date < now();
    }

    /**
     * Check if contract is settled
     */
    public function isSettled(): bool
    {
        return $this->status === 'settled';
    }

    /**
     * Get days until expiration
     */
    public function getDaysUntilExpiration(): int
    {
        return max(0, now()->diffInDays($this->end_date, false));
    }

    /**
     * Get contract duration in months
     */
    public function getDurationInMonths(): int
    {
        return $this->start_date->diffInMonths($this->end_date);
    }

    /**
     * Calculate current market value
     */
    public function calculateMarketValue(): float
    {
        $currentPrice = FuelPrice::getCurrentPrice($this->fuel_type, $this->region);
        
        if (!$currentPrice) {
            return $this->total_value;
        }

        $marketValue = $this->quantity_kg * $currentPrice->price_per_kg;
        
        // Adjust for contract type
        switch ($this->contract_type) {
            case 'futures':
            case 'forwards':
                return $marketValue;
            case 'options':
                if ($this->option_type === 'call') {
                    $intrinsicValue = max(0, $currentPrice->price_per_kg - $this->strike_price);
                    return $intrinsicValue * $this->quantity_kg;
                } else {
                    $intrinsicValue = max(0, $this->strike_price - $currentPrice->price_per_kg);
                    return $intrinsicValue * $this->quantity_kg;
                }
            case 'swaps':
                return $this->total_value; // Swaps don't have market value until settlement
            default:
                return $marketValue;
        }
    }

    /**
     * Calculate unrealized P&L
     */
    public function calculateUnrealizedPnL(): float
    {
        $marketValue = $this->calculateMarketValue();
        
        switch ($this->contract_type) {
            case 'futures':
            case 'forwards':
                return $marketValue - $this->total_value;
            case 'options':
                return $marketValue - $this->premium_paid;
            case 'swaps':
                return $this->unrealized_pnl; // Swaps P&L is calculated differently
            default:
                return $marketValue - $this->total_value;
        }
    }

    /**
     * Get hedge effectiveness ratio
     */
    public function getHedgeEffectiveness(): float
    {
        if ($this->unrealized_pnl == 0) {
            return 1.0;
        }

        $currentPrice = FuelPrice::getCurrentPrice($this->fuel_type, $this->region);
        if (!$currentPrice) {
            return 0.0;
        }

        $priceChange = $currentPrice->price_per_kg - $this->hedged_price_per_kg;
        $hedgeGain = $this->unrealized_pnl;
        
        if ($priceChange == 0) {
            return 1.0;
        }

        $theoreticalGain = $priceChange * $this->quantity_kg;
        
        return min(1.0, abs($hedgeGain / $theoreticalGain));
    }

    /**
     * Get contract type label
     */
    public function getContractTypeLabelAttribute(): string
    {
        return self::CONTRACT_TYPES[$this->contract_type] ?? $this->contract_type;
    }

    /**
     * Get option type label
     */
    public function getOptionTypeLabelAttribute(): string
    {
        if ($this->contract_type !== 'options') {
            return '';
        }
        
        return self::OPTION_TYPES[$this->option_type] ?? $this->option_type;
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    /**
     * Get formatted hedged price
     */
    public function getFormattedHedgedPriceAttribute(): string
    {
        return '$' . number_format($this->hedged_price_per_kg, 4);
    }

    /**
     * Get formatted total value
     */
    public function getFormattedTotalValueAttribute(): string
    {
        return '$' . number_format($this->total_value, 2);
    }

    /**
     * Scope for active contracts
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for expired contracts
     */
    public function scopeExpired($query)
    {
        return $query->where('status', 'expired')->orWhere('end_date', '<', now());
    }

    /**
     * Scope for contracts by type
     */
    public function scopeByType($query, string $type)
    {
        return $query->where('contract_type', $type);
    }

    /**
     * Scope for contracts expiring soon
     */
    public function scopeExpiringSoon($query, int $days = 30)
    {
        return $query->where('end_date', '<=', now()->addDays($days))
                    ->where('status', 'active');
    }
}
