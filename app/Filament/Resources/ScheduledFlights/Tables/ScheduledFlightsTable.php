<?php

namespace App\Filament\Resources\ScheduledFlights\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Notifications\Notification;
use App\Models\ScheduledFlight;
use App\Services\AccountingService;

class ScheduledFlightsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('route.id')
                    ->searchable(),
                TextColumn::make('aircraft.id')
                    ->searchable(),
                TextColumn::make('company.name')
                    ->searchable(),
                TextColumn::make('flight_number')
                    ->searchable(),
                TextColumn::make('flight_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('scheduled_departure')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('scheduled_arrival')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('actual_departure')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('actual_arrival')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('status')
                    ->searchable(),
                TextColumn::make('delay_minutes')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('economy_capacity')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('premium_economy_capacity')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('business_capacity')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('first_capacity')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('economy_booked')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('premium_economy_booked')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('business_booked')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('first_booked')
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
                TextColumn::make('originAirport.name')
                    ->searchable(),
                TextColumn::make('destinationAirport.name')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('cancel')
                    ->label('Cancel Flight')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (ScheduledFlight $record) => in_array($record->status, ['scheduled', 'delayed']))
                    ->requiresConfirmation()
                    ->modalHeading('Cancel Flight')
                    ->modalDescription(fn (ScheduledFlight $record) => 
                        sprintf(
                            "Are you sure you want to cancel flight %s? All passenger bookings will be refunded (\$%s) plus EU compensation (\£%s for %s distance) will be deducted from the airline's balance. Total cost: \$%s",
                            $record->flight_number,
                            number_format($record->income_breakdown['total'], 2),
                            number_format($record->total_compensation, 2),
                            strtolower($record->compensation_tier),
                            number_format($record->income_breakdown['total'] + $record->total_compensation, 2)
                        )
                    )
                    ->modalSubmitActionLabel('Yes, Cancel Flight')
                    ->action(function (ScheduledFlight $record) {
                        try {
                            self::cancelFlightWithRefunds($record);
                            
                            Notification::make()
                                ->title('Flight Cancelled')
                                ->body("Flight {$record->flight_number} has been cancelled. Refunds (\${$record->income_breakdown['total']}) and EU compensation (\£{$record->total_compensation}) have been processed.")
                                ->success()
                                ->send();
                        } catch (\Exception $e) {
                            Notification::make()
                                ->title('Cancellation Failed')
                                ->body('Failed to cancel flight: ' . $e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    /**
     * Cancel a scheduled flight and process refunds for all bookings
     */
    private static function cancelFlightWithRefunds(ScheduledFlight $flight): void
    {
        if (!in_array($flight->status, ['scheduled', 'delayed'])) {
            throw new \InvalidArgumentException('Only scheduled or delayed flights can be cancelled.');
        }

        $accountingService = app(AccountingService::class);
        $totalRefunds = 0;
        $totalCompensation = 0;
        
        // Process refunds for all fare bucket bookings
        $bookings = $flight->fareBucketBookings()->with('fareBucket')->get();
        
        foreach ($bookings as $booking) {
            if ($booking->total_revenue > 0) {
                // Record refund expense for the airline
                $accountingService->expense(
                    $flight->company,
                    'passenger_refunds',
                    (float) $booking->total_revenue,
                    sprintf(
                        'Passenger refund for cancelled flight %s%s %s→%s on %s (bucket %s, %d passengers)',
                        $flight->company->iata_code ?? strtoupper(substr($flight->company->name, 0, 2)),
                        $flight->flight_number,
                        ($flight->originAirport ?? $flight->route?->originAirport)?->iata_code,
                        ($flight->destinationAirport ?? $flight->route?->destinationAirport)?->iata_code,
                        $flight->flight_date->format('Y-m-d'),
                        $booking->fareBucket->bucket_code,
                        $booking->passengers_booked
                    ),
                    'scheduled_flight',
                    $flight->id,
                    [
                        'seat_class' => $booking->fareBucket->seat_class,
                        'fare_bucket_id' => $booking->fare_bucket_id,
                        'passengers' => $booking->passengers_booked,
                        'refund_amount' => (float) $booking->total_revenue,
                        'original_booking_id' => $booking->id,
                        'cancellation_reason' => 'flight_cancelled_admin'
                    ]
                );

                // Record compensation expense for the airline
                $compensationAmount = $booking->passengers_booked * $flight->compensation_per_passenger;
                if ($compensationAmount > 0) {
                    $accountingService->expense(
                        $flight->company,
                        'passenger_compensation',
                        $compensationAmount,
                        sprintf(
                            'Passenger compensation for cancelled flight %s%s %s→%s on %s (%s, %d passengers × £%.0f)',
                            $flight->company->iata_code ?? strtoupper(substr($flight->company->name, 0, 2)),
                            $flight->flight_number,
                            ($flight->originAirport ?? $flight->route?->originAirport)?->iata_code,
                            ($flight->destinationAirport ?? $flight->route?->destinationAirport)?->iata_code,
                            $flight->flight_date->format('Y-m-d'),
                            $flight->compensation_tier,
                            $booking->passengers_booked,
                            $flight->compensation_per_passenger
                        ),
                        'scheduled_flight',
                        $flight->id,
                        [
                            'seat_class' => $booking->fareBucket->seat_class,
                            'fare_bucket_id' => $booking->fare_bucket_id,
                            'passengers' => $booking->passengers_booked,
                            'compensation_per_passenger' => $flight->compensation_per_passenger,
                            'total_compensation' => $compensationAmount,
                            'flight_distance_km' => $flight->getFlightDistanceKm(),
                            'compensation_tier' => $flight->compensation_tier,
                            'original_booking_id' => $booking->id,
                            'cancellation_reason' => 'flight_cancelled_admin'
                        ]
                    );
                    $totalCompensation += $compensationAmount;
                }

                $totalRefunds += $booking->total_revenue;
            }
        }

        // Update flight status to cancelled
        $flight->update(['status' => ScheduledFlight::CANCELLED]);
        
        // If aircraft is currently assigned to this flight, clear the assignment
        if ($flight->aircraft && $flight->aircraft->current_scheduled_flight_id === $flight->id) {
            $flight->aircraft->update(['current_scheduled_flight_id' => null]);
        }

        \Log::info('Flight cancelled with refunds and compensation processed', [
            'flight_id' => $flight->id,
            'flight_number' => $flight->flight_number,
            'company_id' => $flight->company_id,
            'total_refunds' => $totalRefunds,
            'total_compensation' => $totalCompensation,
            'compensation_per_passenger' => $flight->compensation_per_passenger,
            'flight_distance_km' => $flight->getFlightDistanceKm(),
            'compensation_tier' => $flight->compensation_tier,
            'total_passengers' => $flight->total_booked,
            'bookings_processed' => $bookings->count(),
            'cancelled_via' => 'filament_admin',
        ]);
    }
}
