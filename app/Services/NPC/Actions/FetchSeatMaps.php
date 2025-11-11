<?php

namespace App\Services\NPC\Actions;

use App\Models\SeatMap;
use Exception;

class FetchSeatMaps implements Action
{
    public function execute(array $data)
    {
        try {
            $query = SeatMap::with(['aircraftBaseType', 'configurations.seatType', 'user']);

            // Filter by aircraft base type if provided
            if (!empty($data['aircraftBaseTypeId'])) {
                $query->where('aircraft_base_type_id', $data['aircraftBaseTypeId']);
            }

            // Filter by user if provided
            if (!empty($data['userId'])) {
                $query->where('user_id', $data['userId']);
            }

            // Filter by active status if provided
            if (isset($data['isActive'])) {
                $isActive = filter_var($data['isActive'], FILTER_VALIDATE_BOOLEAN);
                $query->where('is_active', $isActive);
            }

            // Filter by default status if provided
            if (isset($data['isDefault'])) {
                $isDefault = filter_var($data['isDefault'], FILTER_VALIDATE_BOOLEAN);
                $query->where('is_default', $isDefault);
            }

            // Limit results
            $limit = !empty($data['limit']) ? min((int)$data['limit'], 100) : 50;
            $seatMaps = $query->orderBy('created_at', 'desc')->limit($limit)->get();

            $seatMapData = $seatMaps->map(function ($seatMap) {
                $configurations = $seatMap->configurations->map(function ($config) {
                    return [
                        'id' => $config->id,
                        'seat_type' => [
                            'id' => $config->seatType->id,
                            'name' => $config->seatType->name,
                            'class' => $config->seatType->class,
                            'space_factor' => $config->seatType->space_factor,
                            'unit_cost' => $config->seatType->unit_cost,
                        ],
                        'seat_count' => $config->seat_count,
                    ];
                })->toArray();

                return [
                    'id' => $seatMap->id,
                    'name' => $seatMap->name,
                    'description' => $seatMap->description,
                    'aircraft_base_type' => [
                        'id' => $seatMap->aircraftBaseType->id,
                        'name' => $seatMap->aircraftBaseType->full_name,
                        'manufacturer' => $seatMap->aircraftBaseType->manufacturer?->name,
                    ],
                    'is_default' => $seatMap->is_default,
                    'is_active' => $seatMap->is_active,
                    'total_seats' => $seatMap->total_seats,
                    'total_space_used' => $seatMap->total_space_used,
                    'seats_by_class' => $seatMap->seats_by_class,
                    'total_cost' => $seatMap->total_cost,
                    'configurations' => $configurations,
                    'user_id' => $seatMap->user_id,
                ];
            })->toArray();

            return [
                'success' => true,
                'message' => "Found " . count($seatMapData) . " seat map(s)",
                'seat_maps' => $seatMapData,
                'count' => count($seatMapData),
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
            'aircraftBaseTypeId' => '(optional) Filter seat maps by aircraft base type ID',
            'userId' => '(optional) Filter by user ID who created the seat map',
            'isActive' => '(optional) Filter by active status (true/false)',
            'isDefault' => '(optional) Filter by default status (true/false)',
            'limit' => '(optional) Maximum number of results to return (default: 50, max: 100)',
        ];
    }

    public function getIdentifier(): string
    {
        return 'fetchSeatMaps';
    }

    public function getDescription(): string
    {
        return 'Fetch seat map configurations with detailed seat type information and capacity breakdowns';
    }
}
