<?php

namespace App\Filament\Resources\FareStructures\Pages;

use App\Filament\Resources\FareStructures\FareStructureResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFareStructures extends ListRecords
{
    protected static string $resource = FareStructureResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
