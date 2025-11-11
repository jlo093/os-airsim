<?php

namespace App\Console\Commands;

use App\Models\Aircraft;
use App\Models\Company;
use App\Models\ScheduledFlight;
use Illuminate\Console\Command;

class FlightProcessor extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'flights:process {--company=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process scheduled flights for aircraft and automatically cancel previous day flights';

    private const TAXIING_DEPARTURE_MIN_MINUTES = 5;
    private const TAXIING_DEPARTURE_MAX_MINUTES = 20;
    private const TAXIING_ALLOWANCE_MINUTES = 10;

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $companyId = $this->option('company');

        // Always cancel previous day flights for all companies (or specific company if provided)
        if ($companyId) {
            $this->cancelPreviousDayFlights($companyId);
        } else {
            // Cancel for each company individually
            Company::chunk(50, function ($companies) {
                foreach ($companies as $company) {
                    $this->cancelPreviousDayFlights($company->id);
                }
            });
        }

        $aircraftQuery = Aircraft::query();
        if ($companyId) {
            $aircraftQuery->where('company_id', $companyId);
        }

        $aircraftQuery->chunk(50, function ($aircrafts) {
            foreach ($aircrafts as $aircraft) {
                $this->evaluateCurrentFlightForAircraft($aircraft);
                $this->evaluateNextFlightForAircraft($aircraft);
            }
        });
    }

    /**
     * Cancel all scheduled flights from the previous day that are still in 'delayed' or 'scheduled' status.
     */
    private function cancelPreviousDayFlights(?int $companyId = null): void
    {
        $startOfPreviousDay = now()->subDay()->startOfDay();
        $endOfPreviousDay = now()->subDay()->endOfDay();

        $query = ScheduledFlight::whereBetween('scheduled_departure', [$startOfPreviousDay, $endOfPreviousDay])
            ->whereIn('status', ['delayed', 'scheduled']);

        if ($companyId) {
            $query->whereHas('aircraft', function ($aircraftQuery) use ($companyId) {
                $aircraftQuery->where('company_id', $companyId);
            });
        }

        $flightsToCancelCount = $query->count();

        if ($flightsToCancelCount === 0) {
            $this->info('No flights from previous day to cancel.');
            return;
        }

        $this->info("Found {$flightsToCancelCount} flights from previous day to cancel.");

        $cancelledCount = 0;
        $query->chunk(100, function ($flights) use (&$cancelledCount) {
            foreach ($flights as $flight) {
                $flight->status = 'cancelled';
                $flight->save();
                $cancelledCount++;

                $this->line("Cancelled flight ID {$flight->id} (scheduled for {$flight->scheduled_departure->format('Y-m-d H:i')})");
            }
        });

        $this->info("Successfully cancelled {$cancelledCount} flights from previous day.");
    }

    private function evaluateCurrentFlightForAircraft(Aircraft $aircraft): void
    {
        /** @var ScheduledFlight $currentFlight */
        $currentFlight = $aircraft->currentScheduledFlight;

        if (!$currentFlight) {
            return;
        }

        $this->info("Current flight: " . $currentFlight->id);
        $this->info("Current flight status: " . $currentFlight->status);

        if (!$currentFlight->actual_departure) {
            $currentFlight->actual_departure = now();
            $currentFlight->save();
        }

        if (!$currentFlight->actual_arrival) {
            $currentFlight->actual_arrival = now();
            $currentFlight->save();
        }

        if ($currentFlight->status === ScheduledFlight::TAXIING_DEPARTURE) {
            // The current logic for taxiing is, that we randomise a taxi time between 5 and 20 minutes.
            // Flights are currently scheduled with a general 'allowance' for taxiing of 10 minutes.
            // So a longer taxi = flights arrives a little later. A shorter taxi = flight arrives a little early.
            // This adds a little variety and potential for little knock-on effects.
            $elapsedTaxiTime = now()->diffInMinutes($currentFlight->actual_departure, true);
            if ($elapsedTaxiTime > mt_rand(self::TAXIING_DEPARTURE_MIN_MINUTES, self::TAXIING_DEPARTURE_MAX_MINUTES)) {
                $currentFlight->status = ScheduledFlight::IN_FLIGHT;

                if ($elapsedTaxiTime > self::TAXIING_ALLOWANCE_MINUTES) {
                    $delayMinutes = $elapsedTaxiTime - self::TAXIING_ALLOWANCE_MINUTES;
                    $currentFlight->actual_arrival = $currentFlight->actual_arrival->addMinutes($delayMinutes);
                } else if ($elapsedTaxiTime < self::TAXIING_ALLOWANCE_MINUTES) {
                    $earlyMinutes = self::TAXIING_ALLOWANCE_MINUTES - $elapsedTaxiTime;
                    $currentFlight->actual_arrival = $currentFlight->actual_arrival->subMinutes($earlyMinutes);
                }

                $currentFlight->save();
            }

            return;
        }

        if ($currentFlight->status === ScheduledFlight::IN_FLIGHT) {
            // TODO We can use this section here for future random incidents.
            $arrivalThreshold = $currentFlight->actual_arrival->copy()->subMinutes(5);
            if (now()->greaterThanOrEqualTo($arrivalThreshold)) {
                $currentFlight->status = 'taxiing_arrival';
                $currentFlight->actual_arrival = now();
                $currentFlight->save();
            }

            return;
        }

        if ($currentFlight->status === ScheduledFlight::TAXIING_ARRIVAL) {
            if (now()->greaterThanOrEqualTo($currentFlight->actual_arrival)) {
                $currentFlight->status = 'completed';
                $currentFlight->actual_arrival = now();
                $currentFlight->save();

                // Calculate and track flight hours for maintenance
                $flightHours = $currentFlight->actual_departure->diffInMinutes($currentFlight->actual_arrival) / 60;
                $aircraft->addFlightHours($flightHours);

                $this->info("Flight {$currentFlight->id} completed: {$flightHours} hours added to aircraft {$aircraft->registration} (total: {$aircraft->fresh()->total_flight_hours} hours)");

                $aircraft->current_airport_id = $currentFlight->destination_airport_id ?? $currentFlight->route->destination_airport_id;
                $aircraft->current_scheduled_flight_id = null;
                $aircraft->save();
            }
        }
    }

    private function evaluateNextFlightForAircraft(Aircraft $aircraft): void
    {
        if ($aircraft->current_scheduled_flight_id) {
            return;
        }

        $nextFlight = $aircraft->scheduledFlights()
            ->whereIn('status', ['scheduled', 'delayed'])
            ->orderBy('scheduled_departure', 'asc')
            ->first();

        if (!$nextFlight) {
            return;
        }

                    // Check if the aircraft is at the departure airport
                    $nextOrigin = $nextFlight->origin_airport_id ?? $nextFlight->route->origin_airport_id;
                    if ($aircraft->current_airport_id !== $nextOrigin) {
                        // TODO Relocation logic, also rest of this step needs to be skipped.
                        $nextFlight->status = ScheduledFlight::DELAYED;
                        $nextFlight->save();
        
                        $repoFlight = $aircraft->scheduledFlights()
                            ->whereIn('status', ['scheduled', 'delayed'])
                            ->where('origin_airport_id', $aircraft->current_airport_id)
                            ->where('destination_airport_id', $nextFlight->origin_airport_id)
                            ->where('route_id', null)
                            ->orderBy('scheduled_departure', 'asc')
                            ->first();
        
                        if ($repoFlight) {
                            $nextFlight = $repoFlight;
                        } else {
                            return;
                        }
                    }

        // Check if the flights scheduled departure time is either now or in the past
        if ($nextFlight->scheduled_departure <= now()) {
            // Check runway compatibility before allowing departure
            $nextFlight->load([
                'originAirport.runways',
                'destinationAirport.runways',
                'aircraft.baseType'
            ]);

            $originRunwayCompatible = $nextFlight->originAirport->canAccommodateAircraft($nextFlight->aircraft->baseType);
            $destinationRunwayCompatible = $nextFlight->destinationAirport->canAccommodateAircraft($nextFlight->aircraft->baseType);

            if (!$originRunwayCompatible || !$destinationRunwayCompatible) {
                // Cancel flight due to runway incompatibility
                $nextFlight->status = 'cancelled';
                $nextFlight->save();

                $incompatibleAirport = !$originRunwayCompatible
                    ? $nextFlight->originAirport->iata_code
                    : $nextFlight->destinationAirport->iata_code;

                $this->warn("Flight {$nextFlight->id} cancelled: Runway incompatibility at {$incompatibleAirport}");

                return;
            }

            $nextFlight->status = ScheduledFlight::TAXIING_DEPARTURE;
            $nextFlight->actual_departure = now();

            // If actual departure is different from scheduled, update actual arrival accordingly
            if (!$nextFlight->actual_departure->equalTo($nextFlight->scheduled_departure)) {
                // Calculate the difference and apply to scheduled arrival
                $diff = $nextFlight->actual_departure->diffInMinutes($nextFlight->scheduled_departure, true);

                $nextFlight->actual_arrival = $nextFlight->scheduled_arrival->copy()->addMinutes($diff);
            }

            $nextFlight->save();

            $aircraft->current_scheduled_flight_id = $nextFlight->id;
            $aircraft->save();
        }
    }
}
