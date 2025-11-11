<?php

namespace App\Services\NPC\Actions;

use App\Models\Aircraft;
use Exception;

class SellAircraft implements Action
{
    public function execute(array $data)
    {
        try {
            $aircraft = Aircraft::with(['baseType', 'company'])->find($data['aircraftId']);
            if (!$aircraft) {
                throw new Exception("Aircraft with ID '{$data['aircraftId']}' not found.");
            }

            // Check if aircraft can be sold
            if (!$aircraft->canBeListedForSale()) {
                throw new Exception("Aircraft cannot be sold. It must be purchased (not leased) and on the ground.");
            }

            // Check if aircraft has active routes
            $activeRoutes = $aircraft->routes()->where('is_active', true)->count();
            if ($activeRoutes > 0) {
                throw new Exception("Aircraft has {$activeRoutes} active route(s). Deactivate or delete routes before selling.");
            }

            // Calculate sale price (depreciation based on flight hours)
            $purchasePrice = $aircraft->purchase_price;
            $flightHours = $aircraft->total_flight_hours ?? 0;
            $depreciationRate = 0.00005; // 0.005% per flight hour
            $depreciation = $purchasePrice * $depreciationRate * $flightHours;
            $salePrice = max($purchasePrice * 0.3, $purchasePrice - $depreciation); // Minimum 30% of purchase price

            $salePrice = $data['salePrice'] ?? $salePrice;

            $company = $aircraft->company;
            $registration = $aircraft->registration;
            $aircraftType = $aircraft->baseType->name ?? 'Unknown';

            // Add sale price to company balance
            $company->balance += $salePrice;
            $company->save();

            // Record transaction
            $company->recordTransaction(
                'income',
                'aircraft_sale',
                $salePrice,
                "Sold {$aircraftType} - {$registration}",
                [
                    'aircraft_id' => $aircraft->id,
                    'flight_hours' => $flightHours,
                    'original_price' => $purchasePrice,
                ]
            );

            // Delete the aircraft
            $aircraft->delete();

            return [
                'success' => true,
                'message' => "Aircraft sold successfully: {$aircraftType} ({$registration})",
                'aircraft_type' => $aircraftType,
                'registration' => $registration,
                'sale_price' => $salePrice,
                'flight_hours' => $flightHours,
                'remaining_balance' => $company->balance,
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
            'aircraftId' => 'The ID of the aircraft to sell',
            'salePrice' => 'Optional: Custom sale price (if not provided, calculated based on depreciation)',
        ];
    }

    public function getIdentifier(): string
    {
        return 'sellAircraft';
    }

    public function getDescription(): string
    {
        return 'Sell an owned aircraft from the fleet';
    }
}
