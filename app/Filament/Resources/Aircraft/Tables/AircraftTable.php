<?php

namespace App\Filament\Resources\Aircraft\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AircraftTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('company_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('base_type_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('registration')
                    ->searchable(),
                TextColumn::make('purchase_price')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('current_airport_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('status')
                    ->searchable(),
                IconColumn::make('for_sale')
                    ->boolean(),
                TextColumn::make('sale_price')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('ownership_type')
                    ->searchable(),
                TextColumn::make('weekly_lease_rate')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('lease_start_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('lease_end_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('next_payment_due')
                    ->date()
                    ->sortable(),
                TextColumn::make('lease_term_weeks')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('seat_map_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('current_scheduled_flight_id')
                    ->numeric()
                    ->sortable(),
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
