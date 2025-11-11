<?php

namespace App\Models;

use App\Models\FuelPrice;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

/**
 * @property int $id
 * @property Carbon $actual_arrival
 * @property Carbon $scheduled_arrival
 * @property Carbon $scheduled_departure
 * @property Carbon $actual_departure
 * @property string $status
 * @property string $flight_number
 * @property Route $route
 * @property int $origin_airport_id
 * @property int $destination_airport_id
 */
class ScheduledFlight extends Model
{
    public const SCHEDULED = 'scheduled';
    public const DELAYED = 'delayed';
    public const CANCELLED = 'cancelled';
    public const COMPLETED = 'completed';
    public const IN_FLIGHT = 'in_flight';
    public const TAXIING_DEPARTURE = 'taxiing_departure';
    public const TAXIING_ARRIVAL = 'taxiing_arrival';

    protected $fillable = [
        'route_id',
        'aircraft_id',
        'company_id',
        'origin_airport_id',
        'destination_airport_id',
        'flight_number',
        'flight_date',
        'scheduled_departure',
        'scheduled_arrival',
        'actual_departure',
        'actual_arrival',
        'status',
        'delay_minutes',
        'notes',
        'economy_capacity',
        'premium_economy_capacity',
        'business_capacity',
        'first_capacity',
        'economy_booked',
        'premium_economy_booked',
        'business_booked',
        'first_booked',
    ];

    protected $casts = [
        'flight_date' => 'date',
        'scheduled_departure' => 'datetime',
        'scheduled_arrival' => 'datetime',
        'actual_departure' => 'datetime',
        'actual_arrival' => 'datetime',
        'delay_minutes' => 'integer',
        'economy_capacity' => 'integer',
        'premium_economy_capacity' => 'integer',
        'business_capacity' => 'integer',
        'first_capacity' => 'integer',
        'economy_booked' => 'integer',
        'premium_economy_booked' => 'integer',
        'business_booked' => 'integer',
        'first_booked' => 'integer',
    ];

    public const SEAT_CLASSES = [
        'economy' => 'Economy',
        'premium_economy' => 'Premium Economy',
        'business' => 'Business',
        'first' => 'First',
    ];

    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class);
    }

    public function originAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'origin_airport_id');
    }

    public function destinationAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'destination_airport_id');
    }

    public function aircraft(): BelongsTo
    {
        return $this->belongsTo(Aircraft::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function fareBucketBookings(): HasMany
    {
        return $this->hasMany(FlightFareBucketBooking::class);
    }

    public function fareBucketInventories(): HasMany
    {
        return $this->hasMany(FlightFareBucketInventory::class);
    }

    /**
     * Get the fare structure for this flight based on route
     */
    public function getFareStructure(): ?FareStructure
    {
        $originId = $this->origin_airport_id ?? ($this->route?->origin_airport_id);
        $destinationId = $this->destination_airport_id ?? ($this->route?->destination_airport_id);

        if (!$originId || !$destinationId) {
            return null;
        }

        return FareStructure::with(['originAirports', 'destinationAirports', 'viaAirports'])
            ->where('company_id', $this->company_id)
            ->where('is_active', true)
            ->where(function($query) use ($originId, $destinationId) {
                // Legacy format support
                $query->where(function($legacyQuery) use ($originId, $destinationId) {
                    $legacyQuery->where('origin_airport_id', $originId)
                               ->where('destination_airport_id', $destinationId);
                })
                // New multi-airport format support
                ->orWhere(function($multiQuery) use ($originId, $destinationId) {
                    $multiQuery->whereHas('originAirports', function($originQuery) use ($originId) {
                        $originQuery->where('airport_id', $originId);
                    })->whereHas('destinationAirports', function($destinationQuery) use ($destinationId) {
                        $destinationQuery->where('airport_id', $destinationId);
                    });
                });
            })
            ->first();
    }

    public function getEffectiveDepartureAttribute(): ?Carbon
    {
        return $this->actual_departure ?? $this->scheduled_departure;
    }

    public function getEffectiveArrivalAttribute(): ?Carbon
    {
        return $this->actual_arrival ?? $this->scheduled_arrival;
    }

    public function getStatusBadgeColorAttribute(): string
    {
        return match ($this->status) {
            'scheduled' => 'blue',
            'delayed' => 'yellow',
            'cancelled' => 'red',
            'completed' => 'green',
            default => 'gray',
        };
    }

    public function getFormattedDurationAttribute(): string
    {
        $duration = $this->scheduled_departure->diffInMinutes($this->scheduled_arrival);
        $hours = floor($duration / 60);
        $minutes = $duration % 60;

        if ($hours > 0) {
            return $hours . 'h ' . $minutes . 'm';
        }

        return $minutes . 'm';
    }

    public function scopeUpcoming($query)
    {
        return $query->where('flight_date', '>=', today())
                    ->where('status', '!=', 'completed');
    }

    public function scopeForAircraft($query, $aircraftId)
    {
        return $query->where('aircraft_id', $aircraftId);
    }

    public function scopeForCompany($query, $companyId)
    {
        return $query->where('company_id', $companyId);
    }

    public function scopeOnDate($query, $date)
    {
        return $query->whereDate('flight_date', $date);
    }

    public const STATUSES = [
        self::SCHEDULED => 'Scheduled',
        self::DELAYED => 'Delayed',
        self::CANCELLED => 'Cancelled',
        self::COMPLETED => 'Completed',
        self::IN_FLIGHT => 'In Flight',
        self::TAXIING_DEPARTURE => 'Taxiing for Departure',
        self::TAXIING_ARRIVAL => 'Taxiing to Gate',
    ];

    /**
     * Get seat capacity for all classes that have seats
     */
    public function getSeatCapacityAttribute(): array
    {
        $capacity = [];

        if ($this->economy_capacity > 0) {
            $capacity['economy'] = $this->economy_capacity;
        }
        if ($this->premium_economy_capacity > 0) {
            $capacity['premium_economy'] = $this->premium_economy_capacity;
        }
        if ($this->business_capacity > 0) {
            $capacity['business'] = $this->business_capacity;
        }
        if ($this->first_capacity > 0) {
            $capacity['first'] = $this->first_capacity;
        }

        return $capacity;
    }

    /**
     * Get seats booked for all classes that have seats (from fare bucket bookings)
     */
    public function getSeatsBookedAttribute(): array
    {
        $booked = [];

        // Get bookings grouped by seat class
        $bookingsByClass = $this->fareBucketBookings()
            ->with('fareBucket')
            ->get()
            ->groupBy('fareBucket.seat_class');

        foreach (self::SEAT_CLASSES as $class => $label) {
            if ($this->{$class . '_capacity'} > 0) {
                $classBookings = $bookingsByClass->get($class, collect());
                $booked[$class] = $classBookings->sum('passengers_booked') ?: 0;
            }
        }

        return $booked;
    }

    /**
     * Get available seats for all classes
     */
    public function getSeatsAvailableAttribute(): array
    {
        $available = [];

        $booked = $this->seats_booked;

        if ($this->economy_capacity > 0) {
            $available['economy'] = $this->economy_capacity - ($booked['economy'] ?? 0);
        }
        if ($this->premium_economy_capacity > 0) {
            $available['premium_economy'] = $this->premium_economy_capacity - ($booked['premium_economy'] ?? 0);
        }
        if ($this->business_capacity > 0) {
            $available['business'] = $this->business_capacity - ($booked['business'] ?? 0);
        }
        if ($this->first_capacity > 0) {
            $available['first'] = $this->first_capacity - ($booked['first'] ?? 0);
        }

        return $available;
    }

    /**
     * Get total capacity across all classes
     */
    public function getTotalCapacityAttribute(): int
    {
        return $this->economy_capacity + $this->premium_economy_capacity +
               $this->business_capacity + $this->first_capacity;
    }

    /**
     * Get total booked seats across all classes
     */
    public function getTotalBookedAttribute(): int
    {
        return array_sum($this->seats_booked);
    }

    /**
     * Get total available seats across all classes
     */
    public function getTotalAvailableAttribute(): int
    {
        return $this->total_capacity - $this->total_booked;
    }

    /**
     * Get load factor as percentage
     */
    public function getLoadFactorAttribute(): float
    {
        return $this->total_capacity > 0 ? ($this->total_booked / $this->total_capacity) * 100 : 0;
    }

    /**
     * Initialize seat capacity from aircraft's seat map
     */
    public function initializeSeatCapacity(): void
    {
        if (!$this->aircraft || !$this->aircraft->seatMap) {
            return;
        }

        $seatsByClass = $this->aircraft->seatMap->seats_by_class;

        $this->update([
            'economy_capacity' => $seatsByClass['economy'] ?? 0,
            'premium_economy_capacity' => $seatsByClass['premium_economy'] ?? 0,
            'business_capacity' => $seatsByClass['business'] ?? 0,
            'first_capacity' => $seatsByClass['first'] ?? 0,
        ]);
    }

    /**
     * Check if a class has seats available for booking
     */
    public function hasSeatsAvailable(string $class, int $quantity = 1): bool
    {
        $available = $this->seats_available;
        return isset($available[$class]) && $available[$class] >= $quantity;
    }

    /**
     * Book seats in a specific class using fare buckets
     */
    public function bookSeats(string $class, int $quantity): bool
    {
        if (!$this->hasSeatsAvailable($class, $quantity)) {
            return false;
        }

        // Get fare structure for this flight
        $fareStructure = $this->getFareStructure();
        if (!$fareStructure) {
            return false;
        }

        // Dynamically select a bucket based on load and time
        $daysBeforeDeparture = $this->flight_date ? now()->diffInDays($this->flight_date, false) : null;
        $fareBucket = $fareStructure->selectBucketForFlight($this, $class, $quantity, $daysBeforeDeparture);
        if (!$fareBucket) {
            return false;
        }

        // Record booking
        $this->bookSeatsInBucket($fareBucket, $quantity);
        return true;
    }

    /**
     * Book seats in a specific fare bucket
     */
    public function bookSeatsInBucket(FareBucket $fareBucket, int $quantity): FlightFareBucketBooking
    {
        // Calculate revenue
        $totalRevenue = $quantity * $fareBucket->price_usd;

        // Create or update booking record
        $booking = FlightFareBucketBooking::firstOrNew([
            'scheduled_flight_id' => $this->id,
            'fare_bucket_id' => $fareBucket->id,
        ]);

        $booking->passengers_booked += $quantity;
        $booking->total_revenue += $totalRevenue;
        $booking->save();

        // Credit passenger revenue to the airline
        try {
            app(\App\Services\AccountingService::class)->income(
                $this->company,
                \App\Services\AccountingService::CATEGORIES['passenger_revenue'],
                (float) $totalRevenue,
                sprintf(
                    'Passenger revenue: %s%s %s→%s on %s (bucket %s)',
                    $this->company->iata_code ?? strtoupper(substr($this->company->name, 0, 2)),
                    $this->flight_number,
                    ($this->originAirport ?? $this->route?->originAirport)?->iata_code,
                    ($this->destinationAirport ?? $this->route?->destinationAirport)?->iata_code,
                    $this->flight_date->format('Y-m-d'),
                    $fareBucket->bucket_code
                ),
                'scheduled_flight',
                $this->id,
                [
                    'seat_class' => $fareBucket->seat_class,
                    'fare_bucket_id' => $fareBucket->id,
                    'passengers' => $quantity,
                    'price_per_passenger' => (float) $fareBucket->price_usd,
                ]
            );
        } catch (\Throwable $e) {
            // Avoid breaking booking flow on accounting error; can be logged centrally
            \Log::error('Failed to post passenger revenue', [
                'flight_id' => $this->id,
                'company_id' => $this->company_id,
                'error' => $e->getMessage(),
            ]);
        }

        return $booking;
    }

    /**
     * Get detailed fare bucket bookings breakdown
     */
    public function getFareBucketBookingsBreakdownAttribute(): array
    {
        $breakdown = [];

        foreach ($this->fareBucketBookings()->with('fareBucket.fareStructure')->get() as $booking) {
            $bucket = $booking->fareBucket;
            $breakdown[] = [
                'bucket_code' => $bucket->bucket_code,
                'bucket_description' => $bucket->bucket_description,
                'seat_class' => $bucket->seat_class,
                'fare_type' => $bucket->fare_type,
                'price_per_passenger' => $bucket->price_usd,
                'passengers_booked' => $booking->passengers_booked,
                'total_revenue' => $booking->total_revenue,
                'average_fare' => $booking->average_fare,
                'fare_structure_name' => $bucket->fareStructure->display_name,
            ];
        }

        return $breakdown;
    }

    /**
     * Migrate old booking data to fare bucket system
     * This method helps transition from old class-based booking to fare bucket system
     */
    public function migrateToFareBucketBookings(): void
    {
        // Only migrate if there are old bookings and no fare bucket bookings yet
        if ($this->fareBucketBookings()->count() > 0) {
            return;
        }

        $fareStructure = $this->getFareStructure();
        if (!$fareStructure) {
            return;
        }

        $oldBookings = [
            'economy' => $this->economy_booked,
            'premium_economy' => $this->premium_economy_booked,
            'business' => $this->business_booked,
            'first' => $this->first_booked,
        ];

        foreach ($oldBookings as $class => $booked) {
            if ($booked > 0) {
                // Find a fare bucket for this class or create a default one
                $fareBucket = $fareStructure->getLowestFare($class);

                if ($fareBucket) {
                    // Create booking record with estimated revenue
                    FlightFareBucketBooking::create([
                        'scheduled_flight_id' => $this->id,
                        'fare_bucket_id' => $fareBucket->id,
                        'passengers_booked' => $booked,
                        'total_revenue' => $booked * $fareBucket->price_usd,
                        'booking_details' => ['migrated_from_legacy' => true],
                    ]);
                }
            }
        }
    }

    /**
     * Calculate total airport fees for this flight
     */
    public function getAirportFeesAttribute(): array
    {
        $originFees = ($this->originAirport ?? $this->route?->originAirport)?->getFeesWithDefaults();
        $destinationFees = ($this->destinationAirport ?? $this->route?->destinationAirport)?->getFeesWithDefaults();

        if (!$originFees || !$destinationFees) {
            return [
                'takeoff_fee' => 0,
                'landing_fee' => 0,
                'parking_fee' => 0,
                'passenger_facility_fees' => 0,
                'security_fees' => 0,
                'total' => 0,
            ];
        }

        // Get aircraft MTOW (Maximum Takeoff Weight) - assuming it's in the base type
        $mtow = $this->aircraft->baseType->mtow_tonnes ?? 50; // Default fallback in tonnes
        $aircraftCategory = $this->getAircraftCategory();

        // Calculate landing fees (charged at destination)
        $landingFee = min(
            $destinationFees->landing_fee_per_tonne * $mtow,
            $destinationFees->landing_fee_cap ?? PHP_FLOAT_MAX
        );

        // Calculate takeoff fees (charged at origin)
        $takeoffFee = min(
            $originFees->landing_fee_per_tonne * $mtow,
            $originFees->landing_fee_cap ?? PHP_FLOAT_MAX
        );

        // Calculate parking fees - assume 2 hours turnaround time at destination
        $parkingHours = max(0, 2 - $destinationFees->free_parking_hours);
        $parkingFee = $parkingHours * $destinationFees->getParkingFeeForCategory($aircraftCategory);

        // Passenger facility charges
        $passengerFacilityFees = $this->total_booked * (
            $originFees->passenger_facilities_charge + $destinationFees->passenger_facilities_charge
        );

        // Security charges
        $securityFees = $this->total_booked * (
            $originFees->passenger_security_charge + $destinationFees->passenger_security_charge
        );

        return [
            'takeoff_fee' => round($takeoffFee, 2),
            'landing_fee' => round($landingFee, 2),
            'parking_fee' => round($parkingFee, 2),
            'passenger_facility_fees' => round($passengerFacilityFees, 2),
            'security_fees' => round($securityFees, 2),
            'total' => round($takeoffFee + $landingFee + $parkingFee + $passengerFacilityFees + $securityFees, 2),
        ];
    }

    /**
     * Get aircraft category for parking fees
     */
    private function getAircraftCategory(): string
    {
        // Map based on passenger capacity - this could be enhanced with actual aircraft data
        $capacity = $this->total_capacity;

        if ($capacity <= 50) return 'a';
        if ($capacity <= 100) return 'b';
        if ($capacity <= 180) return 'c';
        if ($capacity <= 300) return 'd';
        if ($capacity <= 500) return 'e';
        return 'f'; // Cargo/freight or super heavy
    }

    /**
     * Calculate income breakdown by class and fare bucket
     */
    public function getIncomeBreakdownAttribute(): array
    {
        $income = [];
        $totalIncome = 0;

        // Get bookings grouped by seat class from fare bucket system
        $bookingsByClass = $this->fareBucketBookings()
            ->with('fareBucket')
            ->get()
            ->groupBy('fareBucket.seat_class');

        // If we have fare bucket bookings, use the new system
        if ($bookingsByClass->isNotEmpty()) {
            foreach ($bookingsByClass as $class => $bookings) {
                $classIncome = $bookings->sum('total_revenue');
                $classPassengers = $bookings->sum('passengers_booked');

                if ($classPassengers > 0) {
                    $buckets = [];
                    foreach ($bookings as $booking) {
                        $buckets[$booking->fareBucket->bucket_code] = [
                            'code' => $booking->fareBucket->bucket_code,
                            'description' => $booking->fareBucket->bucket_description,
                            'fare_type' => $booking->fareBucket->fare_type,
                            'passengers' => $booking->passengers_booked,
                            'revenue' => $booking->total_revenue,
                            'average_fare' => $booking->average_fare,
                        ];
                    }

                    $income[$class] = [
                        'passengers' => $classPassengers,
                        'total' => $classIncome,
                        'average_fare' => round($classIncome / $classPassengers, 2),
                        'buckets' => $buckets
                    ];
                    $totalIncome += $classIncome;
                }
            }
        } else {
            // Fallback to legacy system if no fare bucket bookings exist
            $legacyBookings = [
                'economy' => $this->economy_booked,
                'premium_economy' => $this->premium_economy_booked,
                'business' => $this->business_booked,
                'first' => $this->first_booked,
            ];

            // Placeholder pricing for legacy bookings
            $legacyFares = [
                'economy' => 200,
                'premium_economy' => 400,
                'business' => 800,
                'first' => 1500,
            ];

            foreach ($legacyBookings as $class => $booked) {
                if ($booked > 0) {
                    $classIncome = $booked * $legacyFares[$class];
                    $income[$class] = [
                        'passengers' => $booked,
                        'total' => $classIncome,
                        'average_fare' => $legacyFares[$class],
                        'buckets' => [] // No bucket breakdown for legacy bookings
                    ];
                    $totalIncome += $classIncome;
                }
            }
        }

        return [
            'by_class' => $income,
            'total' => round($totalIncome, 2),
        ];
    }

    /**
     * Calculate profit/loss for this flight
     */
    public function getProfitLossAttribute(): array
    {
        $income = $this->income_breakdown['total'];
        $airportCosts = $this->airport_fees['total'];

        // Calculate operational costs
        $fuelCost = $this->calculateFuelCost();

        // Use real maintenance cost based on selected provider and flight time
        $flightHours = $this->scheduled_departure->diffInMinutes($this->scheduled_arrival) / 60;
        $maintenanceCost = $this->aircraft->calculateMaintenanceCost($flightHours);

        // Calculate actual crew cost based on weekly salary share divided by weekly flights
        $crewCost = $this->calculateCrewCost();

        $totalCosts = $airportCosts + $fuelCost + $crewCost + $maintenanceCost;
        $profit = $income - $totalCosts;

        return [
            'income' => $income,
            'costs' => [
                'airport_fees' => $airportCosts,
                'fuel' => $fuelCost,
                'crew' => $crewCost,
                'maintenance' => round($maintenanceCost, 2),
                'total' => round($totalCosts, 2),
            ],
            'profit' => round($profit, 2),
            'margin' => $income > 0 ? round(($profit / $income) * 100, 2) : 0,
        ];
    }

    /**
     * Calculate crew cost for this specific flight
     * Based on weekly salary share divided by number of flights in the coming week
     */
    private function calculateCrewCost(): float
    {
        $aircraft = $this->aircraft;
        $company = $aircraft->company;
        $crewRequirement = $aircraft->baseType->crewRequirement;
        
        // If no crew requirements defined, return 0
        if (!$crewRequirement) {
            return 0;
        }
        
        // Get average crew salaries by role from the company's crew members
        $avgCaptainSalary = $company->crewMembers()->active()->byRole('captain')->avg('base_salary_monthly') ?? 8000;
        $avgFirstOfficerSalary = $company->crewMembers()->active()->byRole('first_officer')->avg('base_salary_monthly') ?? 5000;
        $avgFlightAttendantSalary = $company->crewMembers()->active()->byRole('flight_attendant')->avg('base_salary_monthly') ?? 3000;
        
        // Calculate total weekly crew cost for this aircraft type
        $totalWeeklyCrew = 0;
        $totalWeeklyCrew += $crewRequirement->captains_required * ($avgCaptainSalary / 4.33); // Monthly to weekly
        $totalWeeklyCrew += $crewRequirement->first_officers_required * ($avgFirstOfficerSalary / 4.33);
        $totalWeeklyCrew += $crewRequirement->flight_attendants_required * ($avgFlightAttendantSalary / 4.33);
        
        // Count flights for this aircraft in the coming week (7 days from this flight's date)
        $weekStartDate = $this->flight_date;
        $weekEndDate = $this->flight_date->copy()->addDays(7);
        
        $weeklyFlights = ScheduledFlight::where('aircraft_id', $aircraft->id)
            ->whereBetween('flight_date', [$weekStartDate, $weekEndDate])
            ->whereIn('status', ['scheduled', 'delayed', 'completed'])
            ->count();
        
        // If no flights in the week, avoid division by zero
        if ($weeklyFlights == 0) {
            $weeklyFlights = 1;
        }
        
        // Divide weekly crew cost by number of flights
        return round($totalWeeklyCrew / $weeklyFlights, 2);
    }

    /**
     * Calculate fuel cost based on flight duration and aircraft consumption
     */
    private function calculateFuelCost(): float
    {
        $flightHours = $this->scheduled_departure->diffInMinutes($this->scheduled_arrival) / 60;
        $fuelConsumptionPerHour = $this->aircraft->baseType->fuel_consumption_per_hour ?? 2000; // kg/hour

        // Get current fuel price (simplified system)
        $fuelPrice = FuelPrice::getCurrentPrice();
        $fuelPricePerKg = $fuelPrice ? $fuelPrice->price_per_ton / 1000 : 0.87; // Convert from per ton to per kg, fallback to $0.87/kg

        return round($flightHours * $fuelConsumptionPerHour * $fuelPricePerKg, 2);
    }

    /**
     * Calculate flight distance and time between two airports for a given aircraft type.
     * Mirrors legacy AircraftFlight::calculateFlightTime to support UI calculations without AircraftFlight.
     */
    public static function calculateFlightTime(Airport $departure, Airport $arrival, AircraftBaseType $aircraftType): array
    {
        $distance = self::calculateGreatCircleDistance(
            $departure->latitude,
            $departure->longitude,
            $arrival->latitude,
            $arrival->longitude
        );

        // Base cruise speed in knots; adjust by common type families
        $cruiseSpeedKnots = 500;
        $model = strtolower($aircraftType->model_name ?? '');
        if (str_contains($model, '737') || str_contains($model, 'a320')) {
            $cruiseSpeedKnots = 480;
        } elseif (str_contains($model, '777') || str_contains($model, 'a350')) {
            $cruiseSpeedKnots = 520;
        } elseif (str_contains($model, '787') || str_contains($model, 'a380')) {
            $cruiseSpeedKnots = 510;
        }

        $cruiseTimeMinutes = (int) round(($distance / $cruiseSpeedKnots) * 60);
        $totalFlightTimeMinutes = $cruiseTimeMinutes + 40; // 20 min taxi out + 20 min taxi in

        return [
            'distance_nm' => (float) round($distance, 2),
            'cruise_time_minutes' => $cruiseTimeMinutes,
            'flight_time_minutes' => $totalFlightTimeMinutes,
        ];
    }

    private static function calculateGreatCircleDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $lat1 = deg2rad($lat1);
        $lon1 = deg2rad($lon1);
        $lat2 = deg2rad($lat2);
        $lon2 = deg2rad($lon2);

        $deltaLat = $lat2 - $lat1;
        $deltaLon = $lon2 - $lon1;

        $a = sin($deltaLat / 2) ** 2 + cos($lat1) * cos($lat2) * sin($deltaLon / 2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        $earthRadiusNM = 3440.065; // nautical miles
        return $earthRadiusNM * $c;
    }

    /**
     * Calculate passenger compensation amount per passenger for cancellation
     * Based on EU compensation scheme: <1500km = £250, 1500-3500km = £400, >3500km = £600
     */
    public function getCompensationPerPassengerAttribute(): float
    {
        $distance = $this->getFlightDistanceKm();

        if ($distance < 1500) {
            return 250.0; // £250 for flights under 1500km
        } elseif ($distance <= 3500) {
            return 400.0; // £400 for flights between 1500-3500km
        } else {
            return 600.0; // £600 for flights over 3500km
        }
    }

    /**
     * Calculate total compensation for all passengers
     */
    public function getTotalCompensationAttribute(): float
    {
        return $this->total_booked * $this->compensation_per_passenger;
    }

    /**
     * Get flight distance in kilometers
     */
    public function getFlightDistanceKm(): float
    {
        $originAirport = $this->originAirport ?? $this->route?->originAirport;
        $destAirport = $this->destinationAirport ?? $this->route?->destinationAirport;

        if (!$originAirport || !$destAirport) {
            return 0;
        }

        $distanceNM = self::calculateGreatCircleDistance(
            $originAirport->latitude,
            $originAirport->longitude,
            $destAirport->latitude,
            $destAirport->longitude
        );

        // Convert nautical miles to kilometers (1 NM = 1.852 km)
        return $distanceNM * 1.852;
    }

    /**
     * Get compensation tier description
     */
    public function getCompensationTierAttribute(): string
    {
        $distance = $this->getFlightDistanceKm();

        if ($distance < 1500) {
            return 'Short-haul (<1,500km)';
        } elseif ($distance <= 3500) {
            return 'Medium-haul (1,500-3,500km)';
        } else {
            return 'Long-haul (>3,500km)';
        }
    }
}

