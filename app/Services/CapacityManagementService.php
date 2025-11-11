<?php

namespace App\Services;

use App\Models\ScheduledFlight;
use App\Models\FareBucket;
use App\Models\FlightFareBucketBooking;
use App\Models\Company;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class CapacityManagementService
{
    private TravelDemandSimulator $demandSimulator;

    public function __construct(TravelDemandSimulator $demandSimulator)
    {
        $this->demandSimulator = $demandSimulator;
    }

    /**
     * Simulate passenger bookings for a flight based on demand patterns
     */
    public function simulatePassengerBookings(ScheduledFlight $flight, int $daysToSimulate = 120, bool $persistBookings = false): array
    {
        // Generate realistic demand
        $demandData = $this->demandSimulator->generateFlightDemand($flight);
        $bookingCurve = $demandData['booking_curve'];
        
        $results = [
            'total_bookings' => 0,
            'bookings_by_class' => [],
            'bookings_by_day' => [],
            'revenue_generated' => 0,
            'final_load_factor' => 0,
            'demand_data' => $demandData
        ];

        // Simulate day by day bookings
        for ($day = $daysToSimulate; $day >= 0; $day--) {
            $dayDemand = $bookingCurve[$day] ?? 0;
            
            if ($dayDemand > 0) {
                $dayResults = $this->processBookingsForDay($flight, $dayDemand, $day, $persistBookings);
                
                $results['bookings_by_day'][$day] = $dayResults;
                $results['total_bookings'] += $dayResults['passengers_booked'];
                $results['revenue_generated'] += $dayResults['revenue_generated'];
                
                // Update running totals by class
                foreach ($dayResults['bookings_by_class'] as $class => $count) {
                    $results['bookings_by_class'][$class] = 
                        ($results['bookings_by_class'][$class] ?? 0) + $count;
                }
            }
        }

        $results['final_load_factor'] = $flight->total_capacity > 0 ? 
            ($results['total_bookings'] / $flight->total_capacity) * 100 : 0;

        return $results;
    }

    /**
     * Process bookings for a specific day
     */
    private function processBookingsForDay(ScheduledFlight $flight, float $demand, int $daysBeforeDeparture, bool $persist): array
    {
        $results = [
            'passengers_booked' => 0,
            'revenue_generated' => 0,
            'bookings_by_class' => [],
            'bookings_attempted' => round($demand),
            'bookings_rejected' => 0
        ];

        // Get available fare buckets for this flight
        $fareStructure = $flight->getFareStructure();
        if (!$fareStructure) {
            Log::warning("No fare structure found for flight {$flight->id}");
            return $results;
        }

        // Distribute demand by passenger segment and class preference
        $classDemand = $this->distributeClassDemand($demand, $daysBeforeDeparture);

        foreach ($classDemand as $class => $classDemandAmount) {
            if ($classDemandAmount <= 0) continue;

            $passengersToBook = round($classDemandAmount);
            
            // Check available capacity
            $available = $flight->seats_available[$class] ?? 0;
            if ($available <= 0) {
                $results['bookings_rejected'] += $passengersToBook;
                continue;
            }

            // Book as many as possible up to available seats
            $actualBookings = min($passengersToBook, $available);
            
            if ($actualBookings > 0) {
                // Select bucket dynamically based on current load/time
                $fareBucket = $fareStructure->selectBucketForFlight($flight, $class, $actualBookings, $daysBeforeDeparture);

                if ($fareBucket) {
                    if ($persist) {
                        // Persist actual booking using the flight model
                        if ($flight->bookSeats($class, $actualBookings)) {
                            $results['passengers_booked'] += $actualBookings;
                            $results['revenue_generated'] += ($actualBookings * (float) $fareBucket->price_usd);
                            $results['bookings_by_class'][$class] =
                                ($results['bookings_by_class'][$class] ?? 0) + $actualBookings;
                        } else {
                            $results['bookings_rejected'] += $actualBookings;
                        }
                    } else {
                        // Simulation only: do not persist, but count bookings and revenue
                        $revenue = $this->simulateBooking($flight, $fareBucket, $actualBookings);
                        $results['passengers_booked'] += $actualBookings;
                        $results['revenue_generated'] += $revenue;
                        $results['bookings_by_class'][$class] =
                            ($results['bookings_by_class'][$class] ?? 0) + $actualBookings;
                    }
                } else {
                    $results['bookings_rejected'] += $actualBookings;
                }
            }

            $remainingDemand = $passengersToBook - ($actualBookings ?? 0);
            if ($remainingDemand > 0) {
                $results['bookings_rejected'] += $remainingDemand;
            }
        }

        return $results;
    }

    /**
     * Distribute demand across seat classes based on booking patterns
     */
    private function distributeClassDemand(float $totalDemand, int $daysBeforeDeparture): array
    {
        // Business travelers tend to book closer to departure, leisure further out
        $businessRatio = max(0.1, min(0.6, 1 - ($daysBeforeDeparture / 60))); // Higher closer to departure
        $leisureRatio = 1 - $businessRatio;

        // Class preferences by segment
        $businessClassPrefs = [
            'economy' => 0.4,
            'premium_economy' => 0.3,
            'business' => 0.25,
            'first' => 0.05
        ];

        $leisureClassPrefs = [
            'economy' => 0.85,
            'premium_economy' => 0.12,
            'business' => 0.03,
            'first' => 0.0
        ];

        $classDemand = [];
        
        foreach (['economy', 'premium_economy', 'business', 'first'] as $class) {
            $businessDemand = $totalDemand * $businessRatio * $businessClassPrefs[$class];
            $leisureDemand = $totalDemand * $leisureRatio * $leisureClassPrefs[$class];
            
            $classDemand[$class] = $businessDemand + $leisureDemand;
        }

        return $classDemand;
    }

    /**
     * Get the best available fare bucket for a class
     */
    // Legacy helper removed: dynamic selection is now used via FareStructure::selectBucketForFlight

    /**
     * Check per-flight inventory for a bucket.
     */
    // Per-flight inventory checks removed; availability derives from class-level capacity vs bookings

    /**
     * Simulate a booking without actually creating records
     */
    private function simulateBooking(ScheduledFlight $flight, FareBucket $fareBucket, int $passengers): float
    {
        $revenue = $passengers * $fareBucket->price_usd;
        
        // In simulation mode, we don't actually create booking records; emulate class bookings only
        $booked = $flight->seats_booked;
        $class = $fareBucket->seat_class;
        $booked[$class] = ($booked[$class] ?? 0) + $passengers;
        // Attach back onto the model for this simulation cycle (non-persistent)
        $flight->setAttribute('seats_booked', $booked);

        return $revenue;
    }

    /**
     * Run automated booking simulation for multiple flights
     */
    public function runAutomatedBookings(Collection $flights, array $options = []): Collection
    {
        $results = collect();
        $defaultOptions = [
            'days_to_simulate' => 120,
            'simulate_only' => true, // Don't create actual bookings
            'min_load_factor' => 0.3, // Minimum viable load factor
            'max_load_factor' => 0.95, // Realistic maximum
        ];
        
        $options = array_merge($defaultOptions, $options);

        foreach ($flights as $flight) {
            $flightResults = $this->simulatePassengerBookings($flight, $options['days_to_simulate'], !$options['simulate_only']);
            
            // Add flight context
            $flightResults['flight_id'] = $flight->id;
            $flightResults['flight_number'] = $flight->flight_number;
            $flightResults['route'] = $flight->route->routeCode;
            $flightResults['departure_date'] = $flight->flight_date;
            $flightResults['aircraft_capacity'] = $flight->total_capacity;
            
            // Performance metrics
            $flightResults['load_factor_category'] = $this->categorizeLoadFactor($flightResults['final_load_factor']);
            $flightResults['revenue_per_seat'] = $flight->total_capacity > 0 ? 
                $flightResults['revenue_generated'] / $flight->total_capacity : 0;
            
            $results->push($flightResults);
            
            Log::info("Simulated bookings for flight {$flight->flight_number}: " . 
                     "{$flightResults['total_bookings']} passengers, " . 
                     "{$flightResults['final_load_factor']}% load factor, " . 
                     "\${$flightResults['revenue_generated']} revenue");
        }

        return $results;
    }

    /**
     * Categorize load factor performance
     */
    private function categorizeLoadFactor(float $loadFactor): string
    {
        if ($loadFactor >= 90) return 'excellent';
        if ($loadFactor >= 80) return 'good';
        if ($loadFactor >= 70) return 'acceptable';
        if ($loadFactor >= 50) return 'poor';
        return 'very_poor';
    }

    /**
     * Optimize fare bucket availability based on demand patterns
     */
    public function optimizeFareBuckets(ScheduledFlight $flight): array
    {
        $demandData = $this->demandSimulator->generateFlightDemand($flight);
        $classDemand = $demandData['demand_by_class'];
        
        $recommendations = [];
        
        $fareStructure = $flight->getFareStructure();
        if (!$fareStructure) {
            return ['error' => 'No fare structure found for flight'];
        }

        foreach ($classDemand as $class => $expectedDemand) {
            $classCapacity = $flight->{$class . '_capacity'} ?? 0;
            if ($classCapacity <= 0) continue;

            $fareBuckets = $fareStructure->fareBuckets()
                ->where('seat_class', $class)
                ->where('is_active', true)
                ->orderBy('priority')
                ->get();

            $totalBucketAvailability = $fareBuckets->sum('availability');
            $utilizationRate = $expectedDemand / $classCapacity;

            $recommendations[$class] = [
                'expected_demand' => round($expectedDemand),
                'class_capacity' => $classCapacity,
                'utilization_rate' => round($utilizationRate * 100, 1) . '%',
                'current_bucket_availability' => $totalBucketAvailability,
                'recommendation' => $this->getFareBucketRecommendation($expectedDemand, $classCapacity, $totalBucketAvailability),
                'buckets' => $fareBuckets->map(function ($bucket) use ($expectedDemand, $classCapacity) {
                    return [
                        'bucket_code' => $bucket->bucket_code,
                        'current_availability' => $bucket->availability,
                        'price' => $bucket->formatted_price,
                        'suggested_availability' => $this->calculateOptimalBucketSize($bucket, $expectedDemand, $classCapacity)
                    ];
                })
            ];
        }

        return $recommendations;
    }

    /**
     * Get fare bucket optimization recommendation
     */
    private function getFareBucketRecommendation(float $demand, int $capacity, int $bucketAvailability): string
    {
        $demandRatio = $demand / $capacity;
        $availabilityRatio = $bucketAvailability / $capacity;

        if ($demandRatio > 1.2) {
            return 'High demand expected - consider increasing bucket availability and prices';
        } elseif ($demandRatio > 0.9) {
            return 'Strong demand - current allocation looks good';
        } elseif ($demandRatio > 0.6) {
            return 'Moderate demand - consider adjusting lower-tier bucket availability';
        } else {
            return 'Low demand - consider promotional pricing or reducing availability';
        }
    }

    /**
     * Calculate optimal bucket size based on demand and pricing strategy
     */
    private function calculateOptimalBucketSize(FareBucket $bucket, float $classDemand, int $classCapacity): int
    {
        // Simple allocation based on bucket priority and price point
        $bucketShare = match($bucket->fare_type) {
            'discounted' => 0.4, // 40% for discount fares
            'standard' => 0.45,  // 45% for standard fares
            'flex' => 0.15,      // 15% for flexible fares
            default => 0.33
        };

        return round($classCapacity * $bucketShare);
    }

    /**
     * Generate capacity utilization report
     */
    public function generateCapacityReport(Collection $flights): array
    {
        $totalCapacity = $flights->sum('total_capacity');
        $totalBooked = $flights->sum('total_booked');
        $overallLoadFactor = $totalCapacity > 0 ? ($totalBooked / $totalCapacity) * 100 : 0;

        $byClass = [];
        foreach (['economy', 'premium_economy', 'business', 'first'] as $class) {
            $classCapacity = $flights->sum($class . '_capacity');
            $classBooked = $flights->sum(function($flight) use ($class) {
                return $flight->seats_booked[$class] ?? 0;
            });
            
            if ($classCapacity > 0) {
                $byClass[$class] = [
                    'capacity' => $classCapacity,
                    'booked' => $classBooked,
                    'load_factor' => round(($classBooked / $classCapacity) * 100, 1),
                    'available' => $classCapacity - $classBooked
                ];
            }
        }

        return [
            'summary' => [
                'total_flights' => $flights->count(),
                'total_capacity' => $totalCapacity,
                'total_booked' => $totalBooked,
                'overall_load_factor' => round($overallLoadFactor, 1),
                'seats_available' => $totalCapacity - $totalBooked
            ],
            'by_class' => $byClass,
            'performance_distribution' => $flights->groupBy(function($flight) {
                return $this->categorizeLoadFactor($flight->load_factor);
            })->map->count()->toArray()
        ];
    }
}