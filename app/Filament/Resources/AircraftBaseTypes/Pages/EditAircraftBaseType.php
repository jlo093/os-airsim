<?php

namespace App\Filament\Resources\AircraftBaseTypes\Pages;

use App\Filament\Resources\AircraftBaseTypes\AircraftBaseTypeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAircraftBaseType extends EditRecord
{
    protected static string $resource = AircraftBaseTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
