<?php

namespace App\Filament\Resources\FareStructures\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Section;
use Filament\Schemas\Schema;

class FareStructureForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Basic Information')
                    ->schema([
                        Select::make('company_id')
                            ->relationship('company', 'name')
                            ->required(),
                        TextInput::make('name'),
                        Textarea::make('description')
                            ->columnSpanFull(),
                        Toggle::make('is_active')
                            ->required(),
                        Toggle::make('is_template')
                            ->required(),
                        TextInput::make('template_name'),
                    ]),

                Section::make('Route Configuration')
                    ->schema([
                        TextInput::make('route_type')
                            ->required()
                            ->default('point_to_point'),
                        Toggle::make('allows_stopovers')
                            ->required(),
                        TextInput::make('max_stopovers')
                            ->numeric(),
                        Textarea::make('route_restrictions')
                            ->columnSpanFull(),
                    ]),

                Section::make('Airport Selection')
                    ->description('Select origin and destination airports. You can choose multiple airports for each.')
                    ->schema([
                        Select::make('origin_airports')
                            ->relationship('originAirports', 'name')
                            ->multiple()
                            ->preload()
                            ->searchable()
                            ->label('Origin Airports')
                            ->helperText('Select one or more origin airports')
                            ->required(function ($get) {
                                // Required if legacy fields are not filled
                                return empty($get('origin_airport_id'));
                            })
                            ->rules(['required_without:origin_airport_id']),
                        Select::make('destination_airports')
                            ->relationship('destinationAirports', 'name')
                            ->multiple()
                            ->preload()
                            ->searchable()
                            ->label('Destination Airports')
                            ->helperText('Select one or more destination airports')
                            ->required(function ($get) {
                                // Required if legacy fields are not filled
                                return empty($get('destination_airport_id'));
                            })
                            ->rules(['required_without:destination_airport_id']),

                        // Legacy single airport fields (for backward compatibility)
                        Select::make('origin_airport_id')
                            ->relationship('originAirport', 'name')
                            ->label('Origin Airport (Legacy)')
                            ->helperText('Use the multi-select above for new fare structures')
                            ->rules(['required_without:origin_airports']),
                        Select::make('destination_airport_id')
                            ->relationship('destinationAirport', 'name')
                            ->label('Destination Airport (Legacy)')
                            ->helperText('Use the multi-select above for new fare structures')
                            ->rules(['required_without:destination_airports']),
                    ]),
            ]);
    }
}
