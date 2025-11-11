<?php

namespace App\Filament\Resources\Aircraft\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AircraftForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('company_id')
                    ->required()
                    ->numeric(),
                TextInput::make('base_type_id')
                    ->required()
                    ->numeric(),
                TextInput::make('registration')
                    ->required(),
                TextInput::make('purchase_price')
                    ->required()
                    ->numeric(),
                TextInput::make('current_airport_id')
                    ->required()
                    ->numeric(),
                TextInput::make('status')
                    ->required()
                    ->default('on_ground'),
                Toggle::make('for_sale')
                    ->required(),
                TextInput::make('sale_price')
                    ->numeric(),
                TextInput::make('ownership_type')
                    ->required()
                    ->default('purchased'),
                TextInput::make('weekly_lease_rate')
                    ->numeric(),
                DatePicker::make('lease_start_date'),
                DatePicker::make('lease_end_date'),
                DatePicker::make('next_payment_due'),
                TextInput::make('lease_term_weeks')
                    ->numeric(),
                TextInput::make('seat_map_id')
                    ->numeric(),
                TextInput::make('current_scheduled_flight_id')
                    ->numeric(),
            ]);
    }
}
