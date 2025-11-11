<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class CompanyTransaction extends Model
{
    protected $fillable = [
        'company_id',
        'type',
        'category',
        'amount',
        'description',
        'reference_type',
        'reference_id',
        'metadata',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'metadata' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Transaction types
     */
    const TYPES = [
        'income' => 'Income',
        'expense' => 'Expense',
        'transfer' => 'Transfer',
        'adjustment' => 'Adjustment',
    ];

    /**
     * Transaction categories
     */
    const CATEGORIES = [
        'flight_operations' => 'Flight Operations',
        'aircraft_purchase' => 'Aircraft Purchase',
        'aircraft_lease' => 'Aircraft Lease',
        'fuel' => 'Fuel',
        'maintenance' => 'Maintenance',
        'crew' => 'Crew',
        'airport_fees' => 'Airport Fees',
        'passenger_revenue' => 'Passenger Revenue',
        'cargo_revenue' => 'Cargo Revenue',
        'other' => 'Other',
    ];

    /**
     * Get the company that owns the transaction
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the owning reference model (ScheduledFlight, AircraftFlight, etc.)
     */
    public function reference(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Scope to filter by transaction type
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope to filter by category
     */
    public function scopeOfCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope to get income transactions
     */
    public function scopeIncome($query)
    {
        return $query->where('type', 'income');
    }

    /**
     * Scope to get expense transactions
     */
    public function scopeExpenses($query)
    {
        return $query->where('type', 'expense');
    }

    /**
     * Get formatted amount with proper sign
     */
    public function getFormattedAmountAttribute(): string
    {
        $sign = $this->type === 'income' ? '+' : '-';
        return $sign . '$' . number_format($this->amount, 2);
    }

    /**
     * Get the transaction amount with proper sign for calculations
     */
    public function getSignedAmountAttribute(): float
    {
        return $this->type === 'income' ? $this->amount : -$this->amount;
    }

    /**
     * Get CSS color class for the transaction amount
     */
    public function getColorClassAttribute(): string
    {
        return $this->type === 'income' ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400';
    }

    /**
     * Get balance after transaction (simplified - returns current company balance)
     */
    public function getBalanceAfterAttribute(): float
    {
        return $this->company->balance ?? 0;
    }
}