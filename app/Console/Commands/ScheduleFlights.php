<?php

namespace App\Console\Commands;

use App\Models\Route;
use App\Models\ScheduledFlight;
use App\Services\AirportSlotService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ScheduleFlights extends Command
{
    protected $signature = 'flights:schedule 
                           {--days=10 : Number of days ahead to schedule flights}
                           {--company= : Schedule flights for specific company ID only}
                           {--ignore-slots : Skip slot availability checking for scheduling}';

    protected $description = 'Schedule flights based on active routes for the next specified days';

    public function handle()
    {
        $days = (int) $this->option('days');
        $companyId = $this->option('company');
        $ignoreSlots = $this->option('ignore-slots');
        
        $slotService = app(AirportSlotService::class);
        
        $this->info("Scheduling flights for the next {$days} days...");
        if (!$ignoreSlots) {
            $this->info("✈️  Slot availability checking is ENABLED");
        } else {
            $this->warn("⚠️  Slot availability checking is DISABLED");
        }
        
        // Get active routes with aircraft that have seat maps assigned
        $query = Route::with(['company', 'originAirport.runways', 'destinationAirport.runways', 'aircraft.seatMap', 'aircraft.baseType'])
            ->where('is_active', true)
            ->whereHas('aircraft', function ($aircraftQuery) {
                $aircraftQuery->whereNotNull('seat_map_id');
            });
            
        if ($companyId) {
            $query->where('company_id', $companyId);
            $this->info("Filtering for company ID: {$companyId}");
        }
        
        $routes = $query->get();
        
        if ($routes->isEmpty()) {
            $this->warn('No active routes found with aircraft that have seat maps assigned.');
            return Command::SUCCESS;
        }
        
        $this->info("Found {$routes->count()} active routes with seat map-equipped aircraft to process.");
        
        $totalScheduled = 0;
        $totalSlotConflicts = 0;
        $totalRunwayConflicts = 0;
        $startDate = Carbon::today();
        $endDate = $startDate->copy()->addDays($days - 1);
        
        // Create progress bar
        $bar = $this->output->createProgressBar($days * $routes->count());
        $bar->start();
        
        foreach ($routes as $route) {
            for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
                $bar->advance();
                
                // Check if route is effective on this date
                if (!$route->isEffectiveOn($date)) {
                    continue;
                }
                
                // Check if flight already scheduled for this date
                $existingFlight = ScheduledFlight::where('route_id', $route->id)
                    ->whereDate('flight_date', $date)
                    ->first();

                if ($existingFlight) {
                    continue; // Skip if already scheduled
                }

                // Check runway compatibility
                $originRunwayCompatible = $route->originAirport->canAccommodateAircraft($route->aircraft->baseType);
                $destinationRunwayCompatible = $route->destinationAirport->canAccommodateAircraft($route->aircraft->baseType);

                if (!$originRunwayCompatible || !$destinationRunwayCompatible) {
                    $totalRunwayConflicts++;
                    continue; // Skip this flight due to runway incompatibility
                }

                // Check slot availability before creating flight
                if (!$ignoreSlots) {
                    $departureTime = $date->copy()->setTimeFromTimeString($route->departure_time->format('H:i'));
                    $arrivalTime = $date->copy()->setTimeFromTimeString($route->arrival_time->format('H:i'));
                    
                    // Handle overnight flights
                    if ($arrivalTime->lessThan($departureTime)) {
                        $arrivalTime->addDay();
                    }
                    
                    $slotCheck = $slotService->canScheduleRoute($route, $departureTime, $arrivalTime);
                    
                    if (!$slotCheck['can_schedule']) {
                        $totalSlotConflicts++;
                        continue; // Skip this flight due to slot conflicts
                    }
                }
                
                // Create the scheduled flight
                $scheduledFlight = $this->createScheduledFlight($route, $date, $slotService, !$ignoreSlots);
                
                if ($scheduledFlight) {
                    $totalScheduled++;
                    
                    // Initialize seat capacity from aircraft seat map
                    $scheduledFlight->initializeSeatCapacity();
                }
            }
        }
        
        $bar->finish();
        $this->newLine();
        
        $this->info("✅ Successfully scheduled {$totalScheduled} flights.");

        if ($totalRunwayConflicts > 0) {
            $this->warn("⚠️  Skipped {$totalRunwayConflicts} flights due to runway compatibility issues.");
        }

        if ($totalSlotConflicts > 0) {
            $this->warn("⚠️  Skipped {$totalSlotConflicts} flights due to slot availability conflicts.");
        }

        // Show summary by company
        $this->showSummary($companyId);
        
        return Command::SUCCESS;
    }
    
    private function createScheduledFlight(Route $route, Carbon $date, AirportSlotService $slotService, bool $requestSlots = true): ?ScheduledFlight
    {
        try {
            // Double-check that aircraft has a seat map
            if (!$route->aircraft || !$route->aircraft->seatMap) {
                $this->error("Skipping flight for route {$route->id}: Aircraft has no seat map assigned.");
                return null;
            }
            // Calculate departure and arrival times for this specific date
            $departureTime = $date->copy()->setTimeFromTimeString($route->departure_time->format('H:i'));
            $arrivalTime = $date->copy()->setTimeFromTimeString($route->arrival_time->format('H:i'));
            
            // Handle overnight flights (arrival next day)
            if ($arrivalTime->lessThan($departureTime)) {
                $arrivalTime->addDay();
            }
            
            $scheduledFlight = ScheduledFlight::create([
                'route_id' => $route->id,
                'aircraft_id' => $route->aircraft_id,
                'company_id' => $route->company_id,
                'origin_airport_id' => $route->origin_airport_id,
                'destination_airport_id' => $route->destination_airport_id,
                'flight_number' => $route->flight_number,
                'flight_date' => $date,
                'scheduled_departure' => $departureTime,
                'scheduled_arrival' => $arrivalTime,
                'status' => 'scheduled',
                'delay_minutes' => 0,
            ]);
            
            // Request slots after successful flight creation
            if ($requestSlots && $scheduledFlight) {
                $flightId = "scheduled_flight_{$scheduledFlight->id}";
                $flightDetails = [
                    'flight_number' => $route->flight_number,
                    'company_id' => $route->company_id,
                    'aircraft_id' => $route->aircraft_id,
                ];
                
                // Request departure slot
                $slotService->requestSlot(
                    $route->originAirport,
                    $departureTime,
                    'departure',
                    $flightId,
                    array_merge($flightDetails, ['destination_airport_id' => $route->destination_airport_id])
                );
                
                // Request arrival slot
                $slotService->requestSlot(
                    $route->destinationAirport,
                    $arrivalTime,
                    'arrival',
                    $flightId,
                    array_merge($flightDetails, ['origin_airport_id' => $route->origin_airport_id])
                );
            }
            
            return $scheduledFlight;
        } catch (\Exception $e) {
            $this->error("Failed to schedule flight for route {$route->id} on {$date->format('Y-m-d')}: {$e->getMessage()}");
            return null;
        }
    }
    
    private function showSummary($companyId = null)
    {
        $query = ScheduledFlight::with('company')
            ->where('flight_date', '>=', Carbon::today())
            ->where('status', 'scheduled');
            
        if ($companyId) {
            $query->where('company_id', $companyId);
        }
        
        $scheduledFlights = $query->get()->groupBy('company.name');
        
        $this->newLine();
        $this->info('📊 Scheduling Summary:');
        $this->table(
            ['Company', 'Scheduled Flights'],
            $scheduledFlights->map(function ($flights, $companyName) {
                return [$companyName, $flights->count()];
            })->toArray()
        );
        
        // Show next 3 days of flights
        $this->newLine();
        $this->info('🗓️  Next 3 days:');
        
        for ($i = 0; $i < 3; $i++) {
            $date = Carbon::today()->addDays($i);
            $dayFlights = ScheduledFlight::with(['originAirport', 'destinationAirport', 'company'])
                ->whereDate('flight_date', $date)
                ->orderBy('scheduled_departure')
                ->get();
                
            if ($dayFlights->count() > 0) {
                $this->comment($date->format('D, M j') . " ({$dayFlights->count()} flights)");
                foreach ($dayFlights->take(5) as $flight) { // Show max 5 flights per day
                    $this->line("  {$flight->scheduled_departure->format('H:i')} - {$flight->company->name} {$flight->flight_number} ({$flight->originAirport->iata_code}→{$flight->destinationAirport->iata_code})");
                }
                if ($dayFlights->count() > 5) {
                    $remaining = $dayFlights->count() - 5;
                    $this->line("  ... and {$remaining} more flights");
                }
            } else {
                $this->comment($date->format('D, M j') . " (no flights)");
            }
        }
    }
}