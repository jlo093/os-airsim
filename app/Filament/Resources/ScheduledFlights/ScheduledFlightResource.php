<?php

namespace App\Filament\Resources\ScheduledFlights;

use App\Filament\Resources\ScheduledFlights\Pages\CreateScheduledFlight;
use App\Filament\Resources\ScheduledFlights\Pages\EditScheduledFlight;
use App\Filament\Resources\ScheduledFlights\Pages\ListScheduledFlights;
use App\Filament\Resources\ScheduledFlights\Schemas\ScheduledFlightForm;
use App\Filament\Resources\ScheduledFlights\Tables\ScheduledFlightsTable;
use App\Models\ScheduledFlight;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ScheduledFlightResource extends Resource
{
    protected static ?string $model = ScheduledFlight::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return ScheduledFlightForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ScheduledFlightsTable::configure($table);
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
            'index' => ListScheduledFlights::route('/'),
            'create' => CreateScheduledFlight::route('/create'),
            'edit' => EditScheduledFlight::route('/{record}/edit'),
        ];
    }
}
