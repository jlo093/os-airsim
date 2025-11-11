<?php

namespace App\Filament\Resources\AircraftBaseTypes\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Table;

class AircraftBaseTypesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('image')
                    ->collection('images')
                    ->height(40)
                    ->width(60)
                    ->defaultImageUrl(url('/placeholder-aircraft.png'))
                    ->toggleable(),
                TextColumn::make('manufacturer.name')
                    ->label('Manufacturer')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('model_name')
                    ->label('Model')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('iata_code')
                    ->label('IATA')
                    ->searchable(),
                TextColumn::make('icao_code')
                    ->label('ICAO')
                    ->searchable(),
                TextColumn::make('passenger_capacity')
                    ->label('Seats')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('range_nm')
                    ->label('Range (NM)')
                    ->numeric()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('fuel_consumption_per_hour')
                    ->label('Fuel (kg/h)')
                    ->numeric()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('list_price')
                    ->label('Price')
                    ->money('USD')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('construction_start_year')
                    ->label('Production Start')
                    ->numeric()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('construction_end_year')
                    ->label('Production End')
                    ->numeric()
                    ->sortable()
                    ->toggleable()
                    ->placeholder('In Production'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
