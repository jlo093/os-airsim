<?php

namespace App\Filament\Resources\ScheduledFlights\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ScheduledFlightForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('route_id')
                    ->relationship('route', 'id')
                    ->required(),
                Select::make('aircraft_id')
                    ->relationship('aircraft', 'id')
                    ->required(),
                Select::make('company_id')
                    ->relationship('company', 'name')
                    ->required(),
                TextInput::make('flight_number')
                    ->required(),
                DatePicker::make('flight_date')
                    ->required(),
                DateTimePicker::make('scheduled_departure')
                    ->required(),
                DateTimePicker::make('scheduled_arrival')
                    ->required(),
                DateTimePicker::make('actual_departure'),
                DateTimePicker::make('actual_arrival'),
                TextInput::make('status')
                    ->required()
                    ->default('scheduled'),
                TextInput::make('delay_minutes')
                    ->required()
                    ->numeric()
                    ->default(0),
                Textarea::make('notes')
                    ->columnSpanFull(),
                TextInput::make('economy_capacity')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('premium_economy_capacity')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('business_capacity')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('first_capacity')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('economy_booked')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('premium_economy_booked')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('business_booked')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('first_booked')
                    ->required()
                    ->numeric()
                    ->default(0),
                Select::make('origin_airport_id')
                    ->relationship('originAirport', 'name'),
                Select::make('destination_airport_id')
                    ->relationship('destinationAirport', 'name'),
            ]);
    }
}
