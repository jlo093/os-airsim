<?php

namespace App\Http\Controllers;

use App\Models\Aircraft;
use App\Models\Company;
use App\Models\ScheduledFlight;
use App\Services\AccountingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ScheduledFlightController extends Controller
{
    public function index(Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $startDate = request('start_date', Carbon::today()->format('Y-m-d'));
        $endDate = request('end_date', Carbon::today()->addDays(7)->format('Y-m-d'));
        $aircraftId = request('aircraft_id');
        $status = request('status');

        $query = ScheduledFlight::with(['originAirport', 'destinationAirport', 'aircraft.baseType'])
            ->forCompany($company->id)
            ->whereBetween('flight_date', [$startDate, $endDate])
            ->orderBy('scheduled_departure');

        if ($aircraftId) {
            $query->forAircraft($aircraftId);
        }

        if ($status) {
            $query->where('status', $status);
        }

        $scheduledFlights = $query->paginate(20)->withQueryString();

        $aircraft = $company->aircraft()->with('baseType')->orderBy('registration')->get();

        $stats = [
            'total' => ScheduledFlight::forCompany($company->id)->whereBetween('flight_date', [$startDate, $endDate])->count(),
            'scheduled' => ScheduledFlight::forCompany($company->id)->whereBetween('flight_date', [$startDate, $endDate])->where('status', 'scheduled')->count(),
            'delayed' => ScheduledFlight::forCompany($company->id)->whereBetween('flight_date', [$startDate, $endDate])->where('status', 'delayed')->count(),
            'cancelled' => ScheduledFlight::forCompany($company->id)->whereBetween('flight_date', [$startDate, $endDate])->where('status', 'cancelled')->count(),
            'completed' => ScheduledFlight::forCompany($company->id)->whereBetween('flight_date', [$startDate, $endDate])->where('status', 'completed')->count(),
        ];

        return view('scheduled-flights.index', compact(
            'company',
            'scheduledFlights', 
            'aircraft',
            'stats',
            'startDate',
            'endDate',
            'aircraftId', 
            'status'
        ));
    }

    public function aircraft(Company $company, Aircraft $aircraft)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        if ($aircraft->company_id !== $company->id) {
            abort(403, 'This aircraft does not belong to the specified company.');
        }

        $startDate = request('start_date', Carbon::today()->format('Y-m-d'));
        $endDate = request('end_date', Carbon::today()->addDays(6)->format('Y-m-d')); // Default to 7-day view
        
        // For week view, ensure we have exactly 7 days
        $weekStartDate = Carbon::parse($startDate)->startOfDay();
        $weekEndDate = $weekStartDate->copy()->addDays(6)->endOfDay();

        $scheduledFlights = ScheduledFlight::with(['originAirport', 'destinationAirport'])
            ->forAircraft($aircraft->id)
            ->where('flight_date', '>=', $weekStartDate)
            ->where('flight_date', '<', $weekEndDate->copy()->addDay())
            ->orderBy('scheduled_departure')
            ->get();

        // Group flights by date for week view
        $weekSchedule = collect();
        for ($date = $weekStartDate->copy(); $date->lte($weekEndDate); $date->addDay()) {
            $dayScheduledFlights = $scheduledFlights->filter(function ($flight) use ($date) {
                return $flight->flight_date->isSameDay($date);
            });

            // Only scheduled flights are shown in the UI timeline
            $allDayFlights = $dayScheduledFlights
                ->map(function ($flight) {
                    $flight->flight_type = 'scheduled';
                    return $flight;
                })
                ->sortBy('scheduled_departure');

            $weekSchedule->push([
                'date' => $date->copy(),
                'flights' => $allDayFlights
            ]);
        }

        $upcomingFlights = ScheduledFlight::with(['originAirport', 'destinationAirport'])
            ->forAircraft($aircraft->id)
            ->upcoming()
            ->orderBy('scheduled_departure')
            ->limit(5)
            ->get();

        $stats = [
            'total_flights' => ScheduledFlight::forAircraft($aircraft->id)->whereBetween('flight_date', [$weekStartDate, $weekEndDate])->count(),
            'upcoming' => ScheduledFlight::forAircraft($aircraft->id)->upcoming()->count(),
            'completed' => ScheduledFlight::forAircraft($aircraft->id)->where('status', 'completed')->count(),
            'total_flight_hours' => $this->calculateTotalFlightHours($aircraft, $weekStartDate->format('Y-m-d'), $weekEndDate->format('Y-m-d')),
        ];

        return view('scheduled-flights.aircraft', compact(
            'company',
            'aircraft',
            'scheduledFlights',
            'upcomingFlights',
            'weekSchedule',
            'stats',
            'startDate',
            'endDate',
            'weekStartDate',
            'weekEndDate'
        ));
    }

    public function update(Request $request, Company $company, ScheduledFlight $scheduledFlight)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        if ($scheduledFlight->company_id !== $company->id) {
            abort(403, 'This scheduled flight does not belong to the specified company.');
        }

        $request->validate([
            'status' => 'required|in:scheduled,delayed,cancelled,completed',
            'delay_minutes' => 'nullable|integer|min:0|max:1440',
            'notes' => 'nullable|string|max:1000',
        ]);

        $scheduledFlight->update([
            'status' => $request->status,
            'delay_minutes' => $request->delay_minutes ?? 0,
            'notes' => $request->notes,
        ]);

        return back()->with('success', 'Flight status updated successfully.');
    }

    public function show(Company $company, ScheduledFlight $scheduledFlight)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        if ($scheduledFlight->company_id !== $company->id) {
            abort(403, 'This scheduled flight does not belong to the specified company.');
        }

        $scheduledFlight->load([
            'originAirport.fees',
            'originAirport.runways',
            'destinationAirport.fees',
            'destinationAirport.runways',
            'aircraft.baseType.manufacturer'
        ]);

        // Calculate financial data
        $airportFees = $scheduledFlight->airport_fees;
        $incomeBreakdown = $scheduledFlight->income_breakdown;
        $profitLoss = $scheduledFlight->profit_loss;

        // Check runway compatibility
        $originRunwayCompatible = $scheduledFlight->originAirport->canAccommodateAircraft($scheduledFlight->aircraft->baseType);
        $destinationRunwayCompatible = $scheduledFlight->destinationAirport->canAccommodateAircraft($scheduledFlight->aircraft->baseType);
        $runwayCompatible = $originRunwayCompatible && $destinationRunwayCompatible;

        return view('scheduled-flights.show', compact(
            'company',
            'scheduledFlight',
            'airportFees',
            'incomeBreakdown',
            'profitLoss',
            'runwayCompatible',
            'originRunwayCompatible',
            'destinationRunwayCompatible'
        ));
    }

    private function calculateTotalFlightHours(Aircraft $aircraft, string $startDate, string $endDate): float
    {
        $flights = ScheduledFlight::with('route')
            ->forAircraft($aircraft->id)
            ->whereBetween('flight_date', [$startDate, $endDate])
            ->where('status', 'completed')
            ->get();

        $totalMinutes = $flights->sum(function ($flight) {
            return $flight->scheduled_departure->diffInMinutes($flight->scheduled_arrival);
        });

        return round($totalMinutes / 60, 1);
    }

    /**
     * Cancel a scheduled flight and process refunds for all bookings
     */
    public function cancel(Company $company, ScheduledFlight $scheduledFlight)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        if ($scheduledFlight->company_id !== $company->id) {
            abort(403, 'This scheduled flight does not belong to the specified company.');
        }

        try {
            $this->cancelFlightWithRefunds($scheduledFlight);
            
            return redirect()->route('companies.scheduled-flights.show', [$company, $scheduledFlight])
                ->with('success', "Flight {$scheduledFlight->flight_number} has been cancelled successfully. All passenger refunds have been processed and deducted from your airline's balance.");
        } catch (\Exception $e) {
            return redirect()->route('companies.scheduled-flights.show', [$company, $scheduledFlight])
                ->with('error', 'Failed to cancel flight: ' . $e->getMessage());
        }
    }

    /**
     * Cancel a scheduled flight and process refunds for all bookings
     */
    private function cancelFlightWithRefunds(ScheduledFlight $flight): void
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
                        'cancellation_reason' => 'flight_cancelled_by_player'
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
                            'cancellation_reason' => 'flight_cancelled_by_player'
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

        Log::info('Flight cancelled by player with refunds and compensation processed', [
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
            'cancelled_by' => auth()->id(),
        ]);
    }
}