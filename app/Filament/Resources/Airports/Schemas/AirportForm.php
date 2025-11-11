<?php

namespace App\Filament\Resources\Airports\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AirportForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('iata_code')
                    ->required(),
                TextInput::make('icao_code'),
                TextInput::make('city')
                    ->required(),
                TextInput::make('country_id')
                    ->required()
                    ->numeric(),
                TextInput::make('latitude')
                    ->numeric(),
                TextInput::make('longitude')
                    ->numeric(),
                TextInput::make('timezone'),
                TextInput::make('elevation_ft')
                    ->numeric(),
            ]);
    }
}
