<?php

namespace App\Services\NPC\Actions;

use App\Models\Route;
use Exception;

class UpdateRouteStatus implements Action
{
    public function execute(array $data)
    {
        try {
            $route = Route::with(['originAirport', 'destinationAirport'])->find($data['routeId']);
            if (!$route) {
                throw new Exception("Route with ID '{$data['routeId']}' not found.");
            }

            $isActive = filter_var($data['isActive'], FILTER_VALIDATE_BOOLEAN);

            // Store previous status
            $previousStatus = $route->is_active ? 'active' : 'inactive';
            $newStatus = $isActive ? 'active' : 'inactive';

            if ($route->is_active === $isActive) {
                return [
                    'success' => true,
                    'message' => "Route is already {$newStatus}",
                    'route_id' => $route->id,
                    'status' => $newStatus,
                ];
            }

            // Update route status
            $route->is_active = $isActive;
            $route->save();

            $origin = $route->originAirport->iata_code ?? 'Unknown';
            $destination = $route->destinationAirport->iata_code ?? 'Unknown';

            return [
                'success' => true,
                'message' => "Route {$route->flight_number} ({$origin} → {$destination}) status changed from {$previousStatus} to {$newStatus}",
                'route_id' => $route->id,
                'flight_number' => $route->flight_number,
                'previous_status' => $previousStatus,
                'new_status' => $newStatus,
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
            'routeId' => 'The ID of the route to update',
            'isActive' => 'Boolean: true to activate route, false to deactivate',
        ];
    }

    public function getIdentifier(): string
    {
        return 'updateRouteStatus';
    }

    public function getDescription(): string
    {
        return 'Activate or deactivate a route';
    }
}
