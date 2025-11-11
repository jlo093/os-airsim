<?php

namespace App\Services\NPC\Actions;

use App\Models\AircraftBaseType;
use App\Models\SeatMap;
use App\Models\SeatMapConfiguration;
use App\Models\SeatType;
use Exception;
use Illuminate\Support\Facades\DB;

class CreateSeatMap implements Action
{
    public function execute(array $data)
    {
        try {
            // Validate required fields
            if (empty($data['aircraftBaseTypeId'])) {
                throw new Exception("aircraftBaseTypeId is required");
            }

            if (empty($data['name'])) {
                throw new Exception("name is required");
            }

            if (empty($data['configurations']) || !is_array($data['configurations'])) {
                throw new Exception("configurations array is required with at least one seat type configuration");
            }

            // Get aircraft base type
            $baseType = AircraftBaseType::find($data['aircraftBaseTypeId']);
            if (!$baseType) {
                throw new Exception("Aircraft base type with ID '{$data['aircraftBaseTypeId']}' not found");
            }

            // Validate configurations
            $totalSeats = 0;
            $totalSpace = 0;
            $configDetails = [];

            foreach ($data['configurations'] as $config) {
                if (empty($config['seatTypeId']) || empty($config['seatCount'])) {
                    throw new Exception("Each configuration must have seatTypeId and seatCount");
                }

                $seatType = SeatType::find($config['seatTypeId']);
                if (!$seatType) {
                    throw new Exception("Seat type with ID '{$config['seatTypeId']}' not found");
                }

                if (!$seatType->is_active) {
                    throw new Exception("Seat type '{$seatType->name}' is not active");
                }

                $seatCount = (int) $config['seatCount'];
                if ($seatCount <= 0) {
                    throw new Exception("Seat count must be greater than 0");
                }

                $totalSeats += $seatCount;
                $totalSpace += $seatCount * $seatType->space_factor;

                $configDetails[] = [
                    'seat_type' => $seatType,
                    'seat_count' => $seatCount,
                ];
            }

            // Validate total seats don't exceed aircraft capacity
            if ($totalSeats > $baseType->passenger_capacity) {
                throw new Exception(
                    "Total seats ({$totalSeats}) exceeds aircraft capacity ({$baseType->passenger_capacity})"
                );
            }

            // Create seat map in transaction
            $seatMap = DB::transaction(function () use ($data, $baseType, $configDetails, $totalSeats, $totalSpace) {
                $seatMap = SeatMap::create([
                    'aircraft_base_type_id' => $baseType->id,
                    'user_id' => $data['userId'] ?? null,
                    'name' => $data['name'],
                    'description' => $data['description'] ?? null,
                    'is_default' => isset($data['isDefault'])
                        ? filter_var($data['isDefault'], FILTER_VALIDATE_BOOLEAN)
                        : false,
                    'is_active' => true,
                ]);

                // Create configurations
                foreach ($configDetails as $config) {
                    SeatMapConfiguration::create([
                        'seat_map_id' => $seatMap->id,
                        'seat_type_id' => $config['seat_type']->id,
                        'seat_count' => $config['seat_count'],
                    ]);
                }

                return $seatMap->load('configurations.seatType', 'aircraftBaseType');
            });

            // Prepare response
            $configurations = $seatMap->configurations->map(function ($config) {
                return [
                    'id' => $config->id,
                    'seat_type' => [
                        'id' => $config->seatType->id,
                        'name' => $config->seatType->name,
                        'class' => $config->seatType->class,
                        'space_factor' => $config->seatType->space_factor,
                    ],
                    'seat_count' => $config->seat_count,
                ];
            })->toArray();

            return [
                'success' => true,
                'message' => "Seat map '{$seatMap->name}' created successfully",
                'seat_map' => [
                    'id' => $seatMap->id,
                    'name' => $seatMap->name,
                    'description' => $seatMap->description,
                    'aircraft_base_type' => [
                        'id' => $baseType->id,
                        'name' => $baseType->full_name,
                    ],
                    'is_default' => $seatMap->is_default,
                    'total_seats' => $seatMap->total_seats,
                    'total_space_used' => $seatMap->total_space_used,
                    'total_cost' => $seatMap->total_cost,
                    'seats_by_class' => $seatMap->seats_by_class,
                    'configurations' => $configurations,
                ],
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
            'aircraftBaseTypeId' => '(required) ID of the aircraft base type this seat map is for',
            'name' => '(required) Name of the seat map configuration',
            'description' => '(optional) Description of the seat map',
            'userId' => '(optional) ID of the user creating this seat map',
            'isDefault' => '(optional) Whether this should be the default seat map for this aircraft type (true/false)',
            'configurations' => '(required) Array of seat configurations. Each must have: seatTypeId (integer), seatCount (integer). Example: [{"seatTypeId": 1, "seatCount": 150}, {"seatTypeId": 2, "seatCount": 20}]',
        ];
    }

    public function getIdentifier(): string
    {
        return 'createSeatMap';
    }

    public function getDescription(): string
    {
        return 'Create a new seat map configuration for an aircraft type. Define different seat types and quantities to customize cabin layout. Validates against aircraft capacity.';
    }
}
