<?php

namespace App\Services\NPC\Actions;

use App\Models\Aircraft;
use App\Models\AircraftBaseType;
use App\Models\Airport;
use Exception;
use Illuminate\Support\Str;

class PurchaseAircraft implements Action
{
    public function execute(array $data)
    {
        try {
            $baseType = AircraftBaseType::find($data['baseTypeId']);
            if (!$baseType) {
                throw new Exception("Aircraft base type with ID '{$data['baseTypeId']}' not found.");
            }

            $airport = Airport::where('iata_code', $data['airportCode'])->first();
            if (!$airport) {
                throw new Exception("Airport with code '{$data['airportCode']}' not found.");
            }

            // Assuming company is passed in context or retrieved from auth
            $company = \App\Models\Company::find($data['companyId']);
            if (!$company) {
                throw new Exception("Company not found.");
            }

            // Check if company has sufficient balance
            $purchasePrice = $baseType->list_price;
            if ($company->balance < $purchasePrice) {
                throw new Exception("Insufficient funds. Required: {$purchasePrice}, Available: {$company->balance}");
            }

            // Generate unique registration
            $registration = $this->generateRegistration($company);

            // Create aircraft
            $aircraft = Aircraft::create([
                'company_id' => $company->id,
                'base_type_id' => $baseType->id,
                'registration' => $registration,
                'purchase_price' => $purchasePrice,
                'current_airport_id' => $airport->id,
                'status' => 'on_ground',
                'ownership_type' => 'purchased',
                'for_sale' => false,
                'total_flight_hours' => 0,
                'needs_maintenance' => false,
            ]);

            // Deduct purchase price from balance
            $company->balance -= $purchasePrice;
            $company->save();

            // Record transaction
            $company->recordTransaction(
                'expense',
                'aircraft_purchase',
                $purchasePrice,
                "Purchased {$baseType->name} - {$registration}",
                ['aircraft_id' => $aircraft->id]
            );

            return [
                'success' => true,
                'message' => "Aircraft purchased successfully: {$baseType->name} ({$registration})",
                'aircraft_id' => $aircraft->id,
                'registration' => $registration,
                'cost' => $purchasePrice,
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
            'companyId' => 'The ID of the company purchasing the aircraft',
            'baseTypeId' => 'The ID of the aircraft base type to purchase',
            'airportCode' => 'IATA code of the airport where aircraft will be delivered',
        ];
    }

    public function getIdentifier(): string
    {
        return 'purchaseAircraft';
    }

    public function getDescription(): string
    {
        return 'Purchase a new aircraft for the fleet';
    }

    private function generateRegistration($company): string
    {
        $prefix = strtoupper(substr($company->iata_code, 0, 2));
        $random = strtoupper(Str::random(3));
        $registration = "{$prefix}-{$random}";

        // Ensure uniqueness
        while (Aircraft::where('registration', $registration)->exists()) {
            $random = strtoupper(Str::random(3));
            $registration = "{$prefix}-{$random}";
        }

        return $registration;
    }
}
