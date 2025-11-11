<?php

namespace App\Console\Commands;

use App\Models\Airport;
use App\Models\Country;
use App\Models\Runway;
use App\Services\DeepSeekService;
use Illuminate\Console\Command;

class EnrichAirportData extends Command
{
    protected $signature = 'airport:enrich 
                            {--code= : Specific airport code to enrich}
                            {--create= : Create new airport from description}
                            {--all : Enrich all existing airports without runway data}';

    protected $description = 'Enrich airport information using DeepSeek API';

    public function __construct(protected DeepSeekService $deepSeekService)
    {
        parent::__construct();
    }

    public function handle()
    {
        if ($this->option('create')) {
            return $this->createAirport($this->option('create'));
        }

        if ($this->option('code')) {
            return $this->enrichSpecificAirport($this->option('code'));
        }

        if ($this->option('all')) {
            return $this->enrichAllAirports();
        }

        $this->error('Please specify an option: --code, --create, or --all');
        return 1;
    }

    protected function createAirport(string $description): int
    {
        $this->info("Creating airport from description: {$description}");

        $data = $this->deepSeekService->createAirportFromDescription($description);
        
        if (!$data) {
            $this->error('Failed to get airport data from DeepSeek API');
            return 1;
        }

        try {
            $country = $this->findOrCreateCountry($data['country']);
            
            $airport = Airport::create([
                'name' => $data['name'],
                'iata_code' => $data['iata_code'],
                'icao_code' => $data['icao_code'] ?? null,
                'city' => $data['city'],
                'country_id' => $country->id,
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'elevation_ft' => $data['elevation_ft'] ?? null,
                'timezone' => $data['timezone'] ?? null,
                'traffic_level' => $data['traffic_level'] ?? 5,
            ]);

            $this->createRunways($airport, $data['runways'] ?? []);

            $this->info("Successfully created airport: {$airport->name} ({$airport->iata_code})");
            return 0;
        } catch (\Exception $e) {
            $this->error("Failed to create airport: {$e->getMessage()}");
            return 1;
        }
    }

    protected function enrichSpecificAirport(string $code): int
    {
        $airport = Airport::where('iata_code', strtoupper($code))
            ->orWhere('icao_code', strtoupper($code))
            ->first();

        if (!$airport) {
            $this->error("Airport with code '{$code}' not found");
            return 1;
        }

        return $this->enrichAirport($airport);
    }

    protected function enrichAllAirports(): int
    {
        $airports = Airport::whereDoesntHave('runways')->get();
        
        $this->info("Found {$airports->count()} airports without runway data");
        
        $progressBar = $this->output->createProgressBar($airports->count());
        $progressBar->start();

        $successCount = 0;
        $errorCount = 0;

        foreach ($airports as $airport) {
            if ($this->enrichAirport($airport, false) === 0) {
                $successCount++;
            } else {
                $errorCount++;
            }
            $progressBar->advance();
            usleep(500000); // Rate limiting: 0.5 second delay
        }

        $progressBar->finish();
        $this->newLine();
        
        $this->info("Enrichment complete: {$successCount} successful, {$errorCount} failed");
        return 0;
    }

    protected function enrichAirport(Airport $airport, bool $showProgress = true): int
    {
        if ($showProgress) {
            $this->info("Enriching airport: {$airport->name} ({$airport->iata_code})");
        }

        $data = $this->deepSeekService->enrichAirportData($airport->iata_code, $airport->name);
        
        if (!$data) {
            if ($showProgress) {
                $this->error('Failed to get enriched data from DeepSeek API');
            }
            return 1;
        }

        try {
            // Update airport data if provided
            $updates = [];
            if (isset($data['icao_code']) && !$airport->icao_code) {
                $updates['icao_code'] = $data['icao_code'];
            }
            if (isset($data['elevation_ft']) && !$airport->elevation_ft) {
                $updates['elevation_ft'] = $data['elevation_ft'];
            }
            if (isset($data['timezone']) && !$airport->timezone) {
                $updates['timezone'] = $data['timezone'];
            }
            if (isset($data['traffic_level']) && !$airport->traffic_level) {
                $updates['traffic_level'] = $data['traffic_level'];
            }

            if (!empty($updates)) {
                $airport->update($updates);
            }

            // Create runways if they don't exist
            if (isset($data['runways']) && $airport->runways()->count() === 0) {
                $this->createRunways($airport, $data['runways']);
            }

            if ($showProgress) {
                $this->info("Successfully enriched airport: {$airport->name}");
            }
            return 0;
        } catch (\Exception $e) {
            if ($showProgress) {
                $this->error("Failed to enrich airport: {$e->getMessage()}");
            }
            return 1;
        }
    }

    protected function createRunways(Airport $airport, array $runwaysData): void
    {
        foreach ($runwaysData as $runwayData) {
            Runway::create([
                'airport_id' => $airport->id,
                'designator' => $runwayData['designator'],
                'length_ft' => $runwayData['length_ft'] ?? null,
                'width_ft' => $runwayData['width_ft'] ?? null,
                'surface_type' => $runwayData['surface_type'] ?? null,
                'heading_degrees' => $runwayData['heading_degrees'] ?? null,
                'elevation_ft' => $runwayData['elevation_ft'] ?? null,
                'is_active' => $runwayData['is_active'] ?? true,
                'notes' => $runwayData['notes'] ?? null,
            ]);
        }
    }

    protected function findOrCreateCountry(string $countryName): Country
    {
        return Country::firstOrCreate(
            ['name' => $countryName],
            ['code' => strtoupper(substr($countryName, 0, 2))]
        );
    }
}
