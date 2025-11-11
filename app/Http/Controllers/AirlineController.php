<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class AirlineController extends Controller
{
    /**
     * Display a listing of all airlines
     */
    public function index()
    {
        $airlines = Company::with(['homeAirport.country', 'aircraft.baseType'])
            ->withCount(['aircraft', 'routes', 'crewMembers'])
            ->orderBy('name')
            ->get();

        // Calculate additional statistics for each airline
        $airlines->each(function ($airline) {
            // Calculate total passenger capacity
            $airline->total_passenger_capacity = $airline->aircraft->sum(function ($aircraft) {
                return $aircraft->baseType->passenger_capacity ?? 0;
            });
        });

        return view('airlines.index', compact('airlines'));
    }

    /**
     * Display the specified airline
     */
    public function show(Company $airline)
    {
        $airline->load([
            'homeAirport.country',
            'aircraft.baseType.manufacturer',
            'routes.originAirport.country',
            'routes.destinationAirport.country',
            'crewMembers',
            'scheduledFlights' => function ($query) {
                $query->where('flight_date', '>=', now()->subDays(30));
            }
        ]);

        // Calculate detailed statistics
        $statistics = [
            // Basic info
            'total_aircraft' => $airline->aircraft->count(),
            'total_routes' => $airline->routes->count(),
            'total_crew' => $airline->crewMembers()->active()->count(),

            // Fleet breakdown
            'fleet_breakdown' => $airline->aircraft->groupBy(function ($aircraft) {
                return $aircraft->baseType->full_name;
            })->map(function ($group) {
                return [
                    'count' => $group->count(),
                    'model' => $group->first()->baseType->model_name,
                    'manufacturer' => $group->first()->baseType->manufacturer->name ?? 'Unknown',
                ];
            }),

            // Passenger capacity
            'total_passenger_capacity' => $airline->aircraft->sum(function ($aircraft) {
                return $aircraft->baseType->passenger_capacity ?? 0;
            }),


            // Operational statistics (last 30 days)
            'flights_completed' => $airline->scheduledFlights()->where('status', 'completed')->count(),
            'passengers_transported' => 0,

            // Crew breakdown
            'crew_breakdown' => [
                'captains' => $airline->crewMembers()->active()->byRole('captain')->count(),
                'first_officers' => $airline->crewMembers()->active()->byRole('first_officer')->count(),
                'flight_attendants' => $airline->crewMembers()->active()->byRole('flight_attendant')->count(),
            ],

            // Network statistics
            'countries_served' => $airline->routes->pluck('destinationAirport.country.name')
                ->merge($airline->routes->pluck('originAirport.country.name'))
                ->unique()
                ->count(),

            'airports_served' => $airline->routes->pluck('destination_airport_id')
                ->merge($airline->routes->pluck('origin_airport_id'))
                ->unique()
                ->count(),
        ];

        // Prepare route map data
        $routeMapData = $this->prepareRouteMapData($airline);

        return view('airlines.show', compact('airline', 'statistics', 'routeMapData'));
    }

    /**
     * Prepare data for the route map
     */
    private function prepareRouteMapData(Company $airline): array
    {
        $routes = $airline->routes()->with(['originAirport', 'destinationAirport'])->get();
        $airports = [];
        $connections = [];

        foreach ($routes as $route) {
            // Add origin airport
            $originKey = $route->originAirport->iata_code;
            if (!isset($airports[$originKey])) {
                $airports[$originKey] = [
                    'iata_code' => $route->originAirport->iata_code,
                    'name' => $route->originAirport->name,
                    'city' => $route->originAirport->city,
                    'country' => $route->originAirport->country->name ?? 'Unknown',
                    'latitude' => $route->originAirport->latitude,
                    'longitude' => $route->originAirport->longitude,
                    'is_hub' => $route->originAirport->id === $airline->home_airport_id,
                ];
            }

            // Add destination airport
            $destKey = $route->destinationAirport->iata_code;
            if (!isset($airports[$destKey])) {
                $airports[$destKey] = [
                    'iata_code' => $route->destinationAirport->iata_code,
                    'name' => $route->destinationAirport->name,
                    'city' => $route->destinationAirport->city,
                    'country' => $route->destinationAirport->country->name ?? 'Unknown',
                    'latitude' => $route->destinationAirport->latitude,
                    'longitude' => $route->destinationAirport->longitude,
                    'is_hub' => $route->destinationAirport->id === $airline->home_airport_id,
                ];
            }

            // Add route connection
            $connections[] = [
                'origin' => $originKey,
                'destination' => $destKey,
                'distance' => $route->distance_nm,
            ];
        }

        return [
            'airports' => array_values($airports),
            'routes' => $connections,
            'hub' => $airline->homeAirport ? [
                'iata_code' => $airline->homeAirport->iata_code,
                'latitude' => $airline->homeAirport->latitude,
                'longitude' => $airline->homeAirport->longitude,
            ] : null,
        ];
    }
}
