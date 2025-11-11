<?php

namespace App\Filament\Resources\ScheduledFlights\Pages;

use App\Filament\Resources\ScheduledFlights\ScheduledFlightResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditScheduledFlight extends EditRecord
{
    protected static string $resource = ScheduledFlightResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
