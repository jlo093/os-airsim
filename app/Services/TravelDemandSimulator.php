<?php

namespace App\Services;

use App\Models\ScheduledFlight;
use App\Models\Route;
use App\Models\Airport;
use App\Services\FlightSearchService;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class TravelDemandSimulator
{
    public const AIRPORT_TRAFFIC_LEVELS = [
        1 => [
            'min_passengers' => 1,
            'max_passengers' => 50000,
            'domestic_share' => 0.75,
            'traffic_multiplier' => 0.1,
        ],
        2 => [
            'min_passengers' => 50001,
            'max_passengers' => 100000,
            'domestic_share' => 0.68,
            'traffic_multiplier' => 0.2,
        ],
        3 => [
            'min_passengers' => 100001,
            'max_passengers' => 1000000,
            'domestic_share' => 0.60,
            'traffic_multiplier' => 0.3,
        ],
        4 => [
            'min_passengers' => 1000001,
            'max_passengers' => 2500000,
            'domestic_share' => 0.50,
            'traffic_multiplier' => 0.4,
        ],
        5 => [
            'min_passengers' => 2500001,
            'max_passengers' => 5000000,
            'domestic_share' => 0.30,
            'traffic_multiplier' => 0.5,
        ],
        6 => [
            'min_passengers' => 5000001,
            'max_passengers' => 10000000,
            'domestic_share' => 0.20,
            'traffic_multiplier' => 0.75,
        ],
        7 => [
            'min_passengers' => 10000001,
            'max_passengers' => 25000000,
            'domestic_share' => 0.14,
            'traffic_multiplier' => 1,
        ],
        8 => [
            'min_passengers' => 25000001,
            'max_passengers' => 50000000,
            'domestic_share' => 0.08,
            'traffic_multiplier' => 1.25,
        ],
        9 => [
            'min_passengers' => 50000001,
            'max_passengers' => 100000000,
            'domestic_share' => 0.06,
            'traffic_multiplier' => 1.5,
        ],
        10 => [
            'min_passengers' => 100000001,
            'max_passengers' => 200000000,
            'domestic_share' => 0.05,
            'traffic_multiplier' => 2,
        ],
    ];

    // Passenger segment characteristics
    public const PASSENGER_SEGMENTS = [
        'business' => [
            'proportion' => 0.3,
            'price_sensitivity' => 0.2, // Low sensitivity
            'advance_booking_days' => [0, 14], // Last minute to 2 weeks
            'class_preference' => [
                'economy' => 0.4,
                'premium_economy' => 0.3,
                'business' => 0.25,
                'first' => 0.05
            ],
            'peak_hours' => [7, 9, 17, 19], // Morning and evening peaks
            'weekday_preference' => 1.8, // Strong weekday preference
        ],
        'leisure' => [
            'proportion' => 0.5,
            'price_sensitivity' => 0.8, // High sensitivity
            'advance_booking_days' => [21, 120], // 3 weeks to 4 months
            'class_preference' => [
                'economy' => 0.85,
                'premium_economy' => 0.12,
                'business' => 0.03,
                'first' => 0.00
            ],
            'peak_hours' => [6, 8, 14, 16], // Avoid prime business hours
            'weekday_preference' => 0.7, // Prefer weekends
        ],
        'vfr' => [
            'proportion' => 0.2,
            'price_sensitivity' => 0.6, // Medium sensitivity
            'advance_booking_days' => [7, 60], // 1 week to 2 months
            'class_preference' => [
                'economy' => 0.75,
                'premium_economy' => 0.20,
                'business' => 0.05,
                'first' => 0.00
            ],
            'peak_hours' => [10, 12, 15, 17],
            'weekday_preference' => 1.0, // No strong preference
        ]
    ];

    protected FlightSearchService $flightSearchService;

    public function __construct(FlightSearchService $flightSearchService)
    {
        $this->flightSearchService = $flightSearchService;
    }

    public function generateFlightDemand(Airport $airport): array
    {
        $destinations = $this->calculateDestinations($airport);
        $totalBookings = [];

        $this->output("--- Demand Generation: {$airport->name} ---");

        foreach ($destinations as $destinationAirportId => $totalPassengers) {
            $destinationAirport = Airport::find($destinationAirportId);

            $this->output("{$destinationAirport->iata_code} ({$destinationAirport->name}) has {$totalPassengers} passenger demand.");

            $dailyDemand = $this->splitDemandByDays($totalPassengers);
            foreach ($dailyDemand as $date => $dailyPassengers) {
                $this->output("         {$date}: {$dailyPassengers} passengers");
                $fareClassDemand = $this->splitDemandByFareClass($dailyPassengers, Carbon::parse($date));

                foreach ($fareClassDemand as $fareClass => $classPassengers) {
                    $this->output("             {$fareClass}: {$classPassengers} passengers");

                    $availableFlights = $this->searchFlights(
                        $airport,
                        $destinationAirport,
                        Carbon::parse($date),
                        $classPassengers
                    );

                    if (!empty($availableFlights)) {
                        $this->output("                 !!! Flights available !!!");
                    }

                    $this->processBookings($availableFlights, $fareClass, $classPassengers);
                }
            }
        }

        return $totalBookings;
    }

    private function splitDemandByDays(int $totalPassengers): array
    {
        $dailyDemand = [];

        $totalDays = 7;

        $weekdayRatio = 0.7;
        $weekendRatio = 0.3;

        $startDate = Carbon::today();

        $weekdayCount = 0;
        $weekendCount = 0;

        for ($i = 0; $i < $totalDays; $i++) {
            $date = $startDate->copy()->addDays($i);
            if ($date->isWeekend()) {
                $weekendCount++;
            } else {
                $weekdayCount++;
            }
        }

        $weekdayPassengersPerDay = $weekdayCount > 0 ? ($totalPassengers * $weekdayRatio) / $weekdayCount : 0;
        $weekendPassengersPerDay = $weekendCount > 0 ? ($totalPassengers * $weekendRatio) / $weekendCount : 0;

        for ($i = 0; $i < $totalDays; $i++) {
            $date = $startDate->copy()->addDays($i);
            $dateString = $date->format('Y-m-d');

            if ($date->isWeekend()) {
                $dailyDemand[$dateString] = round($weekendPassengersPerDay);
            } else {
                $dailyDemand[$dateString] = round($weekdayPassengersPerDay);
            }
        }

        return $dailyDemand;
    }

    /**
     * Split daily demand by fare classes based on passenger segments
     */
    private function splitDemandByFareClass(int $dailyPassengers, Carbon $date): array
    {
        $fareClassDemand = [
            'economy' => 0,
            'premium_economy' => 0,
            'business' => 0,
            'first' => 0,
        ];

        // Determine if it's a weekend (affects business travel patterns)
        $isWeekend = $date->isWeekend();

        // Calculate segment distribution based on day of week
        foreach (self::PASSENGER_SEGMENTS as $segment => $characteristics) {
            $segmentProportion = $characteristics['proportion'];
            $weekdayPreference = $characteristics['weekday_preference'];

            // Adjust business travel for weekends (business travelers prefer weekdays)
            if ($segment === 'business' && $isWeekend) {
                $segmentProportion *= 0.3; // Reduce business travel on weekends
            }

            $segmentPassengers = round($dailyPassengers * $segmentProportion);

            // Distribute segment passengers across fare classes
            foreach ($characteristics['class_preference'] as $fareClass => $classPreference) {
                $classPassengers = round($segmentPassengers * $classPreference);
                $fareClassDemand[$fareClass] += $classPassengers;
            }
        }

        return $fareClassDemand;
    }

    public function searchFlights(Airport $originAirport, Airport $destinationAirport, Carbon $departureDate, int $passengers): array
    {
        // Use the FlightSearchService to find both direct and connecting flights
        return $this->flightSearchService->searchFlights(
            $originAirport,
            $destinationAirport,
            $departureDate,
            $passengers
        );
    }

    /**
     * Process bookings for available flights according to demand and availability
     */
    private function processBookings(array $availableFlights, string $fareClass, int $requiredPassengers): array
    {
        $bookings = [];
        $remainingPassengers = $requiredPassengers;

        foreach ($availableFlights as $flightData) {
            if ($remainingPassengers <= 0) {
                break; // All passengers have been booked
            }

            // Handle both old and new flight data structures
            if (isset($flightData['flight'])) {
                // Old structure (direct flights only)
                $flight = $flightData['flight'];
                $flights = [$flight];
            } else {
                // New structure (supports both direct and connecting flights)
                $flights = $flightData['flights'];
                $flight = $flights[0]; // Use first flight for primary booking logic
            }

            $availableSeats = $flightData['available_seats'];

            // Check if this fare class is available on this flight
            if (!isset($availableSeats[$fareClass]) || $availableSeats[$fareClass] <= 0) {
                continue; // This flight doesn't have seats in the requested class
            }

            // Determine how many passengers to book on this flight
            $passengersToBook = min($remainingPassengers, $availableSeats[$fareClass]);

            // For connecting flights, we need to book on all segments
            $bookingSuccessful = true;
            $flightBookings = [];

            foreach ($flights as $segmentFlight) {
                $segmentBooking = $segmentFlight->bookSeats($fareClass, $passengersToBook);
                if (!$segmentBooking) {
                    $bookingSuccessful = false;
                    break;
                }
                $flightBookings[] = [
                    'flight_id' => $segmentFlight->id,
                    'fare_class' => $fareClass,
                    'passengers_booked' => $passengersToBook,
                    'flight_number' => $segmentFlight->flight_number,
                    'departure_date' => $segmentFlight->flight_date->format('Y-m-d'),
                    'origin' => $segmentFlight->originAirport->iata_code ?? 'N/A',
                    'destination' => $segmentFlight->destinationAirport->iata_code ?? 'N/A',
                    'is_connection' => count($flights) > 1,
                    'segment_number' => array_search($segmentFlight, $flights) + 1,
                    'total_segments' => count($flights),
                ];
            }

            if ($bookingSuccessful) {
                // Add all segment bookings
                $bookings = array_merge($bookings, $flightBookings);
                $remainingPassengers -= $passengersToBook;
            }
        }

        // If we couldn't book all passengers, record the unfilled demand
        if ($remainingPassengers > 0) {
            $bookings[] = [
                'unfilled_demand' => true,
                'fare_class' => $fareClass,
                'unfilled_passengers' => $remainingPassengers,
                'total_requested' => $requiredPassengers,
            ];
        }

        return $bookings;
    }

    public function calculateDestinations(Airport $airport): array
    {
        $totalPassengers = $this->calculateDailyBaseDemand($airport);

        $domesticDestinations = $this->getDomesticDestinationSplit($airport, $totalPassengers);
        $internationalDestinations = [];

        return $domesticDestinations;
    }

    public function getDomesticDestinationSplit(Airport $airport, int $totalPassengers): array
    {
        $domesticAirports = Airport::where(
            ['country_id' => $airport->country->id]
        )->get();

        $useDomesticSplit = count($domesticAirports) >= 2;
        if (!$useDomesticSplit) {
            return [];
        }

        $totalTrafficLevels = 0;
        foreach ($domesticAirports as $domesticAirport) {
            $totalTrafficLevels += $domesticAirport->traffic_level;
        }

        $domesticSplitPercentage = $this->getDomesticSplitPercentage($airport);

        // For example, 2000 total PAX * 0.4 (800) / 40 = 20 per level
        if ($totalTrafficLevels <= 0) {
            // If no traffic levels, distribute evenly among domestic airports (excluding current)
            $domesticCount = count($domesticAirports) - 1; // Exclude current airport
            $passengersPerTrafficLevel = $domesticCount > 0
                ? ($totalPassengers * $domesticSplitPercentage) / $domesticCount
                : 0;
        } else {
            $passengersPerTrafficLevel = ($totalPassengers * $domesticSplitPercentage) / $totalTrafficLevels;
        }

        $domesticDestinations = [];
        /** @var Airport $domesticAirport */
        foreach ($domesticAirports as $domesticAirport) {
            if ($domesticAirport->id === $airport->id) {
                continue;
            }

            $routeTraffic = ceil($domesticAirport->getTrafficLevel() * $passengersPerTrafficLevel);
            $routeTraffic = $routeTraffic * self::AIRPORT_TRAFFIC_LEVELS[$domesticAirport->traffic_level ?? 5]['traffic_multiplier'];

            $domesticDestinations[$domesticAirport->id] = ceil($routeTraffic);
        }

        return $domesticDestinations;
    }

    public function getDomesticSplitPercentage(Airport $airport): float
    {
        return self::AIRPORT_TRAFFIC_LEVELS[$airport->getTrafficLevel()]['domestic_share'];
    }

    public function calculateDailyBaseDemand(Airport $airport): int
    {
        return round(mt_rand(
            self::AIRPORT_TRAFFIC_LEVELS[$airport->getTrafficLevel()]['min_passengers'],
            self::AIRPORT_TRAFFIC_LEVELS[$airport->getTrafficLevel()]['max_passengers']
        ) / 365);
    }

    private function output(string $message): void
    {
        echo $message . PHP_EOL;
    }
}
