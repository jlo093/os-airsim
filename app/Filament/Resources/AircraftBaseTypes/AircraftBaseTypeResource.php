<?php

namespace App\Filament\Resources\AircraftBaseTypes;

use App\Filament\Resources\AircraftBaseTypes\Pages\CreateAircraftBaseType;
use App\Filament\Resources\AircraftBaseTypes\Pages\EditAircraftBaseType;
use App\Filament\Resources\AircraftBaseTypes\Pages\ListAircraftBaseTypes;
use App\Filament\Resources\AircraftBaseTypes\Schemas\AircraftBaseTypeForm;
use App\Filament\Resources\AircraftBaseTypes\Tables\AircraftBaseTypesTable;
use App\Models\AircraftBaseType;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AircraftBaseTypeResource extends Resource
{
    protected static ?string $model = AircraftBaseType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return AircraftBaseTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AircraftBaseTypesTable::configure($table);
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
            'index' => ListAircraftBaseTypes::route('/'),
            'create' => CreateAircraftBaseType::route('/create'),
            'edit' => EditAircraftBaseType::route('/{record}/edit'),
        ];
    }
}
