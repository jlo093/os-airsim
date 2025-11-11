<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CreditPurchase extends Model
{
    protected $fillable = [
        'user_id',
        'credits_amount',
        'price',
        'currency',
        'status',
        'revolut_order_id',
        'revolut_public_id',
        'payment_method',
        'revolut_response',
        'completed_at',
    ];

    protected $casts = [
        'credits_amount' => 'decimal:2',
        'price' => 'decimal:2',
        'revolut_response' => 'array',
        'completed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationship to User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if purchase is pending
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if purchase is completed
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Check if purchase failed
     */
    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    /**
     * Mark purchase as completed and add credits to user
     */
    public function markAsCompleted(): bool
    {
        if ($this->isCompleted()) {
            return false; // Already completed
        }

        $this->status = 'completed';
        $this->completed_at = now();
        $this->save();

        // Add credits to user
        $this->user->increment('credits', $this->credits_amount);

        return true;
    }

    /**
     * Mark purchase as failed
     */
    public function markAsFailed(): void
    {
        $this->status = 'failed';
        $this->save();
    }

    /**
     * Get status badge color for UI
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'completed' => 'green',
            'pending' => 'yellow',
            'processing' => 'blue',
            'failed' => 'red',
            'refunded' => 'gray',
            default => 'gray',
        };
    }

    /**
     * Get formatted status label
     */
    public function getStatusLabelAttribute(): string
    {
        return ucfirst($this->status);
    }
}
