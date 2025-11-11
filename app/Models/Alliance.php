<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use App\Models\AllianceMember;

class Alliance extends Model
{
    protected $fillable = [
        'name',
        'iata_code',
        'description',
        'founded_by_company_id',
        'is_open',
    ];

    protected function casts(): array
    {
        return [
            'is_open' => 'boolean',
        ];
    }

    public static function rules($id = null): array
    {
        return [
            'name' => 'required|string|max:255|unique:alliances,name,' . $id,
            'iata_code' => [
                'required',
                'string',
                'size:2',
                'regex:/^[A-Z0-9*]{2}$/',
                'unique:alliances,iata_code,' . $id,
            ],
            'description' => 'nullable|string|max:1000',
            'is_open' => 'boolean',
        ];
    }

    // Relationships
    public function founder(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'founded_by_company_id');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(Company::class, 'alliance_members')
            ->withPivot(['status', 'is_founder', 'joined_at'])
            ->withTimestamps()
            ->wherePivot('status', 'approved')
            ->using(AllianceMember::class);
    }

    public function allMembers(): BelongsToMany
    {
        return $this->belongsToMany(Company::class, 'alliance_members')
            ->withPivot(['status', 'is_founder', 'joined_at'])
            ->withTimestamps()
            ->using(AllianceMember::class);
    }

    public function pendingApplications(): BelongsToMany
    {
        return $this->belongsToMany(Company::class, 'alliance_members')
            ->withPivot(['status', 'joined_at'])
            ->withTimestamps()
            ->wherePivot('status', 'pending')
            ->using(AllianceMember::class);
    }

    // Combined stats methods
    public function getTotalAircraft(): int
    {
        return $this->members->sum(function ($company) {
            return $company->aircraft()->count();
        });
    }

    public function getTotalRoutes(): int
    {
        return $this->members->sum(function ($company) {
            return $company->routes()->where('is_active', true)->count();
        });
    }

    public function getTotalBalance(): float
    {
        return $this->members->sum('balance');
    }

    public function canCompanyLeave(Company $company): bool
    {
        // Check if company is founder
        $membership = $this->allMembers()
            ->where('company_id', $company->id)
            ->first();

        if (!$membership || !$membership->pivot->is_founder) {
            return true; // Non-founders can always leave
        }

        // Founders can only leave if they're the last member
        return $this->members()->count() === 1;
    }
}
