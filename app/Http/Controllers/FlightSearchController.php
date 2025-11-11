<?php

namespace App\Http\Controllers;

use App\Models\Airport;
use App\Models\Company;
use App\Models\FareBucket;
use App\Models\FareStructure;
use App\Models\ScheduledFlight;
use App\Services\FlightSearchService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FlightSearchController extends Controller
{
    protected FlightSearchService $flightSearchService;

    public function __construct(FlightSearchService $flightSearchService)
    {
        $this->flightSearchService = $flightSearchService;
    }

    public function index()
    {
        $airports = Airport::orderBy('iata_code')->get();
        
        return view('flight-search.index', compact('airports'));
    }

    public function search(Request $request)
    {
        $request->validate([
            'origin_airport_id' => 'required|exists:airports,id',
            'destination_airport_id' => 'required|exists:airports,id|different:origin_airport_id',
            'flight_date' => 'required|date|after_or_equal:today',
            'seat_class' => 'required|in:economy,premium_economy,business,first',
            'passengers' => 'required|integer|min:1|max:9',
        ]);

        $originAirport = Airport::findOrFail($request->origin_airport_id);
        $destinationAirport = Airport::findOrFail($request->destination_airport_id);
        $flightDate = Carbon::parse($request->flight_date);
        $seatClass = $request->seat_class;
        $passengers = (int) $request->passengers;

        // Use the FlightSearchService to find and process flights
        $searchResults = $this->flightSearchService->searchFlights(
            $originAirport, 
            $destinationAirport, 
            $flightDate, 
            $passengers, 
            $seatClass
        );

        $airports = Airport::orderBy('iata_code')->get();

        return view('flight-search.results', compact(
            'searchResults',
            'originAirport',
            'destinationAirport',
            'flightDate',
            'seatClass',
            'passengers',
            'airports'
        ));
    }

    public function details(Request $request, ScheduledFlight $flight)
    {
        $request->validate([
            'seat_class' => 'required|in:economy,premium_economy,business,first',
            'passengers' => 'required|integer|min:1|max:9',
        ]);

        $seatClass = $request->seat_class;
        $passengers = (int) $request->passengers;

        $flight->load([
            'route.originAirport',
            'route.destinationAirport',
            'route.company',
            'aircraft.baseType'
        ]);

        // Get fare structure for this flight (updated for multi-airport support)
        $fareStructure = FareStructure::with(['fareBuckets', 'originAirports', 'destinationAirports', 'viaAirports'])
            ->where('company_id', $flight->route->company_id)
            ->where('is_active', true)
            ->where('is_template', false)
            ->where(function($query) use ($flight) {
                // Legacy format support
                $query->where(function($legacyQuery) use ($flight) {
                    $legacyQuery->where('origin_airport_id', $flight->route->origin_airport_id)
                               ->where('destination_airport_id', $flight->route->destination_airport_id);
                })
                // New multi-airport format support
                ->orWhere(function($multiQuery) use ($flight) {
                    $multiQuery->whereHas('originAirports', function($originQuery) use ($flight) {
                        $originQuery->where('airport_id', $flight->route->origin_airport_id);
                    })->whereHas('destinationAirports', function($destinationQuery) use ($flight) {
                        $destinationQuery->where('airport_id', $flight->route->destination_airport_id);
                    });
                });
            })
            ->first();

        if (!$fareStructure) {
            abort(404, 'Fare information not available for this flight.');
        }

        // Get all available fare buckets for the requested class
        $availableBuckets = $fareStructure->fareBuckets()
            ->where('seat_class', $seatClass)
            ->where('is_active', true)
            ->where('availability', '>=', $passengers)
            ->orderBy('priority')
            ->orderBy('price_usd')
            ->get();

        // Check seat availability
        $seatCapacityKey = $seatClass . '_capacity';
        $seatBookedKey = $seatClass . '_booked';
        $availableSeats = $flight->{$seatCapacityKey} - $flight->{$seatBookedKey};

        return view('flight-search.details', compact(
            'flight',
            'fareStructure',
            'availableBuckets',
            'seatClass',
            'passengers',
            'availableSeats'
        ));
    }

}