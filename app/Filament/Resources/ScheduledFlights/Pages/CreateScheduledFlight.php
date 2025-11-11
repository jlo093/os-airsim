<?php

namespace App\Filament\Resources\ScheduledFlights\Pages;

use App\Filament\Resources\ScheduledFlights\ScheduledFlightResource;
use Filament\Resources\Pages\CreateRecord;

class CreateScheduledFlight extends CreateRecord
{
    protected static string $resource = ScheduledFlightResource::class;
}
