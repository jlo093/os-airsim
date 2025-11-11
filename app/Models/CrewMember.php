<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CrewMember extends Model
{
    protected $fillable = [
        'company_id',
        'first_name',
        'last_name',
        'role',
        'experience_level',
        'base_salary_monthly',
        'flight_hour_rate',
        'base_airport_id',
        'status',
        'hire_date',
        'contract_end_date',
    ];

    protected $casts = [
        'base_salary_monthly' => 'decimal:2',
        'flight_hour_rate' => 'decimal:2',
        'hire_date' => 'date',
        'contract_end_date' => 'date',
    ];

    /**
     * Crew roles
     */
    const ROLES = [
        'captain' => 'Captain',
        'first_officer' => 'First Officer',
        'flight_attendant' => 'Flight Attendant',
    ];

    /**
     * Experience levels with pay multipliers
     */
    const EXPERIENCE_LEVELS = [
        'junior' => ['label' => 'Junior', 'multiplier' => 1.0],
        'senior' => ['label' => 'Senior', 'multiplier' => 1.3],
        'veteran' => ['label' => 'Veteran', 'multiplier' => 1.6],
    ];

    /**
     * Base pay rates by role (monthly salary + hourly rate)
     */
    const BASE_PAY_RATES = [
        'captain' => ['monthly' => 8000, 'hourly' => 150],
        'first_officer' => ['monthly' => 5000, 'hourly' => 100],
        'flight_attendant' => ['monthly' => 3000, 'hourly' => 50],
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function baseAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'base_airport_id');
    }

    /**
     * Get full name
     */
    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    /**
     * Get experience level label
     */
    public function getExperienceLabelAttribute(): string
    {
        return self::EXPERIENCE_LEVELS[$this->experience_level]['label'] ?? 'Unknown';
    }

    /**
     * Get role label
     */
    public function getRoleLabelAttribute(): string
    {
        return self::ROLES[$this->role] ?? 'Unknown';
    }

    /**
     * Calculate total monthly cost (salary + estimated flight hours)
     */
    public function getEstimatedMonthlyCostAttribute(): float
    {
        $estimatedMonthlyHours = match($this->role) {
            'captain', 'first_officer' => 80, // ~80 flight hours per month
            'flight_attendant' => 90, // ~90 flight hours per month
            default => 80
        };

        return $this->base_salary_monthly + ($this->flight_hour_rate * $estimatedMonthlyHours);
    }

    /**
     * Scope for active crew members
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope by role
     */
    public function scopeByRole($query, string $role)
    {
        return $query->where('role', $role);
    }

    /**
     * Generate realistic crew member name
     */
    public static function generateRandomName(): array
    {
        $firstNames = [
            'James', 'John', 'Robert', 'Michael', 'William', 'David', 'Richard', 'Joseph', 'Thomas', 'Christopher',
            'Mary', 'Patricia', 'Jennifer', 'Linda', 'Elizabeth', 'Barbara', 'Susan', 'Jessica', 'Sarah', 'Karen',
            'Daniel', 'Paul', 'Mark', 'Donald', 'Steven', 'Kenneth', 'Andrew', 'Joshua', 'Kevin', 'Brian',
            'Nancy', 'Lisa', 'Betty', 'Helen', 'Sandra', 'Donna', 'Carol', 'Ruth', 'Sharon', 'Michelle'
        ];

        $lastNames = [
            'Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis', 'Rodriguez', 'Martinez',
            'Hernandez', 'Lopez', 'Gonzalez', 'Wilson', 'Anderson', 'Thomas', 'Taylor', 'Moore', 'Jackson', 'Martin',
            'Lee', 'Perez', 'Thompson', 'White', 'Harris', 'Sanchez', 'Clark', 'Ramirez', 'Lewis', 'Robinson',
            'Walker', 'Young', 'Allen', 'King', 'Wright', 'Scott', 'Torres', 'Nguyen', 'Hill', 'Flores'
        ];

        return [
            'first_name' => $firstNames[array_rand($firstNames)],
            'last_name' => $lastNames[array_rand($lastNames)]
        ];
    }

    /**
     * Calculate base pay rates (100% rate without experience multiplier)
     * Uses narrowbody rates as default for backward compatibility
     */
    public static function calculateBasePayRates(string $role): array
    {
        $baseRates = self::BASE_PAY_RATES[$role] ?? self::BASE_PAY_RATES['flight_attendant'];

        return [
            'monthly' => $baseRates['monthly'],
            'hourly' => $baseRates['hourly']
        ];
    }

    /**
     * Calculate base pay rates based on aircraft category
     */
    public static function calculateBasePayRatesForCategory(string $role, string $category): array
    {
        $categoryService = app(\App\Services\AircraftCategoryService::class);
        $salaryDefaults = $categoryService->getCrewSalaryDefaults($category);

        $monthlySalary = $salaryDefaults[$role] ?? $salaryDefaults['flight_attendant'];

        // Calculate hourly rate proportionally (base hourly rates from BASE_PAY_RATES)
        $baseRoleRates = self::BASE_PAY_RATES[$role] ?? self::BASE_PAY_RATES['flight_attendant'];
        $baseRatio = $baseRoleRates['hourly'] / $baseRoleRates['monthly'];
        $hourlyRate = round($monthlySalary * $baseRatio, 2);

        return [
            'monthly' => $monthlySalary,
            'hourly' => $hourlyRate
        ];
    }

    /**
     * Calculate pay rates based on role and experience
     */
    public static function calculatePayRates(string $role, string $experienceLevel): array
    {
        $baseRates = self::BASE_PAY_RATES[$role] ?? self::BASE_PAY_RATES['flight_attendant'];
        $multiplier = self::EXPERIENCE_LEVELS[$experienceLevel]['multiplier'] ?? 1.0;

        return [
            'monthly' => round($baseRates['monthly'] * $multiplier, 2),
            'hourly' => round($baseRates['hourly'] * $multiplier, 2)
        ];
    }

    /**
     * Calculate pay rates based on role, experience, and aircraft category
     */
    public static function calculatePayRatesForCategory(string $role, string $experienceLevel, string $category): array
    {
        $baseRates = self::calculateBasePayRatesForCategory($role, $category);
        $multiplier = self::EXPERIENCE_LEVELS[$experienceLevel]['multiplier'] ?? 1.0;

        return [
            'monthly' => round($baseRates['monthly'] * $multiplier, 2),
            'hourly' => round($baseRates['hourly'] * $multiplier, 2)
        ];
    }
}
