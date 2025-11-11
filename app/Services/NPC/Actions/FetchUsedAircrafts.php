<?php

namespace App\Services\NPC\Actions;

use App\Models\Aircraft;
use Exception;

class FetchUsedAircrafts implements Action
{
    public function execute(array $data)
    {
        try {
            $query = Aircraft::with(['baseType.manufacturer', 'company', 'currentAirport', 'seatMap'])
                ->where('for_sale', true);

            // Exclude aircraft owned by the requesting company (if provided)
            if (!empty($data['excludeCompanyId'])) {
                $query->where('company_id', '!=', $data['excludeCompanyId']);
            }

            // Filter by seller company if provided
            if (!empty($data['sellerCompanyId'])) {
                $query->where('company_id', $data['sellerCompanyId']);
            }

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

            // Filter by max purchase price if provided
            if (!empty($data['maxPrice'])) {
                $query->where('sale_price', '<=', $data['maxPrice']);
            }

            // Filter by min purchase price if provided
            if (!empty($data['minPrice'])) {
                $query->where('sale_price', '>=', $data['minPrice']);
            }

            // Filter by max flight hours if provided
            if (!empty($data['maxFlightHours'])) {
                $query->where('total_flight_hours', '<=', $data['maxFlightHours']);
            }

            // Filter by ownership type
            if (!empty($data['ownershipType'])) {
                $query->where('ownership_type', $data['ownershipType']);
            }

            // Filter by maintenance status
            if (isset($data['needsMaintenance'])) {
                $needsMaintenance = filter_var($data['needsMaintenance'], FILTER_VALIDATE_BOOLEAN);
                $query->where('needs_maintenance', $needsMaintenance);
            }

            // Limit results
            $limit = !empty($data['limit']) ? min((int)$data['limit'], 100) : 50;
            $aircrafts = $query->orderBy('sale_price', 'asc')->limit($limit)->get();

            $aircraftData = $aircrafts->map(function ($aircraft) {
                return [
                    'id' => $aircraft->id,
                    'registration' => $aircraft->registration,
                    'base_type' => [
                        'id' => $aircraft->baseType->id,
                        'name' => $aircraft->baseType->full_name,
                        'manufacturer' => $aircraft->baseType->manufacturer?->name,
                        'passenger_capacity' => $aircraft->baseType->passenger_capacity,
                    ],
                    'seller' => [
                        'id' => $aircraft->company->id,
                        'name' => $aircraft->company->name,
                    ],
                    'current_airport' => $aircraft->currentAirport ? [
                        'id' => $aircraft->currentAirport->id,
                        'iata_code' => $aircraft->currentAirport->iata_code,
                        'name' => $aircraft->currentAirport->name,
                    ] : null,
                    'status' => $aircraft->status,
                    'ownership_type' => $aircraft->ownership_type,
                    'sale_price' => $aircraft->sale_price,
                    'original_purchase_price' => $aircraft->purchase_price,
                    'passenger_capacity' => $aircraft->passenger_capacity,
                    'seat_map_id' => $aircraft->seat_map_id,
                    'total_flight_hours' => $aircraft->total_flight_hours,
                    'needs_maintenance' => $aircraft->needs_maintenance,
                    'maintenance_due_date' => $aircraft->maintenance_due_date?->format('Y-m-d'),
                ];
            })->toArray();

            return [
                'success' => true,
                'message' => "Found " . count($aircraftData) . " used aircraft for sale",
                'used_aircrafts' => $aircraftData,
                'count' => count($aircraftData),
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
            'excludeCompanyId' => '(optional) Exclude aircraft owned by this company ID',
            'sellerCompanyId' => '(optional) Only show aircraft from this seller company ID',
            'currentAirport' => '(optional) Filter by current airport IATA code',
            'baseTypeId' => '(optional) Filter by aircraft base type ID',
            'minPrice' => '(optional) Minimum sale price in USD',
            'maxPrice' => '(optional) Maximum sale price in USD',
            'maxFlightHours' => '(optional) Maximum total flight hours',
            'ownershipType' => '(optional) Filter by ownership type (purchased, leased)',
            'needsMaintenance' => '(optional) Filter by maintenance status (true/false)',
            'limit' => '(optional) Maximum number of results to return (default: 50, max: 100)',
        ];
    }

    public function getIdentifier(): string
    {
        return 'fetchUsedAircrafts';
    }

    public function getDescription(): string
    {
        return 'Fetch used (second-hand) aircraft currently for sale by other companies. Returns aircraft with their condition, flight hours, location, and asking price. Use this to find pre-owned aircraft on the market.';
    }
}
