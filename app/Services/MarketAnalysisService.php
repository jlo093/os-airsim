<?php

namespace App\Services;

use App\Models\Airport;
use App\Models\AircraftBaseType;
use App\Models\Route;
use App\Models\ScheduledFlight;
use App\Models\Company;
use App\Models\FuelPrice;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class MarketAnalysisService
{
    /**
     * Analyze a route-pair (origin & destination) and return comprehensive market data
     */
    public function analyzeRoutePair(Airport $origin, Airport $destination, ?Company $forCompany = null): array
    {
        // Load relationships
        $origin->load('country');
        $destination->load('country');
        
        // Calculate route distance
        $distance = $this->calculateDistance($origin, $destination);
        
        // Find viable aircraft
        $viableAircraft = $this->findViableAircraft($origin, $destination);
        
        // Find competitors
        $competitors = $this->findCompetitors($origin, $destination, $forCompany);
        
        // Calculate airport fees
        $airportFees = $this->calculateAirportFees($origin, $destination, $viableAircraft);
        
        // Estimate fuel costs
        $fuelCosts = $this->estimateFuelCosts($origin, $destination, $viableAircraft);
        
        // Get existing routes on this pair
        $existingRoutes = $this->getExistingRoutes($origin, $destination);
        
        // Get flight frequency statistics
        $frequencyStats = $this->getFrequencyStatistics($origin, $destination);
        
        // Calculate market metrics
        $marketMetrics = $this->calculateMarketMetrics($origin, $destination, $competitors, $existingRoutes);
        
        // Get airport characteristics
        $airportCharacteristics = $this->getAirportCharacteristics($origin, $destination);
        
        return [
            'origin' => [
                'id' => $origin->id,
                'name' => $origin->name,
                'iata_code' => $origin->iata_code,
                'city' => $origin->city,
                'country' => $origin->country->name ?? null,
                'traffic_level' => $origin->traffic_level,
            ],
            'destination' => [
                'id' => $destination->id,
                'name' => $destination->name,
                'iata_code' => $destination->iata_code,
                'city' => $destination->city,
                'country' => $destination->country->name ?? null,
                'traffic_level' => $destination->traffic_level,
            ],
            'route' => [
                'distance_nm' => round($distance, 2),
                'distance_km' => round($distance * 1.852, 2),
                'estimated_flight_time_minutes' => $this->estimateFlightTime($distance),
                'route_category' => $this->categorizeRoute($distance),
            ],
            'viable_aircraft' => $viableAircraft,
            'competitors' => $competitors,
            'airport_fees' => $airportFees,
            'fuel_costs' => $fuelCosts,
            'existing_routes' => $existingRoutes,
            'frequency_statistics' => $frequencyStats,
            'market_metrics' => $marketMetrics,
            'airport_characteristics' => $airportCharacteristics,
        ];
    }

    /**
     * Calculate great circle distance between two airports in nautical miles
     */
    private function calculateDistance(Airport $origin, Airport $destination): float
    {
        $lat1 = deg2rad($origin->latitude);
        $lon1 = deg2rad($origin->longitude);
        $lat2 = deg2rad($destination->latitude);
        $lon2 = deg2rad($destination->longitude);

        $deltaLat = $lat2 - $lat1;
        $deltaLon = $lon2 - $lon1;

        $a = sin($deltaLat / 2) ** 2 + cos($lat1) * cos($lat2) * sin($deltaLon / 2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        $earthRadiusNM = 3440.065; // nautical miles
        return $earthRadiusNM * $c;
    }

    /**
     * Find viable aircraft types for this route
     */
    private function findViableAircraft(Airport $origin, Airport $destination): array
    {
        $distance = $this->calculateDistance($origin, $destination);
        
        // Get all aircraft base types with sufficient range
        $aircraftTypes = AircraftBaseType::with(['manufacturer', 'crewRequirement'])
            ->where('range_nm', '>=', $distance * 1.2) // Require 20% extra range for safety margins
            ->orderBy('passenger_capacity')
            ->get();

        $viable = [];
        
        foreach ($aircraftTypes as $type) {
            // Estimate flight time
            $flightTimeMinutes = $this->estimateFlightTime($distance, $type);
            $flightHours = $flightTimeMinutes / 60;
            
            // Estimate fuel consumption
            $fuelConsumption = $flightHours * ($type->fuel_consumption_per_hour ?? 2000);
            
            // Get fuel price
            $fuelPrice = FuelPrice::getCurrentPrice();
            $fuelPricePerKg = $fuelPrice ? $fuelPrice->price_per_ton / 1000 : 0.87;
            $fuelCost = $fuelConsumption * $fuelPricePerKg;
            
            // Calculate airport fees for this aircraft type
            $originFees = $origin->getFeesWithDefaults();
            $destFees = $destination->getFeesWithDefaults();
            
            $mtow = $type->mtow_tonnes ?? 50;
            $landingFee = min($destFees->landing_fee_per_tonne * $mtow, $destFees->landing_fee_cap ?? PHP_FLOAT_MAX);
            $takeoffFee = min($originFees->landing_fee_per_tonne * $mtow, $originFees->landing_fee_cap ?? PHP_FLOAT_MAX);
            $parkingFee = max(0, 2 - $destFees->free_parking_hours) * $destFees->getParkingFeeForCategory($this->getAircraftCategory($type->passenger_capacity));
            
            $totalAirportFees = $landingFee + $takeoffFee + $parkingFee;
            
            $viable[] = [
                'id' => $type->id,
                'model_name' => $type->model_name,
                'full_name' => $type->full_name,
                'manufacturer' => $type->manufacturer->name ?? 'Unknown',
                'passenger_capacity' => $type->passenger_capacity,
                'range_nm' => $type->range_nm,
                'fuel_consumption_per_hour' => $type->fuel_consumption_per_hour,
                'mtow_tonnes' => $type->mtow_tonnes,
                'estimated_flight_time_minutes' => $flightTimeMinutes,
                'estimated_fuel_cost' => round($fuelCost, 2),
                'estimated_airport_fees' => round($totalAirportFees, 2),
                'estimated_total_operating_cost' => round($fuelCost + $totalAirportFees, 2),
                'suitability_score' => $this->calculateSuitabilityScore($type, $distance),
            ];
        }
        
        // Sort by suitability score (higher is better)
        usort($viable, function($a, $b) {
            return $b['suitability_score'] <=> $a['suitability_score'];
        });
        
        return $viable;
    }

    /**
     * Calculate suitability score for an aircraft type on this route
     */
    private function calculateSuitabilityScore(AircraftBaseType $type, float $distance): float
    {
        $score = 100;
        
        // Penalize if range is too close to maximum (risk of not making it)
        $rangeUtilization = ($distance / $type->range_nm) * 100;
        if ($rangeUtilization > 80) {
            $score -= 30; // Too close to max range
        } elseif ($rangeUtilization > 60) {
            $score -= 15; // Getting close
        }
        
        // Prefer aircraft with reasonable capacity for route distance
        // Short routes benefit from smaller aircraft, long routes from larger
        if ($distance < 500) {
            // Short haul - prefer smaller aircraft
            if ($type->passenger_capacity > 200) {
                $score -= 20;
            }
        } elseif ($distance < 2000) {
            // Medium haul - prefer medium aircraft
            if ($type->passenger_capacity < 100 || $type->passenger_capacity > 300) {
                $score -= 15;
            }
        } else {
            // Long haul - prefer larger aircraft
            if ($type->passenger_capacity < 200) {
                $score -= 25;
            }
        }
        
        return max(0, $score);
    }

    /**
     * Find competitors operating on this route
     */
    private function findCompetitors(Airport $origin, Airport $destination, ?Company $excludeCompany = null): array
    {
        $routes = Route::with(['company', 'aircraft.baseType'])
            ->where('origin_airport_id', $origin->id)
            ->where('destination_airport_id', $destination->id)
            ->where('is_active', true)
            ->when($excludeCompany, function($query) use ($excludeCompany) {
                $query->where('company_id', '!=', $excludeCompany->id);
            })
            ->get();
        
        $competitors = [];
        $companies = $routes->groupBy('company_id');
        
        foreach ($companies as $companyId => $companyRoutes) {
            $company = $companyRoutes->first()->company;
            $totalFlights = $companyRoutes->count();
            
            // Get scheduled flights in the next 30 days
            $upcomingFlights = ScheduledFlight::whereHas('route', function($query) use ($origin, $destination) {
                $query->where('origin_airport_id', $origin->id)
                      ->where('destination_airport_id', $destination->id);
            })
            ->where('company_id', $companyId)
            ->where('flight_date', '>=', now())
            ->where('flight_date', '<=', now()->addDays(30))
            ->whereIn('status', ['scheduled', 'delayed'])
            ->count();
            
            // Get aircraft types used
            $aircraftTypes = $companyRoutes->pluck('aircraft.baseType.full_name')
                ->filter()
                ->unique()
                ->values()
                ->toArray();
            
            // Calculate average frequency per week
            $avgFrequency = $this->calculateAverageFrequency($companyRoutes);
            
            $competitors[] = [
                'company_id' => $company->id,
                'company_name' => $company->name,
                'iata_code' => $company->iata_code ?? null,
                'routes_count' => $totalFlights,
                'upcoming_flights_30d' => $upcomingFlights,
                'average_frequency_per_week' => round($avgFrequency, 1),
                'aircraft_types' => $aircraftTypes,
            ];
        }
        
        // Sort by route count (most active first)
        usort($competitors, function($a, $b) {
            return $b['routes_count'] <=> $a['routes_count'];
        });
        
        return $competitors;
    }

    /**
     * Calculate average frequency per week for a set of routes
     */
    private function calculateAverageFrequency($routes): float
    {
        $totalFrequency = 0;
        $routeCount = $routes->count();
        
        foreach ($routes as $route) {
            $operatingDays = is_array($route->operating_days) ? $route->operating_days : [];
            $frequency = count($operatingDays);
            $totalFrequency += $frequency;
        }
        
        return $routeCount > 0 ? $totalFrequency / $routeCount : 0;
    }

    /**
     * Calculate airport fees for the route
     */
    private function calculateAirportFees(Airport $origin, Airport $destination, array $viableAircraft): array
    {
        $originFees = $origin->getFeesWithDefaults();
        $destFees = $destination->getFeesWithDefaults();
        
        // Use average MTOW from viable aircraft for estimation
        $avgMTOW = collect($viableAircraft)->avg('mtow_tonnes') ?? 50;
        
        $landingFee = min($destFees->landing_fee_per_tonne * $avgMTOW, $destFees->landing_fee_cap ?? PHP_FLOAT_MAX);
        $takeoffFee = min($originFees->landing_fee_per_tonne * $avgMTOW, $originFees->landing_fee_cap ?? PHP_FLOAT_MAX);
        
        // Parking fee (assuming 2 hour turnaround)
        $parkingHours = max(0, 2 - $destFees->free_parking_hours);
        $avgCapacity = collect($viableAircraft)->avg('passenger_capacity') ?? 150;
        $parkingFee = $parkingHours * $destFees->getParkingFeeForCategory($this->getAircraftCategory($avgCapacity));
        
        // Passenger fees (per passenger, assuming average load factor)
        $avgPassengers = $avgCapacity * 0.75; // 75% load factor
        $passengerFacilityFees = $avgPassengers * ($originFees->passenger_facilities_charge + $destFees->passenger_facilities_charge);
        $securityFees = $avgPassengers * ($originFees->passenger_security_charge + $destFees->passenger_security_charge);
        
        return [
            'origin' => [
                'takeoff_fee' => round($takeoffFee, 2),
                'passenger_facility_charge' => $originFees->passenger_facilities_charge,
                'security_charge' => $originFees->passenger_security_charge,
            ],
            'destination' => [
                'landing_fee' => round($landingFee, 2),
                'parking_fee' => round($parkingFee, 2),
                'passenger_facility_charge' => $destFees->passenger_facilities_charge,
                'security_charge' => $destFees->passenger_security_charge,
            ],
            'per_passenger_total' => round($originFees->passenger_facilities_charge + $destFees->passenger_facilities_charge + 
                                           $originFees->passenger_security_charge + $destFees->passenger_security_charge, 2),
            'total_per_flight' => round($takeoffFee + $landingFee + $parkingFee + $passengerFacilityFees + $securityFees, 2),
        ];
    }

    /**
     * Estimate fuel costs for different aircraft types
     */
    private function estimateFuelCosts(Airport $origin, Airport $destination, array $viableAircraft): array
    {
        $distance = $this->calculateDistance($origin, $destination);
        $fuelPrice = FuelPrice::getCurrentPrice();
        $fuelPricePerKg = $fuelPrice ? $fuelPrice->price_per_ton / 1000 : 0.87;
        
        $costs = [];
        
        foreach ($viableAircraft as $aircraft) {
            $flightHours = $aircraft['estimated_flight_time_minutes'] / 60;
            $fuelConsumption = $flightHours * ($aircraft['fuel_consumption_per_hour'] ?? 2000);
            $fuelCost = $fuelConsumption * $fuelPricePerKg;
            
            $costs[] = [
                'aircraft_type' => $aircraft['full_name'],
                'fuel_consumption_kg' => round($fuelConsumption, 2),
                'fuel_cost' => round($fuelCost, 2),
            ];
        }
        
        return [
            'current_price_per_kg' => round($fuelPricePerKg, 2),
            'current_price_per_ton' => $fuelPrice ? $fuelPrice->price_per_ton : 870,
            'by_aircraft_type' => $costs,
            'average_cost' => round(collect($costs)->avg('fuel_cost'), 2),
            'min_cost' => round(collect($costs)->min('fuel_cost'), 2),
            'max_cost' => round(collect($costs)->max('fuel_cost'), 2),
        ];
    }

    /**
     * Get existing routes on this pair
     */
    private function getExistingRoutes(Airport $origin, Airport $destination): array
    {
        $routes = Route::with(['company', 'aircraft.baseType'])
            ->where('origin_airport_id', $origin->id)
            ->where('destination_airport_id', $destination->id)
            ->where('is_active', true)
            ->get();
        
        return $routes->map(function($route) {
            return [
                'id' => $route->id,
                'flight_number' => $route->full_flight_number,
                'company' => $route->company->name,
                'company_iata' => $route->company->iata_code ?? null,
                'aircraft' => $route->aircraft->baseType->full_name ?? 'Unknown',
                'departure_time' => $route->departure_time ? $route->departure_time->format('H:i') : null,
                'arrival_time' => $route->arrival_time ? $route->arrival_time->format('H:i') : null,
                'operating_days' => $route->operating_days_text,
                'effective_from' => $route->effective_from ? $route->effective_from->format('Y-m-d') : null,
                'effective_until' => $route->effective_until ? $route->effective_until->format('Y-m-d') : null,
            ];
        })->toArray();
    }

    /**
     * Get frequency statistics for this route
     */
    private function getFrequencyStatistics(Airport $origin, Airport $destination): array
    {
        // Get scheduled flights for the next 30 days
        $upcomingFlights = ScheduledFlight::whereHas('route', function($query) use ($origin, $destination) {
            $query->where('origin_airport_id', $origin->id)
                  ->where('destination_airport_id', $destination->id)
                  ->where('is_active', true);
        })
        ->where('flight_date', '>=', now())
        ->where('flight_date', '<=', now()->addDays(30))
        ->whereIn('status', ['scheduled', 'delayed'])
        ->get();
        
        $totalFlights = $upcomingFlights->count();
        $flightsPerWeek = $totalFlights / 4.3; // 30 days ≈ 4.3 weeks
        
        // Group by day of week
        $byDayOfWeek = [];
        foreach ($upcomingFlights as $flight) {
            $dayName = $flight->flight_date->format('l');
            $byDayOfWeek[$dayName] = ($byDayOfWeek[$dayName] ?? 0) + 1;
        }
        
        return [
            'total_flights_next_30d' => $totalFlights,
            'average_per_week' => round($flightsPerWeek, 1),
            'by_day_of_week' => $byDayOfWeek,
        ];
    }

    /**
     * Calculate market metrics
     */
    private function calculateMarketMetrics(Airport $origin, Airport $destination, array $competitors, array $existingRoutes): array
    {
        $competitorCount = count($competitors);
        $routeCount = count($existingRoutes);
        
        // Calculate market competitiveness
        $competitiveness = 'Low';
        if ($competitorCount > 5) {
            $competitiveness = 'Very High';
        } elseif ($competitorCount > 3) {
            $competitiveness = 'High';
        } elseif ($competitorCount > 1) {
            $competitiveness = 'Medium';
        }
        
        // Calculate market saturation
        $saturation = 'Low';
        $totalWeeklyFlights = collect($competitors)->sum('average_frequency_per_week');
        if ($totalWeeklyFlights > 50) {
            $saturation = 'Very High';
        } elseif ($totalWeeklyFlights > 30) {
            $saturation = 'High';
        } elseif ($totalWeeklyFlights > 15) {
            $saturation = 'Medium';
        }
        
        return [
            'competitor_count' => $competitorCount,
            'total_routes' => $routeCount,
            'total_weekly_flights' => round($totalWeeklyFlights, 1),
            'competitiveness' => $competitiveness,
            'market_saturation' => $saturation,
            'market_opportunity' => $this->assessMarketOpportunity($competitorCount, $totalWeeklyFlights),
        ];
    }

    /**
     * Assess market opportunity
     */
    private function assessMarketOpportunity(int $competitorCount, float $weeklyFlights): string
    {
        if ($competitorCount === 0) {
            return 'Excellent - No competitors';
        } elseif ($competitorCount <= 2 && $weeklyFlights < 20) {
            return 'Good - Low competition, room for growth';
        } elseif ($competitorCount <= 3 && $weeklyFlights < 30) {
            return 'Fair - Moderate competition';
        } elseif ($weeklyFlights > 50) {
            return 'Poor - Highly saturated market';
        } else {
            return 'Moderate - Competitive market';
        }
    }

    /**
     * Get airport characteristics
     */
    private function getAirportCharacteristics(Airport $origin, Airport $destination): array
    {
        return [
            'origin' => [
                'traffic_level' => $origin->traffic_level,
                'traffic_level_label' => $this->getTrafficLevelLabel($origin->traffic_level),
                'timezone' => $origin->timezone,
            ],
            'destination' => [
                'traffic_level' => $destination->traffic_level,
                'traffic_level_label' => $this->getTrafficLevelLabel($destination->traffic_level),
                'timezone' => $destination->timezone,
            ],
        ];
    }

    /**
     * Get traffic level label
     */
    private function getTrafficLevelLabel(int $level): string
    {
        return match($level) {
            1 => 'Very Low',
            2 => 'Low',
            3 => 'Moderate',
            4 => 'High',
            5 => 'Very High',
            6 => 'Major Hub',
            7 => 'International Hub',
            8 => 'Super Hub',
            9 => 'Mega Hub',
            10 => 'World Hub',
            default => 'Unknown',
        };
    }

    /**
     * Estimate flight time in minutes
     */
    private function estimateFlightTime(float $distance, ?AircraftBaseType $aircraftType = null): int
    {
        // Base cruise speed in knots
        $cruiseSpeedKnots = 500;
        
        if ($aircraftType) {
            $model = strtolower($aircraftType->model_name ?? '');
            if (str_contains($model, '737') || str_contains($model, 'a320')) {
                $cruiseSpeedKnots = 480;
            } elseif (str_contains($model, '777') || str_contains($model, 'a350')) {
                $cruiseSpeedKnots = 520;
            } elseif (str_contains($model, '787') || str_contains($model, 'a380')) {
                $cruiseSpeedKnots = 510;
            }
        }
        
        $cruiseTimeMinutes = (int) round(($distance / $cruiseSpeedKnots) * 60);
        $totalFlightTimeMinutes = $cruiseTimeMinutes + 40; // 20 min taxi out + 20 min taxi in
        
        return $totalFlightTimeMinutes;
    }

    /**
     * Categorize route by distance
     */
    private function categorizeRoute(float $distance): string
    {
        if ($distance < 500) {
            return 'Short-haul';
        } elseif ($distance < 2000) {
            return 'Medium-haul';
        } elseif ($distance < 4000) {
            return 'Long-haul';
        } else {
            return 'Ultra-long-haul';
        }
    }

    /**
     * Get aircraft category for parking fees
     */
    private function getAircraftCategory(int $capacity): string
    {
        if ($capacity <= 50) return 'a';
        if ($capacity <= 100) return 'b';
        if ($capacity <= 180) return 'c';
        if ($capacity <= 300) return 'd';
        if ($capacity <= 500) return 'e';
        return 'f';
    }
}

