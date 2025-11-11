<?php

namespace App\Console\Commands;

use App\Models\Airport;
use App\Services\FlightSearchService;
use App\Services\TravelDemandSimulator;
use Illuminate\Console\Command;

class DemandProcessor extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'flights:demand';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $travelDemandSimulator = new TravelDemandSimulator(new FlightSearchService());

        Airport::chunk(50, function ($airports) use ($travelDemandSimulator) {
            foreach ($airports as $airport) {
                $travelDemandSimulator->generateFlightDemand($airport);
            }
        });
    }
}
