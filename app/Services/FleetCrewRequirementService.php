<?php

namespace App\Services;

use App\Models\Company;
use App\Models\AircraftBaseType;
use Illuminate\Support\Collection;

class FleetCrewRequirementService
{
    /**
     * Calculate total crew requirements for a company's entire fleet
     * This accounts for the full crew rota needed for each aircraft type
     */
    public function calculateTotalFleetCrewRequirements(Company $company): array
    {
        $fleetComposition = $this->getFleetComposition($company);
        $totalRequirements = [
            'captains' => 0,
            'first_officers' => 0,
            'flight_attendants' => 0,
        ];
        $detailedBreakdown = [];

        foreach ($fleetComposition as $baseTypeId => $aircraftCount) {
            $baseType = AircraftBaseType::with('crewRequirement')->find($baseTypeId);
            
            if (!$baseType || !$baseType->crewRequirement) {
                continue;
            }

            $crewRequirement = $baseType->crewRequirement;
            
            // Calculate crew needed for this aircraft type based on fleet size
            // Each aircraft needs its crew requirement, and we need additional crew for rotation/coverage
            $rotaMultiplier = $this->getCrewRotaMultiplier();
            
            $captainsForType = $aircraftCount * $crewRequirement->captains_required * $rotaMultiplier;
            $firstOfficersForType = $aircraftCount * $crewRequirement->first_officers_required * $rotaMultiplier;
            $attendantsForType = $aircraftCount * $crewRequirement->flight_attendants_required * $rotaMultiplier;

            $totalRequirements['captains'] += $captainsForType;
            $totalRequirements['first_officers'] += $firstOfficersForType;
            $totalRequirements['flight_attendants'] += $attendantsForType;

            $detailedBreakdown[] = [
                'aircraft_type' => $baseType->model_name,
                'manufacturer' => $baseType->manufacturer->name ?? 'Unknown',
                'aircraft_count' => $aircraftCount,
                'crew_per_aircraft' => [
                    'captains' => $crewRequirement->captains_required,
                    'first_officers' => $crewRequirement->first_officers_required,
                    'flight_attendants' => $crewRequirement->flight_attendants_required,
                ],
                'total_crew_needed' => [
                    'captains' => (int)ceil($captainsForType),
                    'first_officers' => (int)ceil($firstOfficersForType),
                    'flight_attendants' => (int)ceil($attendantsForType),
                ],
            ];
        }

        // Round up to whole numbers
        $totalRequirements = [
            'captains' => (int)ceil($totalRequirements['captains']),
            'first_officers' => (int)ceil($totalRequirements['first_officers']),
            'flight_attendants' => (int)ceil($totalRequirements['flight_attendants']),
        ];

        return [
            'total_requirements' => $totalRequirements,
            'detailed_breakdown' => $detailedBreakdown,
            'total_crew_needed' => array_sum($totalRequirements),
            'rota_multiplier' => $this->getCrewRotaMultiplier(),
        ];
    }

    /**
     * Get current crew vs required crew analysis
     */
    public function getCrewAnalysis(Company $company): array
    {
        $fleetRequirements = $this->calculateTotalFleetCrewRequirements($company);
        $totalRequirements = $fleetRequirements['total_requirements'];

        // Get current active crew
        $activeCrew = $company->crewMembers()->active();
        $currentCrew = [
            'captains' => $activeCrew->byRole('captain')->count(),
            'first_officers' => $activeCrew->byRole('first_officer')->count(),
            'flight_attendants' => $activeCrew->byRole('flight_attendant')->count(),
        ];

        // Calculate shortages/surplus
        $analysis = [];
        foreach ($totalRequirements as $role => $required) {
            $current = $currentCrew[$role];
            $shortage = max(0, $required - $current);
            $surplus = max(0, $current - $required);
            
            $analysis[$role] = [
                'required' => $required,
                'current' => $current,
                'shortage' => $shortage,
                'surplus' => $surplus,
                'percentage_staffed' => $required > 0 ? round(($current / $required) * 100, 1) : 0,
                'is_adequately_staffed' => $current >= $required,
            ];
        }

        $totalRequired = array_sum($totalRequirements);
        $totalCurrent = array_sum($currentCrew);

        return [
            'crew_analysis' => $analysis,
            'fleet_requirements' => $fleetRequirements,
            'overall' => [
                'total_required' => $totalRequired,
                'total_current' => $totalCurrent,
                'total_shortage' => max(0, $totalRequired - $totalCurrent),
                'overall_percentage_staffed' => $totalRequired > 0 ? round(($totalCurrent / $totalRequired) * 100, 1) : 0,
                'is_fully_staffed' => $totalCurrent >= $totalRequired,
            ]
        ];
    }

    /**
     * Get the fleet composition (aircraft count by base type)
     */
    private function getFleetComposition(Company $company): Collection
    {
        return $company->aircraft()
            ->selectRaw('base_type_id, COUNT(*) as aircraft_count')
            ->groupBy('base_type_id')
            ->pluck('aircraft_count', 'base_type_id');
    }

    /**
     * Get the crew rotation multiplier
     * This accounts for the fact that crew need rest time, vacations, training, etc.
     * A typical airline needs about 2 crews per aircraft to maintain operations
     */
    private function getCrewRotaMultiplier(): float
    {
        // Multiplier accounting for:
        // - Duty time regulations (crew can't fly continuously)
        // - Rest periods between flights
        // - Vacation time and sick leave
        // - Training and recertification requirements
        return 2.0;
    }

    /**
     * Get recommended crew hiring priorities
     */
    public function getHiringPriorities(Company $company): array
    {
        $analysis = $this->getCrewAnalysis($company);
        $priorities = [];

        foreach ($analysis['crew_analysis'] as $role => $data) {
            if ($data['shortage'] > 0) {
                $priorities[] = [
                    'role' => $role,
                    'role_label' => ucfirst(str_replace('_', ' ', $role)),
                    'shortage' => $data['shortage'],
                    'current' => $data['current'],
                    'required' => $data['required'],
                    'percentage_staffed' => $data['percentage_staffed'],
                    'priority_level' => $this->calculatePriorityLevel($data['percentage_staffed']),
                ];
            }
        }

        // Sort by priority (lowest percentage staffed first)
        usort($priorities, fn($a, $b) => $a['percentage_staffed'] <=> $b['percentage_staffed']);

        return $priorities;
    }

    /**
     * Calculate priority level based on staffing percentage
     */
    private function calculatePriorityLevel(float $percentageStaffed): string
    {
        if ($percentageStaffed < 30) return 'critical';
        if ($percentageStaffed < 60) return 'high';
        if ($percentageStaffed < 80) return 'medium';
        return 'low';
    }

    /**
     * Estimate monthly crew costs for the required fleet crew
     */
    public function estimateMonthlyCrewCosts(Company $company): array
    {
        $analysis = $this->getCrewAnalysis($company);
        $totalRequirements = $analysis['fleet_requirements']['total_requirements'];

        // Determine fleet category for appropriate salary ranges
        $categoryService = app(AircraftCategoryService::class);
        $fleetCategory = $categoryService->getCompanyFleetCategory($company);
        $salaryDefaults = $categoryService->getCrewSalaryDefaults($fleetCategory);

        // Base pay rates from category-specific defaults
        $baseRates = [
            'captains' => $salaryDefaults['captain'],
            'first_officers' => $salaryDefaults['first_officer'],
            'flight_attendants' => $salaryDefaults['flight_attendant'],
        ];

        // Average experience multiplier (assume mix of junior/senior/veteran)
        $avgExperienceMultiplier = 1.3;

        $estimatedCosts = [];
        $totalEstimatedMonthlyCost = 0;

        foreach ($totalRequirements as $role => $count) {
            $baseMonthlySalary = $baseRates[$role] * $avgExperienceMultiplier;
            $roleTotalCost = $count * $baseMonthlySalary;

            $estimatedCosts[$role] = [
                'count_needed' => $count,
                'avg_monthly_salary' => round($baseMonthlySalary, 2),
                'total_monthly_cost' => round($roleTotalCost, 2),
            ];

            $totalEstimatedMonthlyCost += $roleTotalCost;
        }

        // Get current actual costs
        $currentMonthlySalaries = $company->crewMembers()->active()->sum('base_salary_monthly');

        return [
            'estimated_costs' => $estimatedCosts,
            'total_estimated_monthly_cost' => round($totalEstimatedMonthlyCost, 2),
            'current_monthly_cost' => round($currentMonthlySalaries, 2),
            'additional_cost_needed' => round($totalEstimatedMonthlyCost - $currentMonthlySalaries, 2),
            'fleet_category' => $fleetCategory,
            'category_label' => $categoryService->getCategoryLabel($fleetCategory),
        ];
    }
}