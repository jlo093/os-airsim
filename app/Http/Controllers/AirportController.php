<?php

namespace App\Http\Controllers;

use App\Models\Airport;
use App\Models\Country;
use App\Models\ScheduledFlight;
use App\Services\AirportSlotService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AirportController extends Controller
{
    public function index(Request $request)
    {
        // Get countries with airport counts, ordered by name
        $countries = Country::withCount('airports')
            ->whereHas('airports')
            ->orderBy('name')
            ->get();

        // Search functionality
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $airports = Airport::with(['country'])
                ->where('name', 'like', "%{$searchTerm}%")
                ->orWhere('iata_code', 'like', "%{$searchTerm}%")
                ->orWhere('icao_code', 'like', "%{$searchTerm}%")
                ->orWhere('city', 'like', "%{$searchTerm}%")
                ->orderBy('name')
                ->paginate(20)
                ->withQueryString();

            return view('airports.search-results', compact('airports', 'countries', 'searchTerm'));
        }

        return view('airports.index', compact('countries'));
    }

    public function byCountry(Country $country)
    {
        $airports = $country->airports()
            ->orderBy('name')
            ->paginate(30);

        // Get airport statistics for the country
        $stats = [
            'total_airports' => $country->airports()->count(),
            'cities' => $country->airports()->distinct('city')->count('city'),
            'avg_elevation' => $country->airports()->whereNotNull('elevation_ft')->avg('elevation_ft'),
            'highest_airport' => $country->airports()->whereNotNull('elevation_ft')->orderBy('elevation_ft', 'desc')->first(),
            'lowest_airport' => $country->airports()->whereNotNull('elevation_ft')->orderBy('elevation_ft', 'asc')->first(),
        ];

        return view('airports.by-country', compact('country', 'airports', 'stats'));
    }

    public function show(Airport $airport)
    {
        $airport->load(['country', 'fees', 'runways']);

        // Get nearby airports (within approximate 200km radius)
        $nearbyRadius = 1.8; // approximately 200km in decimal degrees
        $nearbyAirports = Airport::with(['country'])
            ->where('id', '!=', $airport->id)
            ->whereBetween('latitude', [$airport->latitude - $nearbyRadius, $airport->latitude + $nearbyRadius])
            ->whereBetween('longitude', [$airport->longitude - $nearbyRadius, $airport->longitude + $nearbyRadius])
            ->orderByRaw("ABS(latitude - {$airport->latitude}) + ABS(longitude - {$airport->longitude})")
            ->limit(10)
            ->get();

        // Get airlines based at this airport
        $airlinesBasedHere = $airport->companies()->count();

        // Get today's departures (flights leaving from this airport)
        $today = Carbon::today();
        $tomorrow = Carbon::tomorrow();

        $departures = ScheduledFlight::with(['destinationAirport', 'aircraft', 'company'])
            ->where(function($q) use ($airport) {
                $q->where('origin_airport_id', $airport->id)
                  ->orWhereHas('route', function($rq) use ($airport) {
                      $rq->where('origin_airport_id', $airport->id);
                  });
            })
            ->where(function($q) use ($today, $tomorrow) {
                // Use actual_departure if available, otherwise scheduled_departure
                $q->whereBetween('actual_departure', [$today, $tomorrow])
                  ->orWhere(function($sq) use ($today, $tomorrow) {
                      $sq->whereNull('actual_departure')
                         ->whereBetween('scheduled_departure', [$today, $tomorrow]);
                  });
            })
            ->whereIn('status', ['scheduled', 'delayed', 'cancelled', 'in_flight', 'taxiing_departure', 'completed'])
            ->orderByRaw('COALESCE(actual_departure, scheduled_departure)')
            ->limit(10)
            ->get();

        // Get today's arrivals (flights coming to this airport)
        $arrivals = ScheduledFlight::with(['originAirport', 'aircraft', 'company'])
            ->where(function($q) use ($airport) {
                $q->where('destination_airport_id', $airport->id)
                  ->orWhereHas('route', function($rq) use ($airport) {
                      $rq->where('destination_airport_id', $airport->id);
                  });
            })
            ->where(function($q) use ($today, $tomorrow) {
                // Use actual_arrival if available, otherwise scheduled_arrival
                $q->whereBetween('actual_arrival', [$today, $tomorrow])
                  ->orWhere(function($sq) use ($today, $tomorrow) {
                      $sq->whereNull('actual_arrival')
                         ->whereBetween('scheduled_arrival', [$today, $tomorrow]);
                  });
            })
            ->whereIn('status', ['scheduled', 'delayed', 'cancelled', 'in_flight', 'taxiing_arrival', 'taxiing_departure', 'completed'])
            ->orderByRaw('COALESCE(actual_arrival, scheduled_arrival)')
            ->limit(10)
            ->get();

        // Get fees with defaults
        $fees = $airport->getFeesWithDefaults();

        return view('airports.show', compact('airport', 'nearbyAirports', 'airlinesBasedHere', 'departures', 'arrivals', 'fees'));
    }

    public function apiIndex()
    {
        $airports = Airport::with('country')
            ->orderBy('name')
            ->get()
            ->map(function ($airport) {
                return [
                    'id' => $airport->id,
                    'name' => $airport->name,
                    'iata_code' => $airport->iata_code,
                    'icao_code' => $airport->icao_code,
                    'city' => $airport->city,
                    'latitude' => $airport->latitude,
                    'longitude' => $airport->longitude,
                    'country' => [
                        'name' => $airport->country->name,
                        'code' => $airport->country->code,
                    ],
                ];
            });

        return response()->json($airports);
    }

    public function calculateFlight()
    {
        $departureId = request('departure_airport_id');
        $arrivalId = request('arrival_airport_id');
        $aircraftId = request('aircraft_id');

        if (!$departureId || !$arrivalId || !$aircraftId) {
            return response()->json(['error' => 'Missing required parameters'], 400);
        }

        $departureAirport = Airport::find($departureId);
        $arrivalAirport = Airport::find($arrivalId);
        $aircraft = \App\Models\Aircraft::find($aircraftId);

        if (!$departureAirport || !$arrivalAirport || !$aircraft) {
            return response()->json(['error' => 'Invalid airport or aircraft'], 404);
        }

        $flightData = \App\Models\ScheduledFlight::calculateFlightTime(
            $departureAirport,
            $arrivalAirport,
            $aircraft->baseType
        );

        // Format duration intelligently
        $totalMinutes = $flightData['flight_time_minutes'];
        $hours = floor($totalMinutes / 60);
        $remainingMinutes = $totalMinutes % 60;

        if ($hours > 0 && $remainingMinutes > 0) {
            $formattedDuration = $hours . 'h ' . $remainingMinutes . 'm';
        } elseif ($hours > 0) {
            $formattedDuration = $hours . 'h';
        } else {
            $formattedDuration = $remainingMinutes . 'm';
        }

        return response()->json([
            'distance_nm' => $flightData['distance_nm'],
            'cruise_time_minutes' => $flightData['cruise_time_minutes'],
            'flight_time_minutes' => $flightData['flight_time_minutes'],
            'formatted_distance' => number_format($flightData['distance_nm'], 0) . ' NM',
            'formatted_duration' => $formattedDuration,
        ]);
    }

    public function slotUtilization(Airport $airport, Request $request)
    {
        $date = $request->input('date', now()->format('Y-m-d'));
        $carbonDate = Carbon::parse($date);

        $slotService = app(AirportSlotService::class);
        $utilization = $slotService->getDaySlotUtilization($airport, $carbonDate);

        return response()->json($utilization);
    }

    public function slotAvailability(Airport $airport, Request $request)
    {
        $dateTime = $request->input('datetime');
        $type = $request->input('type', 'any'); // 'departure', 'arrival', 'any'

        if (!$dateTime) {
            return response()->json(['error' => 'datetime parameter is required'], 400);
        }

        $carbonDateTime = Carbon::parse($dateTime);
        $slotService = app(AirportSlotService::class);

        $isAvailable = $slotService->isSlotAvailable($airport, $carbonDateTime, $type);
        $slotInfo = $slotService->getSlotInfo($airport, $carbonDateTime);

        $alternatives = [];
        if (!$isAvailable) {
            $alternatives = $slotService->findAlternativeSlots($airport, $carbonDateTime, $type)->toArray();
        }

        return response()->json([
            'available' => $isAvailable,
            'requested_time' => $carbonDateTime->toISOString(),
            'slot_time' => $slotInfo ? $slotInfo->slot_time->format('H:i') : null,
            'slot_info' => $slotInfo,
            'alternatives' => $alternatives,
        ]);
    }

    public function requestSlot(Airport $airport, Request $request)
    {
        $request->validate([
            'datetime' => 'required|date',
            'type' => 'required|in:departure,arrival',
            'flight_id' => 'required|string',
            'flight_details' => 'array',
        ]);

        $carbonDateTime = Carbon::parse($request->input('datetime'));
        $slotService = app(AirportSlotService::class);

        $result = $slotService->requestSlot(
            $airport,
            $carbonDateTime,
            $request->input('type'),
            $request->input('flight_id'),
            $request->input('flight_details', [])
        );

        return response()->json($result, $result['success'] ? 200 : 409);
    }

    public function releaseSlot(Airport $airport, Request $request)
    {
        $request->validate([
            'datetime' => 'required|date',
            'flight_id' => 'required|string',
        ]);

        $carbonDateTime = Carbon::parse($request->input('datetime'));
        $slotService = app(AirportSlotService::class);

        $success = $slotService->releaseSlot($airport, $carbonDateTime, $request->input('flight_id'));

        return response()->json([
            'success' => $success,
            'message' => $success ? 'Slot released successfully' : 'Failed to release slot or slot not found',
        ], $success ? 200 : 404);
    }
}
