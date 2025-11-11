<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\FareBucket;
use App\Models\ScheduledFlight;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FlightBookingController extends Controller
{
    /**
     * Show booking selection page - user selects which company to book with
     */
    public function selectCompany(Request $request, ScheduledFlight $flight, FareBucket $fareBucket)
    {
        $request->validate([
            'passengers' => 'required|integer|min:1|max:9',
        ]);

        $passengers = (int) $request->passengers;
        
        // Load flight relationships
        $flight->load(['route.originAirport', 'route.destinationAirport', 'route.company']);
        
        // Verify fare bucket availability
        if (!$fareBucket->hasAvailability($passengers)) {
            return redirect()->back()->with('error', 'This fare bucket no longer has enough seats available.');
        }

        // Get user's companies
        $userCompanies = Auth::user()->companies()->with(['homeAirport'])->get();
        
        if ($userCompanies->isEmpty()) {
            return redirect()->route('companies.create')
                ->with('error', 'You need to create a company before booking flights.');
        }

        $totalCost = $fareBucket->price_usd * $passengers;

        return view('flight-booking.select-company', compact(
            'flight', 
            'fareBucket', 
            'passengers', 
            'userCompanies', 
            'totalCost'
        ));
    }

    /**
     * Process the flight booking
     */
    public function book(Request $request, ScheduledFlight $flight, FareBucket $fareBucket)
    {
        $request->validate([
            'company_id' => 'required|exists:companies,id',
            'passengers' => 'required|integer|min:1|max:9',
        ]);

        $companyId = $request->company_id;
        $passengers = (int) $request->passengers;
        
        // Verify user owns this company
        $company = Auth::user()->companies()->findOrFail($companyId);
        
        // Load flight relationships
        $flight->load(['route.company']);
        $operatingAirline = $flight->route->company;
        
        // Verify fare bucket and flight availability
        if (!$fareBucket->hasAvailability($passengers)) {
            throw ValidationException::withMessages([
                'passengers' => 'This fare bucket no longer has enough seats available.'
            ]);
        }

        if (!$flight->hasSeatsAvailable($fareBucket->seat_class, $passengers)) {
            throw ValidationException::withMessages([
                'passengers' => 'This flight no longer has enough seats available in ' . $fareBucket->seat_class_label . ' class.'
            ]);
        }

        $totalCost = $fareBucket->price_usd * $passengers;

        // Check if company has sufficient funds
        if ($company->balance < $totalCost) {
            throw ValidationException::withMessages([
                'company_id' => 'Insufficient funds. Required: $' . number_format($totalCost, 2) . ', Available: $' . number_format($company->balance, 2)
            ]);
        }

        // Don't allow booking on own flights
        if ($company->id === $operatingAirline->id) {
            throw ValidationException::withMessages([
                'company_id' => 'You cannot book tickets on your own flights.'
            ]);
        }

        DB::transaction(function () use ($flight, $fareBucket, $passengers, $company, $operatingAirline, $totalCost) {
            // Book the seats using fare bucket system
            $booking = $flight->bookSeatsInBucket($fareBucket, $passengers);
            
            // Record transactions (these handle balance changes automatically)
            // Record transaction for buyer (expense)
            $company->recordTransaction(
                'expense',
                'passenger_revenue',
                $totalCost,
                "Purchased {$passengers} ticket(s) on {$operatingAirline->name} flight {$flight->flight_number} ({$flight->route->routeCode})",
                [
                    'flight_id' => $flight->id,
                    'flight_number' => $flight->flight_number,
                    'route' => $flight->route->routeCode,
                    'fare_bucket' => $fareBucket->bucket_code,
                    'passengers' => $passengers,
                    'price_per_ticket' => $fareBucket->price_usd,
                    'operating_airline' => $operatingAirline->name,
                    'operating_airline_id' => $operatingAirline->id,
                    'flight_date' => $flight->flight_date->format('Y-m-d'),
                    'departure_time' => $flight->scheduled_departure->format('H:i'),
                ]
            );
            
            // Record transaction for seller (income)
            $operatingAirline->recordTransaction(
                'income',
                'passenger_revenue',
                $totalCost,
                "Sold {$passengers} ticket(s) to {$company->name} on flight {$flight->flight_number} ({$flight->route->routeCode})",
                [
                    'flight_id' => $flight->id,
                    'flight_number' => $flight->flight_number,
                    'route' => $flight->route->routeCode,
                    'fare_bucket' => $fareBucket->bucket_code,
                    'passengers' => $passengers,
                    'price_per_ticket' => $fareBucket->price_usd,
                    'buyer_company' => $company->name,
                    'buyer_company_id' => $company->id,
                    'flight_date' => $flight->flight_date->format('Y-m-d'),
                    'departure_time' => $flight->scheduled_departure->format('H:i'),
                ]
            );
        });

        return redirect()->route('companies.show', $company)
            ->with('success', "Successfully booked {$passengers} ticket(s) on {$operatingAirline->name} flight {$flight->flight_number} for $" . number_format($totalCost, 2) . "!");
    }
}
