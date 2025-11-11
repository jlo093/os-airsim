<?php

namespace App\Http\Controllers;

use App\Models\AircraftFlight;
use App\Models\Company;
use App\Models\ScheduledFlight;
use App\Services\AircraftLeaseService;
use Illuminate\Http\Request;

class FleetController extends Controller
{
    protected $leaseService;

    public function __construct(AircraftLeaseService $leaseService)
    {
        $this->leaseService = $leaseService;
    }

    public function index(Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $aircraft = $company->aircraft()
            ->with([
                'baseType.manufacturer',
                'currentAirport.country',
                'seatMap.configurations.seatType',
                'currentScheduledFlight.route.originAirport',
                'currentScheduledFlight.route.destinationAirport'
            ])
            ->orderBy('created_at', 'desc')
            ->get();

        // Load all airports for the relocation modal
        $airports = \App\Models\Airport::with('country')
            ->orderBy('name')
            ->get();

        // Add lease summary for leased aircraft
        $aircraft->each(function ($aircraft) {
            if ($aircraft->isLeased()) {
                $aircraft->lease_summary = $this->leaseService->getLeaseSummary($aircraft);
            }
        });

        return view('fleet.index', compact('company', 'aircraft', 'airports'));
    }

    public function updateSeatMap(Request $request, Company $company, \App\Models\Aircraft $aircraft)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        if ($aircraft->company_id !== $company->id) {
            abort(403, 'This aircraft does not belong to your company.');
        }

        $request->validate([
            'seat_map_id' => 'nullable|exists:seat_maps,id',
        ]);

        $oldSeatMapId = $aircraft->seat_map_id;
        $newSeatMapId = $request->seat_map_id;

        // If no change, just return
        if ($oldSeatMapId === $newSeatMapId) {
            return redirect()
                ->route('companies.fleet.index', $company)
                ->with('success', 'Seat map is already applied.');
        }

        // Verify the seat map belongs to the aircraft's base type
        if ($newSeatMapId) {
            $seatMap = \App\Models\SeatMap::with('configurations')->findOrFail($newSeatMapId);
            if ($seatMap->aircraft_base_type_id !== $aircraft->base_type_id) {
                abort(422, 'Seat map is not compatible with this aircraft type.');
            }

            // Calculate the cost of the new seat map
            $seatMapCost = $seatMap->total_cost;

            // Check if company has sufficient funds
            if ($company->balance < $seatMapCost) {
                return redirect()
                    ->route('companies.fleet.index', $company)
                    ->with('error', "Insufficient funds. Seat map costs $" . number_format($seatMapCost, 2) . " but you only have $" . number_format($company->balance, 2) . ".");
            }

            // Deduct the cost from company balance
            $company->decrement('balance', $seatMapCost);

            // Create a transaction record
            \App\Models\CompanyTransaction::create([
                'company_id' => $company->id,
                'type' => 'expense',
                'category' => 'other',
                'amount' => $seatMapCost,
                'description' => "Seat map installation: {$seatMap->name} for aircraft {$aircraft->registration}",
                'reference_type' => \App\Models\Aircraft::class,
                'reference_id' => $aircraft->id,
                'metadata' => [
                    'seat_map_id' => $seatMap->id,
                    'seat_map_name' => $seatMap->name,
                    'aircraft_registration' => $aircraft->registration,
                    'total_seats' => $seatMap->total_seats,
                ],
            ]);

            $message = "Aircraft seat map updated successfully. Cost: $" . number_format($seatMapCost, 2);
        } else {
            $message = 'Aircraft seat map removed successfully.';
        }

        $aircraft->update(['seat_map_id' => $newSeatMapId]);

        return redirect()
            ->route('companies.fleet.index', $company)
            ->with('success', $message);
    }

    public function relocateAircraft(Request $request, Company $company, \App\Models\Aircraft $aircraft)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        if ($aircraft->company_id !== $company->id) {
            abort(403, 'This aircraft does not belong to your company.');
        }

        if (!$aircraft->canBeRelocated()) {
            return redirect()
                ->route('companies.fleet.index', $company)
                ->with('error', 'Aircraft cannot be relocated. It must be on ground and not currently on a flight.');
        }

        $request->validate([
            'destination_airport_id' => 'required|exists:airports,id',
            'departure_time' => 'required|date|after:now',
        ]);

        $destinationAirport = \App\Models\Airport::findOrFail($request->destination_airport_id);

        // Prevent relocating to the same airport
        if ($aircraft->current_airport_id == $request->destination_airport_id) {
            return redirect()
                ->route('companies.fleet.index', $company)
                ->with('error', 'Aircraft is already at the selected destination.');
        }

        // Calculate flight time and distance
        $flightData = AircraftFlight::calculateFlightTime(
            $aircraft->currentAirport,
            $destinationAirport,
            $aircraft->baseType
        );

        // Create relocation as a ScheduledFlight without a route
        $departureTime = \Carbon\Carbon::parse($request->departure_time);
        $arrivalTime = $departureTime->copy()->addMinutes($flightData['flight_time_minutes']);

        ScheduledFlight::create([
            'route_id' => null,
            'aircraft_id' => $aircraft->id,
            'company_id' => $company->id,
            'origin_airport_id' => $aircraft->current_airport_id,
            'destination_airport_id' => $request->destination_airport_id,
            'flight_number' => 'FERRY',
            'flight_date' => $departureTime->toDateString(),
            'scheduled_departure' => $departureTime,
            'scheduled_arrival' => $arrivalTime,
            'status' => 'scheduled',
            'delay_minutes' => 0,
            'notes' => 'Ferry flight for aircraft relocation',
        ]);

        return redirect()
            ->route('companies.fleet.index', $company)
            ->with('success', "Aircraft relocation scheduled. Flight will take {$flightData['flight_time_minutes']} minutes covering {$flightData['distance_nm']} nautical miles.");
    }
}
