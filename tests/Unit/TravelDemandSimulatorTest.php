<?php

namespace Tests\Unit;

use App\Models\Airport;
use App\Services\TravelDemandSimulator;
use PHPUnit\Framework\TestCase;

class TravelDemandSimulatorTest extends TestCase
{
    private TravelDemandSimulator $travelDemandSimulator;

    public function setUp(): void
    {
        $this->travelDemandSimulator = new TravelDemandSimulator();
    }


    public function testCalculationOfDailyDemand(): void
    {
        $airport = new Airport();
        $airport->traffic_level = 8;

        $minPassengers = TravelDemandSimulator::AIRPORT_TRAFFIC_LEVELS[$airport->traffic_level]['min_passengers'] / 365;
        $maxPassengers = TravelDemandSimulator::AIRPORT_TRAFFIC_LEVELS[$airport->traffic_level]['max_passengers'] / 365;

        $calculatedDemand = $this->travelDemandSimulator->calculateDailyBaseDemand($airport);

        $this->assertLessThanOrEqual($maxPassengers, $calculatedDemand);
        $this->assertGreaterThanOrEqual($minPassengers, $calculatedDemand);
    }
}
