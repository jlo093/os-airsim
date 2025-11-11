<?php

namespace App\Filament\Resources\FareStructures\Pages;

use App\Filament\Resources\FareStructures\FareStructureResource;
use App\Models\FareStructure;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFareStructure extends EditRecord
{
    protected static string $resource = FareStructureResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Handle airport relationships
        if (isset($data['origin_airports'])) {
            $data['origin_airports'] = collect($data['origin_airports'])->pluck('id')->toArray();
        }

        if (isset($data['destination_airports'])) {
            $data['destination_airports'] = collect($data['destination_airports'])->pluck('id')->toArray();
        }

        return $data;
    }

    protected function afterSave(): void
    {
        /** @var FareStructure $record */
        $record = $this->record;

        $formData = $this->form->getState();

        // Sync airport relationships
        $originIds = $formData['origin_airports'] ?? [];
        $destinationIds = $formData['destination_airports'] ?? [];

        if (!empty($originIds) || !empty($destinationIds)) {
            $record->syncAirports($originIds, $destinationIds);
        }
    }
}
