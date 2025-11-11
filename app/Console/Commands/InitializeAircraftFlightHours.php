<?php

namespace App\Console\Commands;

use App\Models\Aircraft;
use App\Models\ScheduledFlight;
use Illuminate\Console\Command;

class InitializeAircraftFlightHours extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'maintenance:init-flight-hours {--company=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Initialize flight hours for existing aircraft based on completed flights';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $companyId = $this->option('company');

        $query = Aircraft::query();
        if ($companyId) {
            $query->where('company_id', $companyId);
        }

        $aircraft = $query->get();
        $totalUpdated = 0;

        $this->info("Initializing flight hours for {$aircraft->count()} aircraft...");

        foreach ($aircraft as $aircraftItem) {
            // Calculate total flight hours from completed flights
            $completedFlights = ScheduledFlight::where('aircraft_id', $aircraftItem->id)
                ->where('status', 'completed')
                ->whereNotNull('actual_departure')
                ->whereNotNull('actual_arrival')
                ->get();

            $totalHours = 0;
            foreach ($completedFlights as $flight) {
                $flightHours = $flight->actual_departure->diffInMinutes($flight->actual_arrival) / 60;
                $totalHours += $flightHours;
            }

            if ($totalHours > 0) {
                $aircraftItem->update(['total_flight_hours' => $totalHours]);
                $this->line("Updated {$aircraftItem->registration}: {$totalHours} hours from {$completedFlights->count()} flights");
                $totalUpdated++;
            }
        }

        $this->info("Completed! Updated flight hours for {$totalUpdated} aircraft.");
    }
}
