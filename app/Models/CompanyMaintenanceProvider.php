<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class CompanyMaintenanceProvider extends Model
{
    protected $fillable = [
        'company_id',
        'maintenance_provider_id',
        'selected_at',
        'expires_at', // 4 weeks from selection as per requirements
        'is_active',
    ];

    protected $casts = [
        'selected_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * The company that selected this maintenance provider
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * The maintenance provider selected
     */
    public function maintenanceProvider(): BelongsTo
    {
        return $this->belongsTo(MaintenanceProvider::class);
    }

    /**
     * Check if the current selection is still active
     */
    public function isSelectionActive(): bool
    {
        return $this->is_active && $this->expires_at->isFuture();
    }

    /**
     * Get days remaining until selection expires
     */
    public function getDaysRemaining(): int
    {
        if (!$this->is_active || !$this->expires_at) {
            return 0;
        }

        return max(0, now()->diffInDays($this->expires_at, false));
    }

    /**
     * Check if selection can be changed (only when expired)
     */
    public function canChangeSelection(): bool
    {
        return !$this->isSelectionActive();
    }

    /**
     * Extend the selection for another 4 weeks
     */
    public function extendSelection(): void
    {
        $this->update([
            'expires_at' => now()->addWeeks(4),
            'is_active' => true,
        ]);
    }

    /**
     * Change to a different maintenance provider
     */
    public function changeProvider(MaintenanceProvider $newProvider): void
    {
        $this->update([
            'maintenance_provider_id' => $newProvider->id,
            'selected_at' => now(),
            'expires_at' => now()->addWeeks(4),
            'is_active' => true,
        ]);
    }

    /**
     * Scope for active selections
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                    ->where('expires_at', '>', now());
    }

    /**
     * Scope for expired selections
     */
    public function scopeExpired($query)
    {
        return $query->where(function($q) {
            $q->where('is_active', false)
              ->orWhere('expires_at', '<=', now());
        });
    }

    /**
     * Get the current active maintenance provider for a company
     */
    public static function getCurrentForCompany(int $companyId): ?self
    {
        return self::where('company_id', $companyId)
                  ->active()
                  ->with('maintenanceProvider')
                  ->first();
    }

    /**
     * Check if a company has an active maintenance provider selection
     */
    public static function hasActiveSelection(int $companyId): bool
    {
        return self::where('company_id', $companyId)->active()->exists();
    }
}
