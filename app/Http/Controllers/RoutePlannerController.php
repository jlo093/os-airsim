<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Route;
use App\Models\FareStructure;
use App\Models\Airport;
use App\Models\Aircraft;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RoutePlannerController extends Controller
{
    public function index(Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $routes = $company->routes()
            ->with(['originAirport', 'destinationAirport', 'aircraft.baseType'])
            ->orderBy('flight_number')
            ->get();

        // Preload company's active fare structures and their airport relationships
        $fareStructures = FareStructure::active()
            ->forCompany($company->id)
            ->with(['originAirports', 'destinationAirports', 'viaAirports'])
            ->get();

        // Mark each route with whether it has at least one matching fare structure (direct or as a leg of a connecting fare)
        $routes->each(function ($route) use ($fareStructures) {
            $route->has_matching_fare = $fareStructures->first(function ($fare) use ($route) {
                return $fare->appliesTo($route->origin_airport_id, $route->destination_airport_id)
                    || $fare->coversRouteLeg($route->origin_airport_id, $route->destination_airport_id);
            }) !== null;
        });

        return view('routes.index', compact('company', 'routes'));
    }

    public function create(Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        // Clear any existing session data
        session()->forget('route_planner');

        return redirect()->route('companies.routes.create.step1', $company);
    }

    // Step 1: Select Origin and Destination
    public function createStep1(Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $airports = Airport::with('country')->orderBy('name')->get();
        $routeData = session('route_planner', []);

        return view('routes.create.step1', compact('company', 'airports', 'routeData'));
    }

    public function storeStep1(Request $request, Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $request->validate([
            'origin_airport_id' => 'required|exists:airports,id',
            'destination_airport_id' => 'required|exists:airports,id|different:origin_airport_id',
        ]);

        $routeData = session('route_planner', []);
        $routeData['origin_airport_id'] = $request->origin_airport_id;
        $routeData['destination_airport_id'] = $request->destination_airport_id;
        
        session(['route_planner' => $routeData]);

        return redirect()->route('companies.routes.create.step2', $company);
    }

    // Step 2: Flight Details (Flight Number)
    public function createStep2(Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $routeData = session('route_planner', []);
        
        if (!isset($routeData['origin_airport_id']) || !isset($routeData['destination_airport_id'])) {
            return redirect()->route('companies.routes.create.step1', $company)
                ->with('error', 'Please complete the previous step first.');
        }

        $originAirport = Airport::find($routeData['origin_airport_id']);
        $destinationAirport = Airport::find($routeData['destination_airport_id']);

        // Get existing flight numbers for validation
        $existingFlightNumbers = $company->routes()->pluck('flight_number')->toArray();

        return view('routes.create.step2', compact('company', 'originAirport', 'destinationAirport', 'routeData', 'existingFlightNumbers'));
    }

    public function storeStep2(Request $request, Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $request->validate([
            'flight_number' => [
                'required',
                'numeric',
                'min:1',
                'max:9999',
                'unique:routes,flight_number,null,id,company_id,' . $company->id,
            ],
        ]);

        $routeData = session('route_planner', []);
        $routeData['flight_number'] = $request->flight_number;
        
        session(['route_planner' => $routeData]);

        return redirect()->route('companies.routes.create.step3', $company);
    }

    // Step 3: Aircraft Assignment and Schedule
    public function createStep3(Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $routeData = session('route_planner', []);
        
        if (!isset($routeData['flight_number'])) {
            return redirect()->route('companies.routes.create.step2', $company)
                ->with('error', 'Please complete the previous steps first.');
        }

        $originAirport = Airport::with('runways')->find($routeData['origin_airport_id']);
        $destinationAirport = Airport::with('runways')->find($routeData['destination_airport_id']);

        // Get all aircraft and check their capabilities
        $aircraft = $company->aircraft()
            ->with(['baseType.manufacturer', 'currentAirport', 'routes'])
            ->whereHas('baseType')
            ->get()
            ->map(function ($aircraft) use ($originAirport, $destinationAirport) {
                // Calculate route distance
                $flightDetails = Route::calculateFlightDetails($originAirport, $destinationAirport, $aircraft->baseType);
                $routeDistance = $flightDetails['distance_nm'];

                // Check if aircraft can fly this route (range check)
                $canFlyRoute = $aircraft->baseType->range_nm >= $routeDistance;

                // Check runway compatibility
                $canUseOriginRunway = $originAirport->canAccommodateAircraft($aircraft->baseType);
                $canUseDestinationRunway = $destinationAirport->canAccommodateAircraft($aircraft->baseType);
                $runwayCompatible = $canUseOriginRunway && $canUseDestinationRunway;

                // Check for scheduling conflicts - we'll check for actual time overlaps later
                // For now, just set to false as we need route timing information to check properly
                $hasSchedulingConflicts = false;

                // Add calculated properties
                $aircraft->route_distance_nm = $routeDistance;
                $aircraft->can_fly_route = $canFlyRoute && $runwayCompatible;
                $aircraft->has_scheduling_conflicts = $hasSchedulingConflicts;
                $aircraft->range_shortfall_nm = $canFlyRoute ? 0 : $routeDistance - $aircraft->baseType->range_nm;
                $aircraft->runway_compatible = $runwayCompatible;
                $aircraft->can_use_origin_runway = $canUseOriginRunway;
                $aircraft->can_use_destination_runway = $canUseDestinationRunway;
                $aircraft->origin_max_runway_ft = $originAirport->getMaxRunwayLength();
                $aircraft->destination_max_runway_ft = $destinationAirport->getMaxRunwayLength();

                return $aircraft;
            });

        return view('routes.create.step3', compact('company', 'originAirport', 'destinationAirport', 'aircraft', 'routeData'));
    }

    public function storeStep3(Request $request, Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $routeData = session('route_planner', []);

        $request->validate([
            'aircraft_id' => 'required|exists:aircraft,id',
            'departure_time' => 'required|date_format:H:i',
            'operating_days' => 'required|array|min:1',
            'operating_days.*' => 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'effective_from' => 'required|date|after_or_equal:today',
            'effective_until' => 'nullable|date|after:effective_from',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Verify aircraft belongs to company
        $aircraft = $company->aircraft()->with(['baseType', 'routes'])->findOrFail($request->aircraft_id);

        // Get airports for validation
        $originAirport = Airport::with('runways')->find($routeData['origin_airport_id']);
        $destinationAirport = Airport::with('runways')->find($routeData['destination_airport_id']);

        // Calculate route distance and validate range
        $flightDetails = Route::calculateFlightDetails($originAirport, $destinationAirport, $aircraft->baseType);
        $routeDistance = $flightDetails['distance_nm'];

        // Validate aircraft can fly this route
        if ($aircraft->baseType->range_nm < $routeDistance) {
            return back()->withErrors([
                'aircraft_id' => 'Selected aircraft does not have sufficient range for this route. Aircraft range: ' .
                    number_format($aircraft->baseType->range_nm) . ' nm, Route distance: ' .
                    number_format($routeDistance) . ' nm (shortfall: ' .
                    number_format($routeDistance - $aircraft->baseType->range_nm) . ' nm)'
            ]);
        }

        // Validate runway compatibility
        if (!$originAirport->canAccommodateAircraft($aircraft->baseType)) {
            $originMaxRunway = $originAirport->getMaxRunwayLength();
            $requiredRunway = $aircraft->baseType->minimum_runway_length_ft;

            return back()->withErrors([
                'aircraft_id' => 'Origin airport (' . $originAirport->iata_code . ') cannot accommodate this aircraft. ' .
                    'Maximum runway: ' . ($originMaxRunway ? number_format($originMaxRunway) . ' ft' : 'No active runways') .
                    ', Aircraft requires: ' . number_format($requiredRunway) . ' ft'
            ]);
        }

        if (!$destinationAirport->canAccommodateAircraft($aircraft->baseType)) {
            $destMaxRunway = $destinationAirport->getMaxRunwayLength();
            $requiredRunway = $aircraft->baseType->minimum_runway_length_ft;

            return back()->withErrors([
                'aircraft_id' => 'Destination airport (' . $destinationAirport->iata_code . ') cannot accommodate this aircraft. ' .
                    'Maximum runway: ' . ($destMaxRunway ? number_format($destMaxRunway) . ' ft' : 'No active runways') .
                    ', Aircraft requires: ' . number_format($requiredRunway) . ' ft'
            ]);
        }

        // Calculate timing for the new route
        $departureTime = Carbon::createFromFormat('H:i', $request->departure_time);
        $arrivalTime = $departureTime->copy()->addMinutes($flightDetails['flight_time_minutes']);

        // Check for actual scheduling conflicts (time overlaps)
        $conflictCheck = Route::hasSchedulingConflict($aircraft, $request->departure_time, $arrivalTime->format('H:i'));

        if ($conflictCheck['hasConflict']) {
            return back()->withErrors([
                'departure_time' => "Scheduling conflict detected. This flight time overlaps with existing route(s): {$conflictCheck['conflictDetails']}"
            ]);
        }

        $routeData = session('route_planner', []);

        // Departure and arrival times already calculated above for conflict checking

        DB::transaction(function () use ($company, $routeData, $request, $flightDetails, $departureTime, $arrivalTime) {
            $company->routes()->create([
                'origin_airport_id' => $routeData['origin_airport_id'],
                'destination_airport_id' => $routeData['destination_airport_id'],
                'aircraft_id' => $request->aircraft_id,
                'flight_number' => $routeData['flight_number'],
                'departure_time' => $departureTime->format('H:i:s'),
                'arrival_time' => $arrivalTime->format('H:i:s'),
                'flight_duration_minutes' => $flightDetails['flight_time_minutes'],
                'distance_nm' => $flightDetails['distance_nm'],
                'operating_days' => $request->operating_days,
                'effective_from' => $request->effective_from,
                'effective_until' => $request->effective_until,
                'notes' => $request->notes,
            ]);
        });

        // Clear session
        session()->forget('route_planner');

        return redirect()->route('companies.routes.index', $company)
            ->with('success', 'Route created successfully! Flight ' . $routeData['flight_number'] . ' is now scheduled.');
    }

    /**
     * Calculate arrival time and find potential connections for a given route and departure time
     */
    public function calculateArrivalAndConnections(Request $request, Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $request->validate([
            'origin_airport_id' => 'required|exists:airports,id',
            'destination_airport_id' => 'required|exists:airports,id|different:origin_airport_id',
            'aircraft_id' => 'required|exists:aircraft,id',
            'departure_time' => 'required|date_format:H:i',
        ]);

        // Verify aircraft belongs to company
        $aircraft = $company->aircraft()->with(['baseType'])->findOrFail($request->aircraft_id);

        // Get airports
        $originAirport = Airport::find($request->origin_airport_id);
        $destinationAirport = Airport::find($request->destination_airport_id);

        // Calculate flight details
        $flightDetails = Route::calculateFlightDetails($originAirport, $destinationAirport, $aircraft->baseType);

        // Calculate arrival time
        $departureTime = Carbon::createFromFormat('H:i', $request->departure_time);
        $arrivalTime = $departureTime->copy()->addMinutes($flightDetails['flight_time_minutes']);

        // Find potential connections
        $connections = $this->findPotentialConnections(
            $destinationAirport,
            $arrivalTime,
            $company,
            $request->aircraft_id
        );

        return response()->json([
            'success' => true,
            'arrival_time' => $arrivalTime->format('H:i'),
            'flight_duration' => $flightDetails['flight_time_minutes'],
            'distance' => $flightDetails['distance_nm'],
            'connections' => $connections,
        ]);
    }

    /**
     * Find potential connecting flights at destination airport within connection time window
     */
    private function findPotentialConnections(Airport $destinationAirport, Carbon $arrivalTime, Company $company, int $excludeAircraftId): array
    {
        $connections = [];

        // Get all active routes departing from this airport (excluding the current aircraft's routes)
        $connectingRoutes = Route::where('origin_airport_id', $destinationAirport->id)
            ->where('company_id', $company->id)
            ->where('is_active', true)
            ->where('aircraft_id', '!=', $excludeAircraftId) // Exclude routes of the same aircraft
            ->where(function ($query) {
                $query->whereNull('effective_until')
                    ->orWhere('effective_until', '>=', now());
            })
            ->with(['destinationAirport', 'aircraft.baseType'])
            ->get();

        foreach ($connectingRoutes as $route) {
            // Normalize times to minutes since midnight and handle next-day rollover
            $arrivalMinutes = (((int) $arrivalTime->hour) * 60) + ((int) $arrivalTime->minute);
            $routeDepartureMinutes = $this->parseTimeToMinutesSafe($route->departure_time);

            // Calculate minutes from arrival to connecting departure, allowing next-day wrap
            $delta = $routeDepartureMinutes - $arrivalMinutes;
            if ($delta < 0) {
                $delta += 24 * 60;
            }

            // Check if connection time is within acceptable window (60-720 minutes)
            if ($delta >= 60 && $delta <= 720) {
                // Calculate flight details for the connecting route
                $connectingFlightDetails = Route::calculateFlightDetails(
                    $destinationAirport,
                    $route->destinationAirport,
                    $route->aircraft->baseType
                );

                $connections[] = [
                    'flight_number' => $route->flight_number,
                    'destination' => $route->destinationAirport->iata_code,
                    'destination_name' => $route->destinationAirport->name,
                    'departure_time' => $route->departure_time instanceof Carbon ? $route->departure_time->format('H:i') : (string) $route->departure_time,
                    'connection_time_minutes' => $delta,
                    'connection_time_formatted' => $this->formatConnectionTime($delta),
                    'aircraft_type' => $route->aircraft->baseType->full_name,
                    'distance' => $connectingFlightDetails['distance_nm'],
                    'flight_duration' => $connectingFlightDetails['flight_time_minutes'],
                ];
            }
        }

        // Sort by connection time (shortest first)
        usort($connections, function ($a, $b) {
            return $a['connection_time_minutes'] <=> $b['connection_time_minutes'];
        });

        return $connections;
    }

    /**
     * Format connection time in a human-readable format
     */
    private function formatConnectionTime(int $minutes): string
    {
        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;

        if ($hours > 0) {
            return $hours . 'h ' . $remainingMinutes . 'm';
        }

        return $remainingMinutes . 'm';
    }

    /**
     * Safely parse a time value (string or Carbon) to minutes since midnight
     */
    private function parseTimeToMinutesSafe($time): int
    {
        if ($time instanceof Carbon) {
            return ((int) $time->hour) * 60 + ((int) $time->minute);
        }

        if (is_string($time)) {
            $value = trim($time);
            if (preg_match('/^\d{1,2}:\d{2}(:\d{2})?$/', $value)) {
                $parts = explode(':', $value);
                $hours = (int) ($parts[0] ?? 0);
                $minutes = (int) ($parts[1] ?? 0);
                return ($hours * 60) + $minutes;
            }
            try {
                $c = Carbon::parse($value);
                return ((int) $c->hour) * 60 + ((int) $c->minute);
            } catch (\Throwable $e) {
                // fallthrough
            }
        }

        return 0;
    }

    public function show(Company $company, Route $route)
    {
        if ($company->user_id !== auth()->id() || $route->company_id !== $company->id) {
            abort(403, 'You do not have permission to access this route.');
        }

        $route->load(['originAirport', 'destinationAirport', 'aircraft.baseType.manufacturer']);

        return view('routes.show', compact('company', 'route'));
    }

    public function destroy(Company $company, Route $route)
    {
        if ($company->user_id !== auth()->id() || $route->company_id !== $company->id) {
            abort(403, 'You do not have permission to delete this route.');
        }

        $flightNumber = $route->flight_number;
        $route->delete();

        return redirect()->route('companies.routes.index', $company)
            ->with('success', "Route {$flightNumber} has been deleted.");
    }
}
