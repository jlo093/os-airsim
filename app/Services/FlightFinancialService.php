<?php

namespace App\Services;

use App\Models\AircraftFlight;
use App\Models\Company;
use App\Models\CompanyTransaction;
use App\Models\ScheduledFlight;
use App\Services\AccountingService;
use App\Services\CrewService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FlightFinancialService
{
    protected CrewService $crewService;
    protected AccountingService $accountingService;

    public function __construct(CrewService $crewService, AccountingService $accountingService)
    {
        $this->crewService = $crewService;
        $this->accountingService = $accountingService;
    }

    /**
     * Process financial impact when a flight transitions to 'in_flight' status
     */
    public function processFlightTakeoffCosts($flight): bool
    {
        $company = $flight->aircraft->company;
        
        // Check if company has sufficient crew for this flight
        if (!$this->crewService->hasRequiredCrew($company, $flight)) {
            Log::warning("Insufficient crew for flight {$this->getFlightIdentifier($flight)}", [
                'company_id' => $company->id,
                'flight_id' => $flight->id,
                'aircraft_type' => $flight->aircraft->baseType->iata_code ?? 'Unknown',
            ]);
            
            // Still allow flight but log the warning
            // In a more complex system, this could prevent takeoff
        }

        if ($flight instanceof ScheduledFlight) {
            return $this->processScheduledFlightCosts($flight);
        } elseif ($flight instanceof AircraftFlight) {
            return $this->processRepositioningFlightCosts($flight);
        }

        return false;
    }

    /**
     * Process costs for scheduled passenger flights
     */
    private function processScheduledFlightCosts(ScheduledFlight $flight): bool
    {
        $company = $flight->aircraft->company;
        
        // Get cost breakdown (uses existing calculation from ScheduledFlight model)
        $costs = $this->calculateScheduledFlightCosts($flight);
        
        return $this->deductCostsFromCompany($company, $costs, $flight);
    }

    /**
     * Process costs for repositioning/ferry flights
     */
    private function processRepositioningFlightCosts(AircraftFlight $flight): bool
    {
        $company = $flight->aircraft->company;
        
        // Calculate costs for repositioning flight
        $costs = $this->calculateRepositioningFlightCosts($flight);
        
        return $this->deductCostsFromCompany($company, $costs, $flight);
    }

    /**
     * Calculate costs for scheduled flights with real crew and maintenance costs
     */
    private function calculateScheduledFlightCosts(ScheduledFlight $flight): array
    {
        $company = $flight->aircraft->company;

        // Use the existing calculation from the model for base costs
        $profitLoss = $flight->profit_loss;
        $airportFees = $flight->airport_fees;

        // Calculate real crew costs
        $crewCosts = $this->crewService->calculateFlightCrewCost($company, $flight);

        // Calculate real maintenance costs based on selected provider
        $maintenanceCost = $this->calculateMaintenanceCost($flight);

        // Override the placeholder costs with real calculations
        $totalCosts = $profitLoss['costs']['total'] - $profitLoss['costs']['crew'] - $profitLoss['costs']['maintenance'] + $crewCosts['total'] + $maintenanceCost;

        return [
            'total' => $totalCosts,
            'breakdown' => [
                'fuel' => $profitLoss['costs']['fuel'],
                'crew' => $crewCosts['total'],
                'maintenance' => $maintenanceCost,
                'airport_fees' => $profitLoss['costs']['airport_fees'],
                'takeoff_fee' => $airportFees['takeoff_fee'],
                'landing_fee' => $airportFees['landing_fee'],
                'parking_fee' => $airportFees['parking_fee'],
                'passenger_facility_fees' => $airportFees['passenger_facility_fees'],
                'security_fees' => $airportFees['security_fees'],
                // Add crew cost breakdown
                'crew_breakdown' => $crewCosts['breakdown'],
            ]
        ];
    }

    /**
     * Calculate maintenance cost for a flight based on selected provider
     */
    private function calculateMaintenanceCost($flight): float
    {
        $aircraft = $flight->aircraft;
        $company = $aircraft->company;

        // Get the selected maintenance provider
        $maintenanceProvider = $company->getCurrentMaintenanceProvider();

        // If no provider is selected, use default
        if (!$maintenanceProvider) {
            $maintenanceProvider = \App\Models\MaintenanceProvider::getDefaultProvider();
        }

        // If still no provider, return a default cost
        if (!$maintenanceProvider) {
            // Calculate flight time in hours
            if ($flight instanceof ScheduledFlight) {
                $flightHours = $flight->scheduled_departure->diffInMinutes($flight->scheduled_arrival) / 60;
            } else {
                $flightHours = $flight->distance_nm ?? 0 / ($flight->aircraft->baseType->cruise_speed_knots ?? 500);
            }
            return $flightHours * 45.00; // Default rate of $45/hour
        }

        // Calculate flight time in hours
        if ($flight instanceof ScheduledFlight) {
            $flightHours = $flight->scheduled_departure->diffInMinutes($flight->scheduled_arrival) / 60;
        } elseif ($flight instanceof AircraftFlight) {
            // For repositioning flights, calculate based on distance and aircraft speed
            $distance = $flight->distance_nm ?? 0;
            $cruiseSpeed = $flight->aircraft->baseType->cruise_speed_knots ?? 500;
            $flightHours = $distance / $cruiseSpeed;
        } else {
            $flightHours = 0;
        }

        return $maintenanceProvider->calculateMaintenanceCost($flightHours);
    }

    /**
     * Calculate costs for repositioning flights
     */
    private function calculateRepositioningFlightCosts(AircraftFlight $flight): array
    {
        // Get airport fees
        $originFees = $flight->departureAirport->getFeesWithDefaults();
        $destinationFees = $flight->arrivalAirport->getFeesWithDefaults();
        
        // Get aircraft specs
        $mtow = $flight->aircraft->baseType->mtow_tonnes ?? 50;
        
        // Calculate airport fees
        $takeoffFee = min(
            $originFees->landing_fee_per_tonne * $mtow,
            $originFees->landing_fee_cap ?? PHP_FLOAT_MAX
        );
        
        $landingFee = min(
            $destinationFees->landing_fee_per_tonne * $mtow,
            $destinationFees->landing_fee_cap ?? PHP_FLOAT_MAX
        );
        
        // Basic parking fee (simplified for repositioning)
        $parkingFee = 50;
        
        // Calculate fuel cost based on distance and aircraft type
        $fuelCost = $this->calculateRepositioningFuelCost($flight);
        
        // Calculate real crew cost for repositioning flight
        $company = $flight->aircraft->company;
        $crewCosts = $this->crewService->calculateFlightCrewCost($company, $flight);
        $crewCost = $crewCosts['total'] * 0.7; // Reduced cost for ferry flights (70% of normal)
        
        // Calculate real maintenance cost based on selected provider
        $maintenanceCost = $this->calculateMaintenanceCost($flight);
        
        $totalAirportFees = $takeoffFee + $landingFee + $parkingFee;
        $totalCosts = $fuelCost + $crewCost + $maintenanceCost + $totalAirportFees;
        
        return [
            'total' => $totalCosts,
            'breakdown' => [
                'fuel' => $fuelCost,
                'crew' => $crewCost,
                'maintenance' => $maintenanceCost,
                'airport_fees' => $totalAirportFees,
                'takeoff_fee' => $takeoffFee,
                'landing_fee' => $landingFee,
                'parking_fee' => $parkingFee,
                'passenger_facility_fees' => 0, // No passengers on ferry flights
                'security_fees' => 0, // Minimal security for ferry flights
            ]
        ];
    }

    /**
     * Calculate fuel cost for repositioning flights
     */
    private function calculateRepositioningFuelCost(AircraftFlight $flight): float
    {
        $distance = $flight->distance_nm ?? 0;
        
        // Aircraft fuel consumption rates (gallons per nautical mile)
        $fuelConsumptionRates = [
            'B738' => 0.85,
            'B739' => 0.87,
            'A320' => 0.83,
            'A321' => 0.95,
            'B777' => 1.8,
            'B787' => 1.2,
            'A330' => 1.6,
            'A350' => 1.1,
        ];
        
        $aircraftType = $flight->aircraft->baseType->iata_code;
        $consumptionRate = $fuelConsumptionRates[$aircraftType] ?? 0.85;
        
        // Calculate fuel needed
        $gallonsNeeded = $distance * $consumptionRate;
        
        // Add 10% reserve for repositioning
        $gallonsWithReserve = $gallonsNeeded * 1.1;
        
        // Fuel price per gallon (simplified - could be dynamic)
        $fuelPricePerGallon = 5.50;
        
        return $gallonsWithReserve * $fuelPricePerGallon;
    }

    /**
     * Deduct costs from company balance and log individual transactions
     */
    private function deductCostsFromCompany(Company $company, array $costs, $flight): bool
    {
        return DB::transaction(function () use ($company, $costs, $flight) {
            // Log individual transactions for each cost component using AccountingService
            $this->logIndividualFlightTransactions($company, $flight, $costs);

            Log::info("Flight costs deducted for {$this->getFlightIdentifier($flight)}", [
                'company_id' => $company->id,
                'total_cost' => $costs['total'],
                'new_balance' => $company->fresh()->balance,
            ]);

            return true;
        });
    }

    /**
     * Log individual transactions for each cost component
     */
    private function logIndividualFlightTransactions(Company $company, $flight, array $costs): void
    {
        $flightType = $flight instanceof ScheduledFlight ? 'scheduled' : 'repositioning';
        $flightIdentifier = $this->getFlightIdentifier($flight);
        $route = $flightType === 'scheduled' 
            ? sprintf('%s-%s', ($flight->originAirport ?? $flight->route?->originAirport)?->iata_code, ($flight->destinationAirport ?? $flight->route?->destinationAirport)?->iata_code)
            : "{$flight->departureAirport->iata_code}-{$flight->arrivalAirport->iata_code}";

        $baseMetadata = [
            'flight_type' => $flightType,
            'flight_identifier' => $flightIdentifier,
            'aircraft_registration' => $flight->aircraft->registration,
            'route' => $route,
        ];

        // Create individual transactions for each cost component using AccountingService
        if ($costs['breakdown']['fuel'] > 0) {
            $this->accountingService->expense(
                $company,
                'fuel',
                $costs['breakdown']['fuel'],
                "Fuel cost for flight {$flightIdentifier} ({$route})",
                get_class($flight),
                $flight->id,
                array_merge($baseMetadata, [
                    'cost_type' => 'fuel',
                    'aircraft_type' => $flight->aircraft->baseType->iata_code ?? 'Unknown',
                ])
            );
        }

        if ($costs['breakdown']['crew'] > 0) {
            $this->accountingService->expense(
                $company,
                'crew',
                $costs['breakdown']['crew'],
                "Crew cost for flight {$flightIdentifier} ({$route})",
                get_class($flight),
                $flight->id,
                array_merge($baseMetadata, [
                    'cost_type' => 'crew',
                ])
            );
        }

        if ($costs['breakdown']['maintenance'] > 0) {
            $this->accountingService->expense(
                $company,
                'aircraft_maintenance',
                $costs['breakdown']['maintenance'],
                "Maintenance cost for flight {$flightIdentifier} ({$route})",
                get_class($flight),
                $flight->id,
                array_merge($baseMetadata, [
                    'cost_type' => 'maintenance',
                ])
            );
        }

        // Create individual airport fee transactions
        $this->createAirportFeeTransactions($company, $flight, $costs, $baseMetadata, $flightIdentifier, $route);
    }

    /**
     * Create individual transactions for each airport fee component
     */
    private function createAirportFeeTransactions(Company $company, $flight, array $costs, array $baseMetadata, string $flightIdentifier, string $route): void
    {
        $airportFeeComponents = [
            'takeoff_fee' => 'Takeoff fee',
            'landing_fee' => 'Landing fee', 
            'parking_fee' => 'Parking fee',
            'passenger_facility_fees' => 'Passenger facility fee',
            'security_fees' => 'Security fee',
        ];

        foreach ($airportFeeComponents as $feeType => $description) {
            if (isset($costs['breakdown'][$feeType]) && $costs['breakdown'][$feeType] > 0) {
                $this->accountingService->expense(
                    $company,
                    'airport_fees',
                    $costs['breakdown'][$feeType],
                    "{$description} for flight {$flightIdentifier} ({$route})",
                    get_class($flight),
                    $flight->id,
                    array_merge($baseMetadata, [
                        'cost_type' => $feeType,
                        'fee_category' => 'airport_fees',
                    ])
                );
            }
        }
    }

    /**
     * Get a readable flight identifier
     */
    private function getFlightIdentifier($flight): string
    {
        if ($flight instanceof ScheduledFlight) {
            $companyCode = $flight->aircraft->company->iata_code ?? 'XX';
            return "{$companyCode}{$flight->flight_number}";
        } else {
            return "FERRY-{$flight->id}";
        }
    }

    /**
     * Check if flight costs have already been processed
     */
    public function hasFlightCostsBeenProcessed($flight): bool
    {
        return CompanyTransaction::where('reference_type', get_class($flight))
            ->where('reference_id', $flight->id)
            ->whereIn('category', ['fuel', 'crew', 'maintenance', 'airport_fees'])
            ->exists();
    }
}