<?php

namespace App\Services;

use App\Models\Airport;
use App\Models\FareStructure;
use App\Models\ScheduledFlight;
use Carbon\Carbon;

class FlightSearchService
{
    /**
     * Search for flights between two airports, including direct and connecting flights
     */
    public function searchFlights(
        Airport $originAirport, 
        Airport $destinationAirport, 
        Carbon $departureDate, 
        int $passengers,
        ?string $seatClass = null
    ): array {
        $originAirportId = $originAirport->id;
        $destinationAirportId = $destinationAirport->id;
        
        // Find direct flights first
        $directFlights = $this->findDirectFlights($originAirportId, $destinationAirportId, $departureDate);
        
        // Find connecting flights (1-stop connections)
        $connectingFlights = $this->findConnectingFlights($originAirportId, $destinationAirportId, $departureDate);
        
        // Combine all flights
        $allFlights = array_merge($directFlights, $connectingFlights);

        // If seat class is provided, process flights with fare information
        if ($seatClass !== null) {
            $searchResults = [];
            foreach ($allFlights as $flightData) {
                $result = $this->processFlight($flightData, $seatClass, $passengers, $originAirportId, $destinationAirportId);
                if ($result) {
                    $searchResults[] = $result;
                }
            }
            
            // Sort by total price (cheapest first)
            usort($searchResults, function($a, $b) {
                return $a['total_price'] <=> $b['total_price'];
            });
            
            return $searchResults;
        }

        // For TravelDemandSimulator, return flights with availability information
        $availableFlights = [];
        foreach ($allFlights as $flightData) {
            $flights = $flightData['flights'];
            $hasAvailableSeats = true;
            $totalAvailable = 0;
            $availableSeats = [];

            foreach ($flights as $flight) {
                $flightSeats = $flight->seats_available;
                if (empty($flightSeats) || array_sum($flightSeats) < $passengers) {
                    $hasAvailableSeats = false;
                    break;
                }
                
                // For connecting flights, use minimum available seats across all segments
                if (empty($availableSeats)) {
                    $availableSeats = $flightSeats;
                } else {
                    foreach ($availableSeats as $class => $count) {
                        $availableSeats[$class] = min($count, $flightSeats[$class] ?? 0);
                    }
                }
            }

            if ($hasAvailableSeats && !empty($availableSeats)) {
                $totalAvailable = array_sum($availableSeats);
                $availableFlights[] = [
                    'flight_data' => $flightData,
                    'flights' => $flights,
                    'available_seats' => $availableSeats,
                    'total_available' => $totalAvailable,
                    'type' => $flightData['type'],
                    'total_duration' => $flightData['total_duration'],
                    'layover_duration' => $flightData['layover_duration'],
                    'via_airports' => $flightData['via_airports']
                ];
            }
        }

        // Sort by total available seats (most available first)
        usort($availableFlights, function($a, $b) {
            return $b['total_available'] <=> $a['total_available'];
        });

        return $availableFlights;
    }

    /**
     * Find direct flights between two airports
     */
    public function findDirectFlights(int $originAirportId, int $destinationAirportId, Carbon $flightDate): array
    {
        $directFlights = ScheduledFlight::with([
            'route.originAirport',
            'route.destinationAirport', 
            'route.company',
            'aircraft.baseType'
        ])
        ->whereHas('route', function($query) use ($originAirportId, $destinationAirportId) {
            $query->where('origin_airport_id', $originAirportId)
                  ->where('destination_airport_id', $destinationAirportId);
        })
        ->whereDate('flight_date', $flightDate->toDateString())
        ->where('status', 'scheduled')
        ->get();

        return $directFlights->map(function($flight) {
            return [
                'type' => 'direct',
                'flights' => [$flight],
                'total_duration' => $flight->scheduled_departure->diffInMinutes($flight->scheduled_arrival),
                'layover_duration' => 0,
                'via_airports' => []
            ];
        })->toArray();
    }

    /**
     * Find connecting flights with one stop
     */
    public function findConnectingFlights(int $originAirportId, int $destinationAirportId, Carbon $flightDate): array
    {
        $connections = [];
        $minLayover = 60; // 1 hour minimum
        $maxLayover = 12 * 60; // 12 hours maximum

        // Find all flights from origin on the requested date
        $firstLegFlights = ScheduledFlight::with([
            'route.originAirport',
            'route.destinationAirport',
            'route.company.alliances',
            'aircraft.baseType'
        ])
        ->whereHas('route', function($query) use ($originAirportId, $destinationAirportId) {
            $query->where('origin_airport_id', $originAirportId)
                  ->where('destination_airport_id', '!=', $destinationAirportId); // Exclude direct flights
        })
        ->whereDate('flight_date', $flightDate->toDateString())
        ->where('status', 'scheduled')
        ->get();

        foreach ($firstLegFlights as $firstFlight) {
            $viaAirportId = $firstFlight->route->destination_airport_id;
            $firstArrival = $firstFlight->scheduled_arrival;
            $firstCompanyId = $firstFlight->route->company_id;

            // Get alliance partner IDs for the first flight's company
            $firstCompany = $firstFlight->route->company;
            $allowedCompanyIds = [$firstCompanyId]; // Always allow same airline connections

            if ($firstCompany) {
                $alliancePartnerIds = $firstCompany->getAlliancePartnerIds();
                $allowedCompanyIds = array_merge($allowedCompanyIds, $alliancePartnerIds);
            }

            // Find connecting flights from via airport to destination
            // Check same day and next day
            $searchDates = [$flightDate, $flightDate->copy()->addDay()];

            foreach ($searchDates as $searchDate) {
                $secondLegFlights = ScheduledFlight::with([
                    'route.originAirport',
                    'route.destinationAirport',
                    'route.company',
                    'aircraft.baseType'
                ])
                ->whereHas('route', function($query) use ($viaAirportId, $destinationAirportId, $allowedCompanyIds) {
                    $query->where('origin_airport_id', $viaAirportId)
                          ->where('destination_airport_id', $destinationAirportId)
                          ->whereIn('company_id', $allowedCompanyIds); // Only allow same airline or alliance partners
                })
                ->whereDate('flight_date', $searchDate->toDateString())
                ->where('status', 'scheduled')
                ->get();

                foreach ($secondLegFlights as $secondFlight) {
                    $secondDeparture = $secondFlight->scheduled_departure;
                    $layoverMinutes = $firstArrival->diffInMinutes($secondDeparture);

                    // Check layover constraints
                    if ($layoverMinutes >= $minLayover && $layoverMinutes <= $maxLayover) {
                        $totalDuration = $firstFlight->scheduled_departure->diffInMinutes($secondFlight->scheduled_arrival);

                        $connections[] = [
                            'type' => 'connecting',
                            'flights' => [$firstFlight, $secondFlight],
                            'total_duration' => $totalDuration,
                            'layover_duration' => $layoverMinutes,
                            'via_airports' => [$viaAirportId]
                        ];
                    }
                }
            }
        }

        return $connections;
    }

    /**
     * Process flight data and find applicable fare structures
     */
    public function processFlight(array $flightData, string $seatClass, int $passengers, int $originAirportId, int $destinationAirportId): ?array
    {
        $flights = $flightData['flights'];
        $viaAirports = $flightData['via_airports'];
        
        // Check seat availability on all flights
        foreach ($flights as $flight) {
            $seatCapacityKey = $seatClass . '_capacity';
            $seatBookedKey = $seatClass . '_booked';
            $availableSeats = $flight->{$seatCapacityKey} - $flight->{$seatBookedKey};
            
            if ($availableSeats < $passengers) {
                return null; // Not enough seats on one of the flights
            }
        }

        // For direct flights, use existing logic
        if ($flightData['type'] === 'direct') {
            return $this->processDirectFlight($flights[0], $seatClass, $passengers);
        }

        // For connecting flights, find fare structures that support via airports
        return $this->processConnectingFlight($flightData, $seatClass, $passengers, $originAirportId, $destinationAirportId, $viaAirports);
    }

    /**
     * Process direct flight
     */
    public function processDirectFlight(ScheduledFlight $flight, string $seatClass, int $passengers): ?array
    {
        // Get fare structure for this company
        $fareStructure = FareStructure::with(['fareBuckets', 'company', 'originAirports', 'destinationAirports', 'viaAirports'])
            ->where('company_id', $flight->route->company_id)
            ->where('is_active', true)
            ->where('is_template', false)
            ->where(function($query) use ($flight) {
                // Legacy format support
                $query->where(function($legacyQuery) use ($flight) {
                    $legacyQuery->where('origin_airport_id', $flight->route->origin_airport_id)
                               ->where('destination_airport_id', $flight->route->destination_airport_id);
                })
                // New multi-airport format support
                ->orWhere(function($multiQuery) use ($flight) {
                    $multiQuery->whereHas('originAirports', function($originQuery) use ($flight) {
                        $originQuery->where('airport_id', $flight->route->origin_airport_id);
                    })->whereHas('destinationAirports', function($destinationQuery) use ($flight) {
                        $destinationQuery->where('airport_id', $flight->route->destination_airport_id);
                    });
                });
            })
            ->first();
        
        if (!$fareStructure) {
            return null;
        }

        // Get available fare buckets
        $availableBuckets = $fareStructure->fareBuckets()
            ->where('seat_class', $seatClass)
            ->where('is_active', true)
            ->where('availability', '>=', $passengers)
            ->orderBy('priority')
            ->orderBy('price_usd')
            ->get();

        if ($availableBuckets->isEmpty()) {
            return null;
        }

        $cheapestBucket = $availableBuckets->first();
        $seatCapacityKey = $seatClass . '_capacity';
        $seatBookedKey = $seatClass . '_booked';
        $availableSeats = $flight->{$seatCapacityKey} - $flight->{$seatBookedKey};

        return [
            'type' => 'direct',
            'flights' => [$flight],
            'fare_bucket' => $cheapestBucket,
            'fare_structure' => $fareStructure,
            'available_seats' => $availableSeats,
            'total_price' => $cheapestBucket->price_usd * $passengers,
            'price_per_person' => $cheapestBucket->price_usd,
            'all_buckets' => $availableBuckets,
            'total_duration' => $flight->scheduled_departure->diffInMinutes($flight->scheduled_arrival),
            'layover_duration' => 0,
            'via_airports' => []
        ];
    }

    /**
     * Process connecting flight
     */
    public function processConnectingFlight(array $flightData, string $seatClass, int $passengers, int $originAirportId, int $destinationAirportId, array $viaAirports): ?array
    {
        $flights = $flightData['flights'];
        
        // Determine if both legs are operated by the same company
        $operatingCompanyId = null;
        if (count($flights) >= 2 && $flights[0]->route->company_id === $flights[1]->route->company_id) {
            $operatingCompanyId = $flights[0]->route->company_id;
        }

        // Look for candidate fare structures for the route (do not force via matching at DB level)
        $fareStructures = FareStructure::with(['fareBuckets', 'company', 'originAirports', 'destinationAirports', 'viaAirports'])
            ->where('is_active', true)
            ->where('is_template', false)
            ->when($operatingCompanyId !== null, function ($q) use ($operatingCompanyId) {
                $q->where('company_id', $operatingCompanyId);
            })
            ->where(function($query) use ($originAirportId, $destinationAirportId) {
                // Legacy direct format
                $query->where(function($legacyQuery) use ($originAirportId, $destinationAirportId) {
                    $legacyQuery->where('origin_airport_id', $originAirportId)
                               ->where('destination_airport_id', $destinationAirportId);
                })
                // Multi-airport format (origin/destination sets)
                ->orWhere(function($multiQuery) use ($originAirportId, $destinationAirportId) {
                    $multiQuery->whereHas('originAirports', function($originQuery) use ($originAirportId) {
                        $originQuery->where('airport_id', $originAirportId);
                    })->whereHas('destinationAirports', function($destinationQuery) use ($destinationAirportId) {
                        $destinationQuery->where('airport_id', $destinationAirportId);
                    });
                });
            })
            ->get();

        // If no direct fare structure found, try to price each segment separately
        if ($fareStructures->isEmpty()) {
            return $this->priceConnectingFlightBySegments($flightData, $seatClass, $passengers);
        }

        // Use the fare structure that matches the full route (including via)
        foreach ($fareStructures as $fareStructure) {
            if ($fareStructure->appliesTo($originAirportId, $destinationAirportId, $viaAirports)) {
                $availableBuckets = $fareStructure->fareBuckets()
                    ->where('seat_class', $seatClass)
                    ->where('is_active', true)
                    ->where('availability', '>=', $passengers)
                    ->orderBy('priority')
                    ->orderBy('price_usd')
                    ->get();

                if (!$availableBuckets->isEmpty()) {
                    $cheapestBucket = $availableBuckets->first();
                    
                    // Calculate minimum available seats across all flights
                    $minAvailableSeats = min(array_map(function($flight) use ($seatClass, $passengers) {
                        $seatCapacityKey = $seatClass . '_capacity';
                        $seatBookedKey = $seatClass . '_booked';
                        return $flight->{$seatCapacityKey} - $flight->{$seatBookedKey};
                    }, $flights));

                    return [
                        'type' => 'connecting',
                        'flights' => $flights,
                        'fare_bucket' => $cheapestBucket,
                        'fare_structure' => $fareStructure,
                        'available_seats' => $minAvailableSeats,
                        'total_price' => $cheapestBucket->price_usd * $passengers,
                        'price_per_person' => $cheapestBucket->price_usd,
                        'all_buckets' => $availableBuckets,
                        'total_duration' => $flightData['total_duration'],
                        'layover_duration' => $flightData['layover_duration'],
                        'via_airports' => $viaAirports
                    ];
                }
            }
        }

        return null;
    }

    /**
     * Price connecting flight by individual segments when no through fare exists
     */
    public function priceConnectingFlightBySegments(array $flightData, string $seatClass, int $passengers): ?array
    {
        $flights = $flightData['flights'];
        $totalPrice = 0;
        $allBuckets = [];
        $fareStructures = [];

        foreach ($flights as $flight) {
            $segmentResult = $this->processDirectFlight($flight, $seatClass, $passengers);
            if (!$segmentResult) {
                return null; // Can't price one of the segments
            }
            
            $totalPrice += $segmentResult['total_price'];
            $allBuckets[] = $segmentResult['fare_bucket'];
            $fareStructures[] = $segmentResult['fare_structure'];
        }

        // Calculate minimum available seats across all flights
        $minAvailableSeats = min(array_map(function($flight) use ($seatClass, $passengers) {
            $seatCapacityKey = $seatClass . '_capacity';
            $seatBookedKey = $seatClass . '_booked';
            return $flight->{$seatCapacityKey} - $flight->{$seatBookedKey};
        }, $flights));

        return [
            'type' => 'connecting',
            'flights' => $flights,
            'fare_bucket' => $allBuckets, // Array of buckets for each segment
            'fare_structure' => $fareStructures, // Array of fare structures for each segment
            'available_seats' => $minAvailableSeats,
            'total_price' => $totalPrice,
            'price_per_person' => $totalPrice / $passengers,
            'all_buckets' => $allBuckets,
            'total_duration' => $flightData['total_duration'],
            'layover_duration' => $flightData['layover_duration'],
            'via_airports' => $flightData['via_airports'],
            'pricing_method' => 'by_segments' // Flag to indicate segment-based pricing
        ];
    }
}