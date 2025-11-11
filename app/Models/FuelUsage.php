<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class FuelUsage extends Model
{
    use HasFactory;

    protected $table = 'fuel_usage';

    protected $fillable = [
        'company_id',
        'fuel_contract_id',
        'usage_date',
        'quantity_tonnes',
        'price_per_ton',
        'total_cost',
        'flight_id',
        'notes'
    ];

    protected $casts = [
        'usage_date' => 'date',
        'quantity_tonnes' => 'decimal:2',
        'price_per_ton' => 'decimal:2',
        'total_cost' => 'decimal:2'
    ];

    /**
     * Get the company that owns this fuel usage
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the fuel contract associated with this usage
     */
    public function fuelContract(): BelongsTo
    {
        return $this->belongsTo(FuelContract::class);
    }

    /**
     * Get the flight associated with this fuel usage
     */
    public function flight(): BelongsTo
    {
        return $this->belongsTo(ScheduledFlight::class, 'flight_id');
    }

    /**
     * Get formatted quantity
     */
    public function getFormattedQuantityAttribute(): string
    {
        return number_format($this->quantity_tonnes, 2) . ' tonnes';
    }

    /**
     * Get formatted price per ton
     */
    public function getFormattedPriceAttribute(): string
    {
        return '$' . number_format($this->price_per_ton, 2) . '/ton';
    }

    /**
     * Get formatted total cost
     */
    public function getFormattedTotalCostAttribute(): string
    {
        return '$' . number_format($this->total_cost, 2);
    }

    /**
     * Scope for usage within a date range
     */
    public function scopeInDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('usage_date', [$startDate, $endDate]);
    }

    /**
     * Scope for usage by company
     */
    public function scopeByCompany($query, $companyId)
    {
        return $query->where('company_id', $companyId);
    }

    /**
     * Scope for usage by contract
     */
    public function scopeByContract($query, $contractId)
    {
        return $query->where('fuel_contract_id', $contractId);
    }
}
