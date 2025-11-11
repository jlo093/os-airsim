<?php

namespace App\Services\NPC\Actions;

use App\Models\Route;
use Exception;

class DeleteRoute implements Action
{
    public function execute(array $data)
    {
        try {
            $route = Route::find($data['routeId']);
            if (!$route) {
                throw new Exception("Route with ID '{$data['routeId']}' not found.");
            }

            // Store route info for response
            $routeInfo = [
                'flight_number' => $route->flight_number,
                'origin' => $route->originAirport->iata_code ?? 'Unknown',
                'destination' => $route->destinationAirport->iata_code ?? 'Unknown',
            ];

            // Check if there are any active flights on this route
            $activeFlights = $route->scheduledFlights()
                ->where('status', 'in_progress')
                ->count();

            if ($activeFlights > 0) {
                throw new Exception("Cannot delete route with active flights. Wait for flights to complete.");
            }

            // Delete the route
            $route->delete();

            return [
                'success' => true,
                'message' => "Route deleted successfully: {$routeInfo['origin']} → {$routeInfo['destination']} (Flight {$routeInfo['flight_number']})",
                'deleted_route' => $routeInfo,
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
            'routeId' => 'The ID of the route to delete',
        ];
    }

    public function getIdentifier(): string
    {
        return 'deleteRoute';
    }

    public function getDescription(): string
    {
        return 'Delete an existing route from the network';
    }
}
