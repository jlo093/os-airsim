<?php

namespace App\Services\NPC\Actions;

use App\Models\Route;
use Exception;

class FetchRoutes implements Action
{
    public function execute(array $data)
    {
        try {
            $query = Route::with(['originAirport', 'destinationAirport', 'aircraft.baseType', 'company']);

            // Filter by company if provided
            if (!empty($data['companyId'])) {
                $query->where('company_id', $data['companyId']);
            }

            // Filter by origin airport if provided
            if (!empty($data['originAirport'])) {
                $query->whereHas('originAirport', function ($q) use ($data) {
                    $q->where('iata_code', $data['originAirport']);
                });
            }

            // Filter by destination airport if provided
            if (!empty($data['destinationAirport'])) {
                $query->whereHas('destinationAirport', function ($q) use ($data) {
                    $q->where('iata_code', $data['destinationAirport']);
                });
            }

            // Filter by aircraft if provided
            if (!empty($data['aircraftId'])) {
                $query->where('aircraft_id', $data['aircraftId']);
            }

            // Filter by active status if provided
            if (isset($data['isActive'])) {
                $isActive = filter_var($data['isActive'], FILTER_VALIDATE_BOOLEAN);
                $query->where('is_active', $isActive);
            }

            // Limit results
            $limit = !empty($data['limit']) ? min((int)$data['limit'], 100) : 50;
            $routes = $query->orderBy('created_at', 'desc')->limit($limit)->get();

            $routeData = $routes->map(function ($route) {
                return [
                    'id' => $route->id,
                    'flight_number' => $route->flight_number,
                    'origin' => [
                        'id' => $route->originAirport->id,
                        'iata_code' => $route->originAirport->iata_code,
                        'name' => $route->originAirport->name,
                    ],
                    'destination' => [
                        'id' => $route->destinationAirport->id,
                        'iata_code' => $route->destinationAirport->iata_code,
                        'name' => $route->destinationAirport->name,
                    ],
                    'aircraft' => [
                        'id' => $route->aircraft->id,
                        'registration' => $route->aircraft->registration,
                        'type' => $route->aircraft->baseType->full_name,
                    ],
                    'departure_time' => $route->departure_time,
                    'arrival_time' => $route->arrival_time,
                    'flight_duration_minutes' => $route->flight_duration_minutes,
                    'distance_nm' => $route->distance_nm,
                    'operating_days' => $route->operating_days,
                    'is_active' => $route->is_active,
                    'effective_from' => $route->effective_from?->format('Y-m-d'),
                    'effective_until' => $route->effective_until?->format('Y-m-d'),
                ];
            })->toArray();

            return [
                'success' => true,
                'message' => "Found " . count($routeData) . " route(s)",
                'routes' => $routeData,
                'count' => count($routeData),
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
            'companyId' => '(optional) Filter routes by company ID',
            'originAirport' => '(optional) Filter by origin airport IATA code',
            'destinationAirport' => '(optional) Filter by destination airport IATA code',
            'aircraftId' => '(optional) Filter by aircraft ID',
            'isActive' => '(optional) Filter by active status (true/false)',
            'limit' => '(optional) Maximum number of results to return (default: 50, max: 100)',
        ];
    }

    public function getIdentifier(): string
    {
        return 'fetchRoutes';
    }

    public function getDescription(): string
    {
        return 'Fetch route information with optional filters for company, airports, aircraft, and active status';
    }
}
