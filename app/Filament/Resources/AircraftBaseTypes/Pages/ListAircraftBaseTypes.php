<?php

namespace App\Filament\Resources\AircraftBaseTypes\Pages;

use App\Filament\Resources\AircraftBaseTypes\AircraftBaseTypeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAircraftBaseTypes extends ListRecords
{
    protected static string $resource = AircraftBaseTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
