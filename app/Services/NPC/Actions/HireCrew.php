<?php

namespace App\Services\NPC\Actions;

use App\Models\Company;
use App\Models\CrewMember;
use Exception;

class HireCrew implements Action
{
    private const CREW_TYPES = ['pilot', 'first_officer', 'cabin_crew'];

    public function execute(array $data)
    {
        try {
            $company = Company::find($data['companyId']);
            if (!$company) {
                throw new Exception("Company not found.");
            }

            $crewType = $data['crewType'];
            if (!in_array($crewType, self::CREW_TYPES)) {
                throw new Exception("Invalid crew type. Must be one of: " . implode(', ', self::CREW_TYPES));
            }

            $count = $data['count'] ?? 1;
            if ($count < 1 || $count > 20) {
                throw new Exception("Count must be between 1 and 20.");
            }

            // Calculate hiring cost and salary based on crew type
            $salaries = [
                'pilot' => 8000,
                'first_officer' => 6000,
                'cabin_crew' => 3000,
            ];

            $salary = $salaries[$crewType];
            $hiringCostPerCrew = $salary * 0.5; // Hiring cost is 50% of monthly salary
            $totalHiringCost = $hiringCostPerCrew * $count;

            if ($company->balance < $totalHiringCost) {
                throw new Exception("Insufficient funds to hire {$count} {$crewType}(s). Required: {$totalHiringCost}, Available: {$company->balance}");
            }

            $hiredCrew = [];
            for ($i = 0; $i < $count; $i++) {
                $crew = CrewMember::create([
                    'company_id' => $company->id,
                    'type' => $crewType,
                    'name' => $this->generateCrewName(),
                    'monthly_salary' => $salary,
                    'status' => 'available',
                    'hired_at' => now(),
                ]);
                $hiredCrew[] = $crew->id;
            }

            // Deduct hiring cost
            $company->balance -= $totalHiringCost;
            $company->save();

            // Record transaction
            $company->recordTransaction(
                'expense',
                'crew_hiring',
                $totalHiringCost,
                "Hired {$count} {$crewType}(s)",
                ['crew_ids' => $hiredCrew]
            );

            return [
                'success' => true,
                'message' => "Successfully hired {$count} {$crewType}(s)",
                'crew_ids' => $hiredCrew,
                'total_cost' => $totalHiringCost,
                'monthly_salary_per_crew' => $salary,
                'remaining_balance' => $company->balance,
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    public function getInputDefinitionAsArray(): array
    {
        return [
            'companyId' => 'The ID of the company hiring crew',
            'crewType' => 'Type of crew to hire: pilot, first_officer, or cabin_crew',
            'count' => 'Number of crew members to hire (1-20, default: 1)',
        ];
    }

    public function getIdentifier(): string
    {
        return 'hireCrew';
    }

    public function getDescription(): string
    {
        return 'Hire crew members for airline operations';
    }

    private function generateCrewName(): string
    {
        $firstNames = ['James', 'John', 'Robert', 'Mary', 'Patricia', 'Jennifer', 'Michael', 'Linda', 'William', 'Elizabeth',
                       'David', 'Barbara', 'Richard', 'Susan', 'Joseph', 'Jessica', 'Thomas', 'Sarah', 'Charles', 'Karen'];
        $lastNames = ['Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis', 'Rodriguez', 'Martinez',
                      'Hernandez', 'Lopez', 'Gonzalez', 'Wilson', 'Anderson', 'Thomas', 'Taylor', 'Moore', 'Jackson', 'Martin'];

        return $firstNames[array_rand($firstNames)] . ' ' . $lastNames[array_rand($lastNames)];
    }
}
