<?php

namespace App\Filament\Resources\Routes\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class RouteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('company_id')
                    ->relationship('company', 'name')
                    ->required(),
                Select::make('origin_airport_id')
                    ->relationship('originAirport', 'name')
                    ->required(),
                Select::make('destination_airport_id')
                    ->relationship('destinationAirport', 'name')
                    ->required(),
                Select::make('aircraft_id')
                    ->relationship('aircraft', 'id')
                    ->required(),
                TextInput::make('flight_number')
                    ->required(),
                TimePicker::make('departure_time')
                    ->required(),
                TimePicker::make('arrival_time')
                    ->required(),
                TextInput::make('flight_duration_minutes')
                    ->required()
                    ->numeric(),
                TextInput::make('distance_nm')
                    ->required()
                    ->numeric(),
                Textarea::make('operating_days')
                    ->required()
                    ->columnSpanFull(),
                DatePicker::make('effective_from')
                    ->required(),
                DatePicker::make('effective_until'),
                Toggle::make('is_active')
                    ->required(),
                Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }
}
