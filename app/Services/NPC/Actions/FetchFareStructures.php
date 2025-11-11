<?php

namespace App\Services\NPC\Actions;

use App\Models\FareStructure;
use Exception;

class FetchFareStructures implements Action
{
    public function execute(array $data)
    {
        try {
            $query = FareStructure::with([
                'company',
                'originAirport',
                'destinationAirport',
                'originAirports',
                'destinationAirports',
                'viaAirports',
                'fareBuckets.seatType'
            ]);

            // Filter by company if provided
            if (!empty($data['companyId'])) {
                $query->where('company_id', $data['companyId']);
            }

            // Filter by origin airport if provided (works with both legacy and new format)
            if (!empty($data['originAirport'])) {
                $query->where(function ($q) use ($data) {
                    $q->whereHas('originAirport', function ($subQ) use ($data) {
                        $subQ->where('iata_code', $data['originAirport']);
                    })->orWhereHas('originAirports', function ($subQ) use ($data) {
                        $subQ->where('iata_code', $data['originAirport']);
                    });
                });
            }

            // Filter by destination airport if provided
            if (!empty($data['destinationAirport'])) {
                $query->where(function ($q) use ($data) {
                    $q->whereHas('destinationAirport', function ($subQ) use ($data) {
                        $subQ->where('iata_code', $data['destinationAirport']);
                    })->orWhereHas('destinationAirports', function ($subQ) use ($data) {
                        $subQ->where('iata_code', $data['destinationAirport']);
                    });
                });
            }

            // Filter by active status if provided
            if (isset($data['isActive'])) {
                $isActive = filter_var($data['isActive'], FILTER_VALIDATE_BOOLEAN);
                $query->where('is_active', $isActive);
            }

            // Filter by template status if provided
            if (isset($data['isTemplate'])) {
                $isTemplate = filter_var($data['isTemplate'], FILTER_VALIDATE_BOOLEAN);
                $query->where('is_template', $isTemplate);
            }

            // Limit results
            $limit = !empty($data['limit']) ? min((int)$data['limit'], 100) : 50;
            $fareStructures = $query->orderBy('created_at', 'desc')->limit($limit)->get();

            $fareData = $fareStructures->map(function ($fare) {
                // Get origin/destination info (handles both legacy and new format)
                $origins = [];
                $destinations = [];
                $via = [];

                if ($fare->origin_airport_id && $fare->originAirport) {
                    $origins[] = [
                        'id' => $fare->originAirport->id,
                        'iata_code' => $fare->originAirport->iata_code,
                        'name' => $fare->originAirport->name,
                    ];
                } else {
                    $origins = $fare->originAirports->map(function ($airport) {
                        return [
                            'id' => $airport->id,
                            'iata_code' => $airport->iata_code,
                            'name' => $airport->name,
                        ];
                    })->toArray();
                }

                if ($fare->destination_airport_id && $fare->destinationAirport) {
                    $destinations[] = [
                        'id' => $fare->destinationAirport->id,
                        'iata_code' => $fare->destinationAirport->iata_code,
                        'name' => $fare->destinationAirport->name,
                    ];
                } else {
                    $destinations = $fare->destinationAirports->map(function ($airport) {
                        return [
                            'id' => $airport->id,
                            'iata_code' => $airport->iata_code,
                            'name' => $airport->name,
                        ];
                    })->toArray();
                }

                $via = $fare->viaAirports->map(function ($airport) {
                    return [
                        'id' => $airport->id,
                        'iata_code' => $airport->iata_code,
                        'name' => $airport->name,
                        'sequence_order' => $airport->pivot->sequence_order ?? null,
                    ];
                })->toArray();

                // Get fare buckets grouped by class
                $fareBuckets = $fare->fareBuckets->map(function ($bucket) {
                    return [
                        'id' => $bucket->id,
                        'seat_class' => $bucket->seat_class,
                        'price_usd' => $bucket->price_usd,
                        'bucket_code' => $bucket->bucket_code,
                        'restrictions' => $bucket->restrictions,
                        'priority' => $bucket->priority,
                        'is_active' => $bucket->is_active,
                        'seat_type' => $bucket->seatType ? [
                            'id' => $bucket->seatType->id,
                            'name' => $bucket->seatType->name,
                            'class' => $bucket->seatType->class,
                        ] : null,
                    ];
                })->groupBy('seat_class')->toArray();

                return [
                    'id' => $fare->id,
                    'name' => $fare->name,
                    'description' => $fare->description,
                    'company' => [
                        'id' => $fare->company->id,
                        'name' => $fare->company->name,
                    ],
                    'origins' => $origins,
                    'destinations' => $destinations,
                    'via_airports' => $via,
                    'route_code' => $fare->route_code,
                    'route_description' => $fare->route_description,
                    'is_active' => $fare->is_active,
                    'is_template' => $fare->is_template,
                    'template_name' => $fare->template_name,
                    'route_type' => $fare->route_type,
                    'allows_stopovers' => $fare->allows_stopovers,
                    'max_stopovers' => $fare->max_stopovers,
                    'fare_buckets_by_class' => $fareBuckets,
                ];
            })->toArray();

            return [
                'success' => true,
                'message' => "Found " . count($fareData) . " fare structure(s)",
                'fare_structures' => $fareData,
                'count' => count($fareData),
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
            'companyId' => '(optional) Filter fare structures by company ID',
            'originAirport' => '(optional) Filter by origin airport IATA code',
            'destinationAirport' => '(optional) Filter by destination airport IATA code',
            'isActive' => '(optional) Filter by active status (true/false)',
            'isTemplate' => '(optional) Filter by template status (true/false)',
            'limit' => '(optional) Maximum number of results to return (default: 50, max: 100)',
        ];
    }

    public function getIdentifier(): string
    {
        return 'fetchFareStructures';
    }

    public function getDescription(): string
    {
        return 'Fetch fare structure configurations including fare buckets, pricing tiers, and route applicability';
    }
}
