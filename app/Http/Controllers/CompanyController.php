<?php

namespace App\Http\Controllers;

use App\Models\Airport;
use App\Models\Company;
use App\Services\CrewService;
use App\Services\FleetCrewRequirementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CompanyController extends Controller
{
    public function create()
    {
        $airports = Airport::with('country')->orderBy('name')->get();
        $suggestedIataCodes = Company::suggestIataCodes('New Airline');
        return view('companies.create', compact('airports', 'suggestedIataCodes'));
    }

    public function store(Request $request)
    {
        $request->validate(Company::rules());

        $user = auth()->user();
        $capital = $request->capital;

        if ($user->balance < $capital) {
            throw ValidationException::withMessages([
                'capital' => 'Insufficient funds. Your balance is $' . number_format($user->balance, 2)
            ]);
        }

        DB::transaction(function () use ($user, $request, $capital) {
            $company = Company::create([
                'name' => $request->name,
                'iata_code' => strtoupper($request->iata_code),
                'user_id' => $user->id,
                'home_airport_id' => $request->home_airport_id,
                'capital' => $capital,
                'balance' => 0, // Start with 0, transaction will add the capital
            ]);

            $user->decrement('balance', $capital);
            
            // Record initial capital injection transaction (this adds to balance)
            $company->recordTransaction(
                'income',
                'capital_injection',
                $capital,
                "Initial capital injection for company incorporation",
                [
                    'incorporation' => true,
                    'home_airport_id' => $request->home_airport_id
                ]
            );
        });

        return redirect()->route('dashboard')->with('success', 'Company incorporated successfully!');
    }

    public function show(Company $company, CrewService $crewService, FleetCrewRequirementService $fleetCrewService)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $company->load(['homeAirport.country', 'aircraft.baseType.manufacturer', 'aircraft.currentAirport']);
        
        // Get next departing flights (next 12 hours)
        $nextDepartingFlights = $company->scheduledFlights()
            ->with(['originAirport', 'destinationAirport', 'aircraft'])
            ->where('flight_date', '>=', today())
            ->where('scheduled_departure', '>=', now())
            ->where('scheduled_departure', '<=', now()->addHours(12))
            ->where('status', '!=', 'cancelled')
            ->orderBy('scheduled_departure')
            ->limit(10)
            ->get();

        // Get active flights (currently in progress)
        $activeFlights = $company->scheduledFlights()
            ->with(['originAirport', 'destinationAirport', 'aircraft'])
            ->whereIn('status', ['scheduled', 'delayed', 'in_flight'])
            ->where('flight_date', today())
            ->where('scheduled_departure', '<=', now())
            ->where('scheduled_arrival', '>=', now())
            ->orderBy('scheduled_departure')
            ->get();

        // Get today's capacity and bookings breakdown
        $todayFlights = $company->scheduledFlights()
            ->where('flight_date', today())
            ->get();

        // Calculate totals using fare bucket system (consistent with detail views)
        $totalCapacity = $todayFlights->sum('total_capacity');
        $totalBooked = $todayFlights->sum('total_booked'); // Uses fare bucket bookings

        $todayStats = [
            'total_flights' => $todayFlights->count(),
            'total_capacity' => $totalCapacity,
            'total_booked' => $totalBooked,
            'load_factor' => $totalCapacity > 0 
                ? round(($totalBooked / $totalCapacity) * 100, 1)
                : 0,
            'available_seats' => $totalCapacity - $totalBooked,
            'completed_flights' => $todayFlights->where('status', 'completed')->count(),
            'cancelled_flights' => $todayFlights->where('status', 'cancelled')->count(),
        ];

        // Get enhanced fleet crew analysis
        $fleetCrewAnalysis = $fleetCrewService->getCrewAnalysis($company);
        $hiringPriorities = $fleetCrewService->getHiringPriorities($company);

        // Get crew information with requirements
        $crewStats = [
            'total_crew' => $company->crewMembers()->active()->count(),
            'captains' => $company->crewMembers()->active()->byRole('captain')->count(),
            'first_officers' => $company->crewMembers()->active()->byRole('first_officer')->count(),
            'flight_attendants' => $company->crewMembers()->active()->byRole('flight_attendant')->count(),
            'monthly_cost' => $company->crewMembers()->active()->sum('base_salary_monthly'),
            'required_captains' => $fleetCrewAnalysis['fleet_requirements']['total_requirements']['captains'] ?? 0,
            'required_first_officers' => $fleetCrewAnalysis['fleet_requirements']['total_requirements']['first_officers'] ?? 0,
            'required_flight_attendants' => $fleetCrewAnalysis['fleet_requirements']['total_requirements']['flight_attendants'] ?? 0,
            'overall_staffing_percentage' => $fleetCrewAnalysis['overall']['overall_percentage_staffed'] ?? 0,
        ];

        // Legacy crew shortage for backward compatibility (if needed)
        $crewShortage = $crewService->getCrewShortage($company);
        
        return view('companies.show', compact(
            'company', 
            'nextDepartingFlights', 
            'activeFlights', 
            'todayStats', 
            'crewStats', 
            'crewShortage',
            'fleetCrewAnalysis',
            'hiringPriorities'
        ));
    }
}
