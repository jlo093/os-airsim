<?php

namespace App\Services\NPC\Actions;

use App\Models\Aircraft;
use App\Models\Airport;
use Exception;

class RelocateAircraft implements Action
{
    public function execute(array $data)
    {
        try {
            $aircraft = Aircraft::with(['baseType', 'currentAirport', 'company'])->find($data['aircraftId']);
            if (!$aircraft) {
                throw new Exception("Aircraft with ID '{$data['aircraftId']}' not found.");
            }

            $targetAirport = Airport::where('iata_code', $data['targetAirportCode'])->first();
            if (!$targetAirport) {
                throw new Exception("Target airport '{$data['targetAirportCode']}' not found.");
            }

            // Check if aircraft can be relocated
            if (!$aircraft->canBeRelocated()) {
                throw new Exception("Aircraft cannot be relocated. It must be on ground and not assigned to any flight.");
            }

            // Check if aircraft is already at target airport
            if ($aircraft->current_airport_id === $targetAirport->id) {
                throw new Exception("Aircraft is already at {$targetAirport->iata_code}.");
            }

            $currentLocation = $aircraft->currentAirport->iata_code ?? 'Unknown';

            // Calculate relocation cost (ferry flight cost)
            $distance = $this->calculateDistance(
                $aircraft->currentAirport->latitude,
                $aircraft->currentAirport->longitude,
                $targetAirport->latitude,
                $targetAirport->longitude
            );

            $fuelCostPerNM = 2.5; // Simplified fuel cost per nautical mile
            $relocationCost = $distance * $fuelCostPerNM;

            if ($aircraft->company->balance < $relocationCost) {
                throw new Exception("Insufficient funds for relocation. Required: {$relocationCost}, Available: {$aircraft->company->balance}");
            }

            // Update aircraft location
            $aircraft->current_airport_id = $targetAirport->id;
            $aircraft->save();

            // Deduct relocation cost
            $aircraft->company->balance -= $relocationCost;
            $aircraft->company->save();

            // Record transaction
            $aircraft->company->recordTransaction(
                'expense',
                'aircraft_relocation',
                $relocationCost,
                "Relocated {$aircraft->registration} from {$currentLocation} to {$targetAirport->iata_code}",
                ['aircraft_id' => $aircraft->id, 'distance_nm' => $distance]
            );

            return [
                'success' => true,
                'message' => "Aircraft {$aircraft->registration} relocated from {$currentLocation} to {$targetAirport->iata_code}",
                'aircraft_id' => $aircraft->id,
                'from' => $currentLocation,
                'to' => $targetAirport->iata_code,
                'distance_nm' => round($distance, 2),
                'cost' => $relocationCost,
                'remaining_balance' => $aircraft->company->balance,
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
            'aircraftId' => 'The ID of the aircraft to relocate',
            'targetAirportCode' => 'IATA code of the destination airport',
        ];
    }

    public function getIdentifier(): string
    {
        return 'relocateAircraft';
    }

    public function getDescription(): string
    {
        return 'Relocate an aircraft to a different airport (ferry flight)';
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2): float
    {
        $earthRadius = 3440.065; // Earth radius in nautical miles

        $lat1 = deg2rad($lat1);
        $lon1 = deg2rad($lon1);
        $lat2 = deg2rad($lat2);
        $lon2 = deg2rad($lon2);

        $dlat = $lat2 - $lat1;
        $dlon = $lon2 - $lon1;

        $a = sin($dlat / 2) * sin($dlat / 2) + cos($lat1) * cos($lat2) * sin($dlon / 2) * sin($dlon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
