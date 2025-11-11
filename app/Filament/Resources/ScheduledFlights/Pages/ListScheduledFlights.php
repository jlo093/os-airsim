<?php

namespace App\Filament\Resources\ScheduledFlights\Pages;

use App\Filament\Resources\ScheduledFlights\ScheduledFlightResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListScheduledFlights extends ListRecords
{
    protected static string $resource = ScheduledFlightResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
