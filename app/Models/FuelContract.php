<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class FuelContract extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'supplier_name',
        'contract_length_months',
        'price_per_ton',
        'start_date',
        'end_date',
        'status',
        'notes'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'price_per_ton' => 'decimal:2'
    ];

    // Contract lengths available
    public const CONTRACT_LENGTHS = [
        1 => '1 Month',
        3 => '3 Months',
        6 => '6 Months',
        12 => '1 Year',
        18 => '18 Months',
        24 => '2 Years'
    ];

    // Contract statuses
    public const STATUSES = [
        'active' => 'Active',
        'expired' => 'Expired',
        'cancelled' => 'Cancelled'
    ];

    // Fake fuel suppliers
    public const SUPPLIERS = [
        'global_fuel_corp' => 'Global Fuel Corporation',
        'sky_energy_ltd' => 'Sky Energy Ltd',
        'aviation_petroleum' => 'Aviation Petroleum Co',
        'jet_fuel_plus' => 'Jet Fuel Plus',
        'aero_supply_group' => 'Aero Supply Group',
        'premium_fuels' => 'Premium Fuels Inc'
    ];

    /**
     * Get the company that owns this contract
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the fuel usage records for this contract
     */
    public function fuelUsage(): HasMany
    {
        return $this->hasMany(FuelUsage::class);
    }

    /**
     * Get formatted price per ton
     */
    public function getFormattedPriceAttribute(): string
    {
        return '$' . number_format($this->price_per_ton, 2) . '/ton';
    }

    /**
     * Get supplier display name
     */
    public function getSupplierDisplayNameAttribute(): string
    {
        return self::SUPPLIERS[$this->supplier_name] ?? $this->supplier_name;
    }

    /**
     * Get contract length display name
     */
    public function getContractLengthDisplayAttribute(): string
    {
        return self::CONTRACT_LENGTHS[$this->contract_length_months] ?? $this->contract_length_months . ' months';
    }

    /**
     * Get status display name
     */
    public function getStatusDisplayAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    /**
     * Check if contract is active
     */
    public function getIsActiveAttribute(): bool
    {
        return $this->status === 'active' && $this->end_date->isFuture();
    }

    /**
     * Check if contract is expired
     */
    public function getIsExpiredAttribute(): bool
    {
        return $this->end_date->isPast();
    }

    /**
     * Get days until expiration
     */
    public function getDaysUntilExpirationAttribute(): int
    {
        if ($this->is_expired) {
            return 0;
        }
        
        return now()->diffInDays($this->end_date, false);
    }

    /**
     * Get estimated monthly fuel cost (placeholder - will be calculated from actual usage)
     */
    public function getEstimatedMonthlyFuelCostAttribute(): float
    {
        // This is a placeholder - actual costs will be calculated from fuel usage records
        $estimatedMonthlyUsage = 100; // tonnes per month (placeholder)
        return $estimatedMonthlyUsage * $this->price_per_ton;
    }

    /**
     * Get formatted estimated monthly fuel cost
     */
    public function getFormattedEstimatedMonthlyFuelCostAttribute(): string
    {
        return '$' . number_format($this->estimated_monthly_fuel_cost, 2);
    }

    /**
     * Get actual total fuel usage during contract period
     */
    public function getActualTotalUsageAttribute(): float
    {
        return $this->fuelUsage()
            ->whereBetween('usage_date', [$this->start_date, $this->end_date])
            ->sum('quantity_tonnes');
    }

    /**
     * Get actual total cost during contract period
     */
    public function getActualTotalCostAttribute(): float
    {
        return $this->fuelUsage()
            ->whereBetween('usage_date', [$this->start_date, $this->end_date])
            ->sum('total_cost');
    }

    /**
     * Get actual monthly fuel cost based on usage
     */
    public function getActualMonthlyFuelCostAttribute(): float
    {
        $months = $this->start_date->diffInMonths($this->end_date) + 1;
        return $this->actual_total_cost / max($months, 1);
    }

    /**
     * Get formatted actual monthly fuel cost
     */
    public function getFormattedActualMonthlyFuelCostAttribute(): string
    {
        return '$' . number_format($this->actual_monthly_fuel_cost, 2);
    }

    /**
     * Calculate savings per tonne vs current market price
     */
    public function getSavingsPerTonneAttribute(): float
    {
        $currentPrice = FuelPrice::getCurrentPrice();
        if (!$currentPrice) {
            return 0;
        }
        
        return $currentPrice->price_per_ton - $this->price_per_ton;
    }

    /**
     * Get formatted savings per tonne
     */
    public function getFormattedSavingsPerTonneAttribute(): string
    {
        $savings = $this->savings_per_tonne;
        $sign = $savings >= 0 ? '+' : '';
        return $sign . '$' . number_format($savings, 2);
    }

    /**
     * Scope for active contracts
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active')->where('end_date', '>', now());
    }

    /**
     * Scope for expired contracts
     */
    public function scopeExpired($query)
    {
        return $query->where('status', 'active')->where('end_date', '<=', now());
    }

    /**
     * Scope for contracts expiring soon
     */
    public function scopeExpiringSoon($query, int $days = 30)
    {
        return $query->where('status', 'active')
            ->where('end_date', '>', now())
            ->where('end_date', '<=', now()->addDays($days));
    }
}
