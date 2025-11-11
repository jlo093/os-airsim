<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\CrewMember;
use App\Models\Airport;
use App\Services\AccountingService;
use App\Services\AircraftCategoryService;
use App\Services\CrewService;
use App\Services\FleetCrewRequirementService;
use Illuminate\Http\Request;

class CrewController extends Controller
{
    public function index(Company $company, CrewService $crewService, FleetCrewRequirementService $fleetCrewService)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $crewMembers = $company->crewMembers()
            ->with('baseAirport')
            ->orderBy('role')
            ->orderBy('experience_level', 'desc')
            ->paginate(20);

        // Get comprehensive fleet crew analysis
        $fleetCrewAnalysis = $fleetCrewService->getCrewAnalysis($company);
        $hiringPriorities = $fleetCrewService->getHiringPriorities($company);
        $crewCostEstimates = $fleetCrewService->estimateMonthlyCrewCosts($company);

        // Get crew statistics
        $crewStats = [
            'total_crew' => $company->crewMembers()->active()->count(),
            'captains' => $company->crewMembers()->active()->byRole('captain')->count(),
            'first_officers' => $company->crewMembers()->active()->byRole('first_officer')->count(),
            'flight_attendants' => $company->crewMembers()->active()->byRole('flight_attendant')->count(),
            'total_monthly_cost' => $company->crewMembers()->active()->get()->sum('estimated_monthly_cost'),
        ];

        // Map fleet analysis to legacy format for view compatibility
        $crewRequirements = [
            'required_captains' => $fleetCrewAnalysis['fleet_requirements']['total_requirements']['captains'],
            'required_first_officers' => $fleetCrewAnalysis['fleet_requirements']['total_requirements']['first_officers'],
            'required_flight_attendants' => $fleetCrewAnalysis['fleet_requirements']['total_requirements']['flight_attendants'],
            'available_captains' => $crewStats['captains'],
            'available_first_officers' => $crewStats['first_officers'],
            'available_flight_attendants' => $crewStats['flight_attendants'],
        ];

        // Get aircraft-specific crew requirements (enhanced with fleet data)
        $aircraftCrewRequirements = $fleetCrewAnalysis['fleet_requirements']['detailed_breakdown'];

        return view('crew.index', compact(
            'company', 
            'crewMembers', 
            'crewStats', 
            'crewRequirements', 
            'aircraftCrewRequirements',
            'fleetCrewAnalysis',
            'hiringPriorities',
            'crewCostEstimates'
        ));
    }

    public function create(Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $airports = Airport::orderBy('name')->get();
        $roles = CrewMember::ROLES;
        $experienceLevels = CrewMember::EXPERIENCE_LEVELS;

        return view('crew.create', compact('company', 'airports', 'roles', 'experienceLevels'));
    }

    public function store(Request $request, Company $company, AccountingService $accountingService, AircraftCategoryService $categoryService)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $autoGenerate = $request->boolean('auto_generate_name');

        $request->validate([
            'role' => 'required|in:' . implode(',', array_keys(CrewMember::ROLES)),
            'quantity' => 'required|integer|min:1|max:10',
            'auto_generate_name' => 'nullable',
            'first_name' => $autoGenerate ? 'nullable' : 'required|string|max:255',
            'last_name' => $autoGenerate ? 'nullable' : 'required|string|max:255',
        ]);

        $quantity = $request->integer('quantity');
        $role = $request->role;

        // Determine fleet category and calculate appropriate pay rates
        $fleetCategory = $categoryService->getCompanyFleetCategory($company);
        $basePay = CrewMember::calculateBasePayRatesForCategory($role, $fleetCategory);
        
        // Calculate total hiring cost
        $totalHiringCost = $quantity * 5000;
        
        // Check if company has enough funds
        if ($company->balance < $totalHiringCost) {
            return redirect()->back()
                ->withErrors(['quantity' => "Insufficient funds. Required: $" . number_format($totalHiringCost) . ", Available: $" . number_format($company->balance)])
                ->withInput();
        }

        $hiredCrewMembers = [];
        
        // Create crew members
        for ($i = 0; $i < $quantity; $i++) {
            // Generate or use provided name
            if ($autoGenerate || $quantity > 1) {
                $generatedName = CrewMember::generateRandomName();
                $firstName = $generatedName['first_name'];
                $lastName = $generatedName['last_name'];
            } else {
                $firstName = $request->first_name;
                $lastName = $request->last_name;
            }

            // Create crew member with 100% base pay
            $crewMember = $company->crewMembers()->create([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'role' => $role,
                'experience_level' => 'junior', // Default to junior for simplicity
                'base_salary_monthly' => $basePay['monthly'],
                'flight_hour_rate' => $basePay['hourly'],
                'base_airport_id' => $company->home_airport_id, // Use company home airport
                'hire_date' => now(),
            ]);

            $hiredCrewMembers[] = $crewMember;
        }

        // Process total hiring cost through accounting service
        $accountingService->expense(
            $company,
            'crew',
            $totalHiringCost,
            $quantity == 1 
                ? "Hired {$hiredCrewMembers[0]->role_label}: {$hiredCrewMembers[0]->full_name}"
                : "Hired {$quantity} {$role}s",
            CrewMember::class,
            $hiredCrewMembers[0]->id,
            [
                'quantity_hired' => $quantity,
                'crew_role' => $role,
                'total_hiring_cost' => $totalHiringCost,
                'crew_member_ids' => collect($hiredCrewMembers)->pluck('id')->toArray(),
            ]
        );

        $successMessage = $quantity == 1 
            ? "Successfully hired {$hiredCrewMembers[0]->role_label}: {$hiredCrewMembers[0]->full_name}"
            : "Successfully hired {$quantity} " . CrewMember::ROLES[$role] . "s";

        return redirect()->route('companies.crew.index', $company)
            ->with('success', $successMessage);
    }

    public function show(Company $company, CrewMember $crewMember)
    {
        if ($company->user_id !== auth()->id() || $crewMember->company_id !== $company->id) {
            abort(403, 'You do not have permission to access this crew member.');
        }

        return view('crew.show', compact('company', 'crewMember'));
    }

    public function destroy(Company $company, CrewMember $crewMember, AccountingService $accountingService)
    {
        if ($company->user_id !== auth()->id() || $crewMember->company_id !== $company->id) {
            abort(403, 'You do not have permission to access this crew member.');
        }

        $name = $crewMember->full_name;
        $role = $crewMember->role_label;
        
        // Calculate and process severance pay through accounting service
        $severancePay = $crewMember->base_salary_monthly * 0.5; // Half month severance
        
        $accountingService->expense(
            $company,
            'crew',
            $severancePay,
            "Severance pay for {$role}: {$name}",
            CrewMember::class,
            $crewMember->id,
            [
                'crew_member_id' => $crewMember->id,
                'crew_role' => $crewMember->role,
                'severance_pay' => $severancePay,
                'termination_date' => now()->toDateString(),
            ]
        );

        $crewMember->delete();

        return redirect()->route('companies.crew.index', $company)
            ->with('success', "Terminated {$role}: {$name} (Severance: $" . number_format($severancePay, 2) . ")");
    }

}
