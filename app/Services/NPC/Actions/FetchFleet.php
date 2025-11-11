<?php

namespace App\Services\NPC\Actions;

use App\Models\Aircraft;
use Exception;

class FetchFleet implements Action
{
    public function execute(array $data)
    {
        try {
            // Company ID is required for fleet fetch
            if (empty($data['companyId'])) {
                throw new Exception("companyId is required to fetch fleet information");
            }

            $query = Aircraft::with([
                'baseType.manufacturer',
                'company',
                'currentAirport',
                'seatMap.configurations.seatType',
                'routes' => function ($q) {
                    $q->where('is_active', true);
                }
            ])->where('company_id', $data['companyId']);

            // Filter by current airport if provided
            if (!empty($data['currentAirport'])) {
                $query->whereHas('currentAirport', function ($q) use ($data) {
                    $q->where('iata_code', $data['currentAirport']);
                });
            }

            // Filter by aircraft type if provided
            if (!empty($data['baseTypeId'])) {
                $query->where('base_type_id', $data['baseTypeId']);
            }

            // Filter by status if provided
            if (!empty($data['status'])) {
                $query->where('status', $data['status']);
            }

            // Filter by ownership type if provided
            if (!empty($data['ownershipType'])) {
                $query->where('ownership_type', $data['ownershipType']);
            }

            // Filter by maintenance status if provided
            if (isset($data['needsMaintenance'])) {
                $needsMaintenance = filter_var($data['needsMaintenance'], FILTER_VALIDATE_BOOLEAN);
                $query->where('needs_maintenance', $needsMaintenance);
            }

            // Limit results
            $limit = !empty($data['limit']) ? min((int)$data['limit'], 100) : 50;
            $aircrafts = $query->orderBy('created_at', 'desc')->limit($limit)->get();

            $fleetData = $aircrafts->map(function ($aircraft) {
                return [
                    'id' => $aircraft->id,
                    'registration' => $aircraft->registration,
                    'base_type' => [
                        'id' => $aircraft->baseType->id,
                        'name' => $aircraft->baseType->full_name,
                        'manufacturer' => $aircraft->baseType->manufacturer?->name,
                        'passenger_capacity' => $aircraft->baseType->passenger_capacity,
                    ],
                    'current_airport' => $aircraft->currentAirport ? [
                        'id' => $aircraft->currentAirport->id,
                        'iata_code' => $aircraft->currentAirport->iata_code,
                        'name' => $aircraft->currentAirport->name,
                    ] : null,
                    'status' => $aircraft->status,
                    'ownership_type' => $aircraft->ownership_type,
                    'purchase_price' => $aircraft->purchase_price,
                    'weekly_lease_rate' => $aircraft->weekly_lease_rate,
                    'lease_start_date' => $aircraft->lease_start_date?->format('Y-m-d'),
                    'lease_end_date' => $aircraft->lease_end_date?->format('Y-m-d'),
                    'days_until_lease_expiry' => $aircraft->getDaysUntilLeaseExpiry(),
                    'passenger_capacity' => $aircraft->passenger_capacity,
                    'seats_by_class' => $aircraft->seats_by_class,
                    'seat_map_id' => $aircraft->seat_map_id,
                    'total_flight_hours' => $aircraft->total_flight_hours,
                    'needs_maintenance' => $aircraft->needs_maintenance,
                    'maintenance_due_date' => $aircraft->maintenance_due_date?->format('Y-m-d'),
                    'active_routes_count' => $aircraft->routes->count(),
                    'can_be_relocated' => $aircraft->canBeRelocated(),
                    'for_sale' => $aircraft->for_sale,
                    'sale_price' => $aircraft->sale_price,
                ];
            })->toArray();

            return [
                'success' => true,
                'message' => "Found " . count($fleetData) . " aircraft in company fleet",
                'fleet' => $fleetData,
                'count' => count($fleetData),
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
            'companyId' => '(required) Company ID to fetch fleet for',
            'currentAirport' => '(optional) Filter by current airport IATA code',
            'baseTypeId' => '(optional) Filter by aircraft base type ID',
            'status' => '(optional) Filter by status (on_ground, in_flight, etc.)',
            'ownershipType' => '(optional) Filter by ownership type (purchased, leased)',
            'needsMaintenance' => '(optional) Filter by maintenance status (true/false)',
            'limit' => '(optional) Maximum number of results to return (default: 50, max: 100)',
        ];
    }

    public function getIdentifier(): string
    {
        return 'fetchFleet';
    }

    public function getDescription(): string
    {
        return 'Fetch detailed information about aircraft owned or leased by a specific company, including location, status, maintenance needs, and active routes';
    }
}
