<?php

namespace App\Filament\Resources\FareStructures;

use App\Filament\Resources\FareStructures\Pages\CreateFareStructure;
use App\Filament\Resources\FareStructures\Pages\EditFareStructure;
use App\Filament\Resources\FareStructures\Pages\ListFareStructures;
use App\Filament\Resources\FareStructures\Schemas\FareStructureForm;
use App\Filament\Resources\FareStructures\Tables\FareStructuresTable;
use App\Models\FareStructure;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FareStructureResource extends Resource
{
    protected static ?string $model = FareStructure::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return FareStructureForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FareStructuresTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFareStructures::route('/'),
            'create' => CreateFareStructure::route('/create'),
            'edit' => EditFareStructure::route('/{record}/edit'),
        ];
    }
}
