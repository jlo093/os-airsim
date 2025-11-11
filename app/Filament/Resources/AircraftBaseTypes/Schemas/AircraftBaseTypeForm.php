<?php

namespace App\Filament\Resources\AircraftBaseTypes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Section;
use Filament\Schemas\Schema;
use App\Models\AircraftManufacturer;

class AircraftBaseTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Basic Information')
                    ->schema([
                        Select::make('manufacturer_id')
                            ->label('Manufacturer')
                            ->relationship('manufacturer', 'name')
                            ->required()
                            ->searchable()
                            ->preload(),
                        TextInput::make('model_name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('iata_code')
                            ->label('IATA Code')
                            ->required()
                            ->maxLength(3),
                        TextInput::make('icao_code')
                            ->label('ICAO Code')
                            ->required()
                            ->maxLength(4),
                    ])
                    ->columns(2),

                Section::make('Image')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('image')
                            ->collection('images')
                            ->image()
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                '16:9',
                                '4:3',
                                '1:1',
                            ])
                            ->maxSize(5120)
                            ->helperText('Upload an image of the aircraft. Max size: 5MB'),
                    ]),

                Section::make('Technical Specifications')
                    ->schema([
                        TextInput::make('passenger_capacity')
                            ->required()
                            ->numeric()
                            ->minValue(1),
                        TextInput::make('range_nm')
                            ->label('Range (NM)')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->suffix('nm'),
                        TextInput::make('fuel_consumption_per_hour')
                            ->label('Fuel Consumption/Hour')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->step(0.01)
                            ->suffix('kg/h'),
                        TextInput::make('mtow_tonnes')
                            ->label('MTOW (Tonnes)')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->step(0.1)
                            ->suffix('t'),
                    ])
                    ->columns(2),

                Section::make('Commercial Information')
                    ->schema([
                        TextInput::make('list_price')
                            ->label('List Price')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->prefix('$'),
                        TextInput::make('construction_start_year')
                            ->label('Production Start Year')
                            ->required()
                            ->numeric()
                            ->minValue(1900)
                            ->maxValue(date('Y')),
                        TextInput::make('construction_end_year')
                            ->label('Production End Year')
                            ->numeric()
                            ->minValue(1900)
                            ->maxValue(date('Y'))
                            ->helperText('Leave empty if still in production'),
                    ])
                    ->columns(3),
            ]);
    }
}
