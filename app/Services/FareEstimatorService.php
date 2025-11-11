<?php

namespace App\Services;

use App\Models\Route;
use App\Models\FuelPrice;

class FareEstimatorService
{
    protected AircraftCategoryService $categoryService;

    public function __construct(AircraftCategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }
    /**
     * Calculate comprehensive fare estimates for a given route
     */
    public function calculateFareEstimates(Route $route): array
    {
        $route->load([
            'aircraft.baseType.crewRequirement',
            'aircraft.seatMap.configurations.seatType',
            'aircraft.company.crewMembers',
            'originAirport.fees',
            'destinationAirport.fees'
        ]);

        // Calculate all cost components
        $costs = $this->calculateRouteCosts($route);

        // Get seat configuration
        $seatConfig = $this->getSeatConfiguration($route);

        // Calculate break-even fares at different load factors
        $breakEvenFares = $this->calculateBreakEvenFares($costs, $seatConfig);

        // Calculate price suggestions with margins
        $priceSuggestions = $this->calculatePriceSuggestions($breakEvenFares, $seatConfig);

        return [
            'costs' => $costs,
            'seat_configuration' => $seatConfig,
            'break_even_fares' => $breakEvenFares,
            'price_suggestions' => $priceSuggestions,
            'route_info' => [
                'flight_number' => $route->flight_number,
                'origin' => $route->originAirport->iata_code,
                'destination' => $route->destinationAirport->iata_code,
                'distance_nm' => $route->distance_nm,
                'duration_minutes' => $route->flight_duration_minutes,
                'aircraft' => $route->aircraft->baseType->full_name,
                'registration' => $route->aircraft->registration,
            ]
        ];
    }

    /**
     * Calculate all cost components for the route
     */
    private function calculateRouteCosts(Route $route): array
    {
        $aircraft = $route->aircraft;
        $flightHours = $route->flight_duration_minutes / 60;

        // 1. Fuel Cost
        $fuelCost = $this->calculateFuelCost($aircraft, $flightHours);

        // 2. Crew Cost
        $crewCost = $this->calculateCrewCost($aircraft, $route);

        // 3. Maintenance Cost
        $maintenanceCost = $this->calculateMaintenanceCost($aircraft, $flightHours);

        // 4. Airport Fees
        $airportFees = $this->calculateAirportFees($route);

        // 5. Lease Cost (if applicable)
        $leaseCost = $this->calculateLeaseCost($aircraft, $route);

        $totalCost = $fuelCost + $crewCost + $maintenanceCost + $airportFees['total'] + $leaseCost;

        return [
            'fuel' => round($fuelCost, 2),
            'crew' => round($crewCost, 2),
            'maintenance' => round($maintenanceCost, 2),
            'airport_fees' => $airportFees,
            'lease' => round($leaseCost, 2),
            'total' => round($totalCost, 2),
        ];
    }

    /**
     * Calculate fuel cost
     */
    private function calculateFuelCost($aircraft, float $flightHours): float
    {
        $fuelConsumptionPerHour = $aircraft->baseType->fuel_consumption_per_hour ?? 2000; // kg/hour

        // Get current fuel price
        $fuelPrice = FuelPrice::getCurrentPrice();
        $fuelPricePerKg = $fuelPrice ? $fuelPrice->price_per_ton / 1000 : 0.87;

        return $flightHours * $fuelConsumptionPerHour * $fuelPricePerKg;
    }

    /**
     * Calculate crew cost per flight based on flight hours
     */
    private function calculateCrewCost($aircraft, Route $route): float
    {
        $company = $aircraft->company;
        $crewRequirement = $aircraft->baseType->crewRequirement;

        if (!$crewRequirement) {
            return 0;
        }

        // Determine aircraft category for salary scaling
        $aircraftCategory = $this->categoryService->getAircraftCategory($aircraft->baseType);
        $salaryDefaults = $this->categoryService->getCrewSalaryDefaults($aircraftCategory);

        // Get average crew salaries, using category-specific defaults
        $avgCaptainSalary = $company->crewMembers()->active()->byRole('captain')->avg('base_salary_monthly') ?? $salaryDefaults['captain'];
        $avgFirstOfficerSalary = $company->crewMembers()->active()->byRole('first_officer')->avg('base_salary_monthly') ?? $salaryDefaults['first_officer'];
        $avgFlightAttendantSalary = $company->crewMembers()->active()->byRole('flight_attendant')->avg('base_salary_monthly') ?? $salaryDefaults['flight_attendant'];

        // Calculate hourly crew cost (assuming 110 flight hours per week)
        $weeklyFlightHours = 110;
        $hourlyCaptainCost = ($avgCaptainSalary / 4.33) / $weeklyFlightHours;
        $hourlyFirstOfficerCost = ($avgFirstOfficerSalary / 4.33) / $weeklyFlightHours;
        $hourlyFlightAttendantCost = ($avgFlightAttendantSalary / 4.33) / $weeklyFlightHours;

        // Calculate total hourly crew cost
        $totalHourlyCrew = 0;
        $totalHourlyCrew += $crewRequirement->captains_required * $hourlyCaptainCost;
        $totalHourlyCrew += $crewRequirement->first_officers_required * $hourlyFirstOfficerCost;
        $totalHourlyCrew += $crewRequirement->flight_attendants_required * $hourlyFlightAttendantCost;

        // Calculate cost for this flight's duration
        $flightHours = $route->flight_duration_minutes / 60;

        return $totalHourlyCrew * $flightHours;
    }

    /**
     * Calculate maintenance cost
     */
    private function calculateMaintenanceCost($aircraft, float $flightHours): float
    {
        return $aircraft->calculateMaintenanceCost($flightHours);
    }

    /**
     * Calculate airport fees
     */
    private function calculateAirportFees(Route $route): array
    {
        $originFees = $route->originAirport->getFeesWithDefaults();
        $destinationFees = $route->destinationAirport->getFeesWithDefaults();
        $mtow = $route->aircraft->baseType->mtow_tonnes ?? 50;

        // Calculate individual fees
        $takeoffFee = min(
            $originFees->landing_fee_per_tonne * $mtow,
            $originFees->landing_fee_cap ?? PHP_FLOAT_MAX
        );

        $landingFee = min(
            $destinationFees->landing_fee_per_tonne * $mtow,
            $destinationFees->landing_fee_cap ?? PHP_FLOAT_MAX
        );

        // Parking fee based on aircraft size
        $parkingFee = $mtow * 2;

        // Passenger facility fees (estimate based on typical capacity)
        $totalCapacity = $route->aircraft->baseType->passenger_capacity ?? 150;
        $passengerFacilityFee = $totalCapacity * 4.50; // $4.50 per passenger capacity

        // Security fees
        $securityFee = $totalCapacity * 5.40; // $5.40 per passenger capacity

        $total = $takeoffFee + $landingFee + $parkingFee + $passengerFacilityFee + $securityFee;

        return [
            'takeoff' => round($takeoffFee, 2),
            'landing' => round($landingFee, 2),
            'parking' => round($parkingFee, 2),
            'passenger_facility' => round($passengerFacilityFee, 2),
            'security' => round($securityFee, 2),
            'total' => round($total, 2),
        ];
    }

    /**
     * Calculate lease cost per flight based on flight hours (if applicable)
     */
    private function calculateLeaseCost($aircraft, Route $route): float
    {
        if ($aircraft->ownership_type !== 'leased' || !$aircraft->weekly_lease_rate) {
            return 0;
        }

        // Calculate hourly lease rate based on 110 flight hours per week
        $weeklyFlightHours = 110;
        $hourlyLeaseRate = $aircraft->weekly_lease_rate / $weeklyFlightHours;

        // Calculate cost for this flight's duration
        $flightHours = $route->flight_duration_minutes / 60;

        return $hourlyLeaseRate * $flightHours;
    }

    /**
     * Get seat configuration from aircraft seat map
     */
    private function getSeatConfiguration(Route $route): array
    {
        $seatMap = $route->aircraft->seatMap;

        if (!$seatMap) {
            return [
                'total_seats' => 0,
                'by_class' => [],
            ];
        }

        $seatsByClass = [];
        $totalSeats = 0;

        // Group configurations by seat type class
        foreach ($seatMap->configurations as $config) {
            $classType = $config->seatType->class;

            if (!isset($seatsByClass[$classType])) {
                $seatsByClass[$classType] = [
                    'seats' => 0,
                    'class_name' => $config->seatType->class_label,
                ];
            }

            $seatsByClass[$classType]['seats'] += $config->seat_count;
            $totalSeats += $config->seat_count;
        }

        return [
            'total_seats' => $totalSeats,
            'by_class' => $seatsByClass,
        ];
    }

    /**
     * Calculate break-even fares at different load factors
     */
    private function calculateBreakEvenFares(array $costs, array $seatConfig): array
    {
        $loadFactors = [50, 60, 70, 80, 90];
        $breakEvenFares = [];

        foreach ($loadFactors as $loadFactor) {
            $passengerCount = ceil($seatConfig['total_seats'] * ($loadFactor / 100));

            if ($passengerCount == 0) {
                continue;
            }

            // Calculate break-even per passenger (simple average)
            $breakEvenPerPassenger = $costs['total'] / $passengerCount;

            // Distribute across classes with premium multipliers
            $faresByClass = [];

            foreach ($seatConfig['by_class'] as $classType => $classInfo) {
                $multiplier = $this->getClassMultiplier($classType);
                $seatsInClass = $classInfo['seats'];
                $seatsOccupied = ceil($seatsInClass * ($loadFactor / 100));

                // Calculate fare with class multiplier
                $classFare = $breakEvenPerPassenger * $multiplier;

                $faresByClass[$classType] = [
                    'fare' => round($classFare, 2),
                    'seats_total' => $seatsInClass,
                    'seats_occupied' => $seatsOccupied,
                    'revenue' => round($classFare * $seatsOccupied, 2),
                ];
            }

            $breakEvenFares[$loadFactor] = [
                'load_factor' => $loadFactor,
                'passengers' => $passengerCount,
                'by_class' => $faresByClass,
                'total_revenue' => round(array_sum(array_column($faresByClass, 'revenue')), 2),
                'break_even' => round($costs['total'], 2),
            ];
        }

        return $breakEvenFares;
    }

    /**
     * Calculate price suggestions with margins
     */
    private function calculatePriceSuggestions(array $breakEvenFares, array $seatConfig): array
    {
        $margins = [5, 10, 15, 20];
        $suggestions = [];

        // Use 70% load factor as baseline
        $baselineFares = $breakEvenFares[70] ?? reset($breakEvenFares);

        foreach ($margins as $margin) {
            $marginMultiplier = 1 + ($margin / 100);
            $suggestionByClass = [];

            foreach ($baselineFares['by_class'] as $classType => $classData) {
                $suggestedFare = $classData['fare'] * $marginMultiplier;
                $seatsOccupied = $classData['seats_occupied'];

                $suggestionByClass[$classType] = [
                    'fare' => round($suggestedFare, 2),
                    'seats_occupied' => $seatsOccupied,
                    'revenue' => round($suggestedFare * $seatsOccupied, 2),
                ];
            }

            $suggestions[$margin] = [
                'margin_percent' => $margin,
                'by_class' => $suggestionByClass,
                'total_revenue' => round(array_sum(array_column($suggestionByClass, 'revenue')), 2),
            ];
        }

        return $suggestions;
    }

    /**
     * Get fare multiplier for different classes
     */
    private function getClassMultiplier(string $classType): float
    {
        return match($classType) {
            'first' => 3.0,
            'business' => 2.0,
            'premium_economy' => 1.3,
            'economy' => 1.0,
            default => 1.0,
        };
    }

}
