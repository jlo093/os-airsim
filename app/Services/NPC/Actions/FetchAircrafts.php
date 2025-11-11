<?php

namespace App\Services\NPC\Actions;

use App\Models\AircraftBaseType;
use Exception;

class FetchAircrafts implements Action
{
    public function execute(array $data)
    {
        try {
            $query = AircraftBaseType::with(['manufacturer', 'crewRequirement']);

            // Filter by manufacturer if provided
            if (!empty($data['manufacturerId'])) {
                $query->where('manufacturer_id', $data['manufacturerId']);
            }

            // Filter by aircraft type ID if provided
            if (!empty($data['baseTypeId'])) {
                $query->where('id', $data['baseTypeId']);
            }

            // Filter by IATA/ICAO code if provided
            if (!empty($data['iataCode'])) {
                $query->where('iata_code', $data['iataCode']);
            }

            if (!empty($data['icaoCode'])) {
                $query->where('icao_code', $data['icaoCode']);
            }

            // Filter by passenger capacity range
            if (!empty($data['minCapacity'])) {
                $query->where('passenger_capacity', '>=', $data['minCapacity']);
            }

            if (!empty($data['maxCapacity'])) {
                $query->where('passenger_capacity', '<=', $data['maxCapacity']);
            }

            // Filter by range
            if (!empty($data['minRange'])) {
                $query->where('range_nm', '>=', $data['minRange']);
            }

            if (!empty($data['maxRange'])) {
                $query->where('range_nm', '<=', $data['maxRange']);
            }

            // Filter by price for purchase
            if (!empty($data['maxPrice'])) {
                $query->where('list_price', '<=', $data['maxPrice']);
            }

            if (!empty($data['minPrice'])) {
                $query->where('list_price', '>=', $data['minPrice']);
            }

            // Filter by production status
            if (isset($data['inProduction'])) {
                $inProduction = filter_var($data['inProduction'], FILTER_VALIDATE_BOOLEAN);
                if ($inProduction) {
                    $query->whereNull('construction_end_year');
                } else {
                    $query->whereNotNull('construction_end_year');
                }
            }

            // Limit results
            $limit = !empty($data['limit']) ? min((int)$data['limit'], 100) : 50;
            $aircraftTypes = $query->orderBy('list_price', 'asc')->limit($limit)->get();

            $aircraftData = $aircraftTypes->map(function ($baseType) {
                // Calculate estimated weekly lease rate (1.5% of purchase price per week)
                $estimatedWeeklyLeaseRate = $baseType->list_price * 0.015;

                return [
                    'base_type_id' => $baseType->id,
                    'manufacturer' => [
                        'id' => $baseType->manufacturer->id,
                        'name' => $baseType->manufacturer->name,
                    ],
                    'name' => $baseType->full_name,
                    'iata_code' => $baseType->iata_code,
                    'icao_code' => $baseType->icao_code,
                    'model_name' => $baseType->model_name,
                    'passenger_capacity' => $baseType->passenger_capacity,
                    'range_nm' => $baseType->range_nm,
                    'fuel_consumption_per_hour' => $baseType->fuel_consumption_per_hour,
                    'mtow_tonnes' => $baseType->mtow_tonnes,
                    'purchase_price' => $baseType->list_price,
                    'estimated_weekly_lease_rate' => $estimatedWeeklyLeaseRate,
                    'estimated_annual_lease_cost' => $estimatedWeeklyLeaseRate * 52,
                    'in_production' => $baseType->isInProduction(),
                    'construction_start_year' => $baseType->construction_start_year,
                    'construction_end_year' => $baseType->construction_end_year,
                    'crew_requirements' => $baseType->crewRequirement ? [
                        'pilots' => $baseType->crewRequirement->pilots_required,
                        'cabin_crew' => $baseType->crewRequirement->cabin_crew_required,
                    ] : null,
                ];
            })->toArray();

            return [
                'success' => true,
                'message' => "Found " . count($aircraftData) . " aircraft type(s) available for purchase or lease",
                'aircraft_types' => $aircraftData,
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
            'manufacturerId' => '(optional) Filter by aircraft manufacturer ID',
            'baseTypeId' => '(optional) Filter by specific aircraft base type ID',
            'iataCode' => '(optional) Filter by IATA aircraft code',
            'icaoCode' => '(optional) Filter by ICAO aircraft code',
            'minCapacity' => '(optional) Minimum passenger capacity',
            'maxCapacity' => '(optional) Maximum passenger capacity',
            'minRange' => '(optional) Minimum range in nautical miles',
            'maxRange' => '(optional) Maximum range in nautical miles',
            'minPrice' => '(optional) Minimum purchase price in USD',
            'maxPrice' => '(optional) Maximum purchase price in USD',
            'inProduction' => '(optional) Filter by production status (true/false)',
            'limit' => '(optional) Maximum number of results to return (default: 50, max: 100)',
        ];
    }

    public function getIdentifier(): string
    {
        return 'fetchAircrafts';
    }

    public function getDescription(): string
    {
        return 'Fetch aircraft types available from manufacturers for purchase or lease. Returns aircraft specifications, pricing, and lease rate estimates. Use this to browse what aircraft models can be ordered.';
    }
}
