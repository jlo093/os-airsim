<?php

namespace App\Http\Controllers;

use App\Models\Aircraft;
use App\Models\AircraftBaseType;
use App\Models\AircraftManufacturer;
use App\Models\Company;
use App\Services\AircraftLeaseService;
use App\Services\AircraftRegistrationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AircraftMarketController extends Controller
{
    public function __construct(protected AircraftLeaseService $leaseService)
    {
    }

    public function factoryIndex(Company $company): View
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $manufacturers = AircraftManufacturer::with(['headquartersAirport.country'])
            ->whereHas('aircraftBaseTypes', function ($query) {
                $query->whereNull('construction_end_year');
            })
            ->withCount(['aircraftBaseTypes' => function ($query) {
                $query->whereNull('construction_end_year');
            }])
            ->orderBy('name')
            ->get();

        return view('aircraft-market.factory', compact('company', 'manufacturers'));
    }

    public function factoryManufacturer(Company $company, AircraftManufacturer $manufacturer): View
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $availableAircraft = $manufacturer->aircraftBaseTypes()
            ->with(['manufacturer.headquartersAirport.country', 'crewRequirement'])
            ->whereNull('construction_end_year')
            ->orderBy('list_price')
            ->get();

        $availableAircraft->each(function ($aircraft) {
            $aircraft->lease_options = $this->leaseService->getLeaseTermOptions($aircraft->list_price);
        });

        return view('aircraft-market.factory-manufacturer', compact('company', 'manufacturer', 'availableAircraft'));
    }

    public function secondHandIndex(Company $company): View
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $availableAircraft = Aircraft::with(['baseType.manufacturer', 'baseType.crewRequirement', 'currentAirport.country', 'company'])
            ->where('for_sale', true)
            ->where('company_id', '!=', $company->id)
            ->where('status', 'on_ground')
            ->orderBy('sale_price')
            ->get();

        return view('aircraft-market.second-hand', compact('company', 'availableAircraft'));
    }

    public function purchaseFromFactory(Request $request, Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $request->validate([
            'base_type_id' => 'required|exists:aircraft_base_types,id',
        ]);

        $baseType = AircraftBaseType::with('manufacturer.headquartersAirport')->findOrFail($request->base_type_id);

        if (!$baseType->isInProduction()) {
            throw ValidationException::withMessages([
                'base_type_id' => 'This aircraft is no longer in production.'
            ]);
        }

        if ($company->balance < $baseType->list_price) {
            throw ValidationException::withMessages([
                'base_type_id' => 'Insufficient funds. Required: $' . number_format($baseType->list_price, 2) . ', Available: $' . number_format($company->balance, 2)
            ]);
        }

        DB::transaction(function () use ($company, $baseType) {
            // Generate automatic registration
            $registrationService = app(AircraftRegistrationService::class);
            $registration = $registrationService->generateRegistration($company->id);

            $aircraft = Aircraft::create([
                'company_id' => $company->id,
                'base_type_id' => $baseType->id,
                'registration' => $registration,
                'purchase_price' => $baseType->list_price,
                'current_airport_id' => $baseType->manufacturer->headquarters_airport_id,
                'status' => 'on_ground',
            ]);

            // Record transaction (this handles balance deduction automatically)
            $company->recordTransaction(
                'expense',
                'aircraft_purchase',
                $baseType->list_price,
                "Purchased {$baseType->full_name} ({$aircraft->registration}) from factory",
                [
                    'aircraft_id' => $aircraft->id,
                    'aircraft_type' => $baseType->full_name,
                    'registration' => $aircraft->registration,
                    'manufacturer' => $baseType->manufacturer->name
                ]
            );
        });

        return redirect()->route('aircraft-market.factory', $company)
            ->with('success', 'Aircraft purchased successfully! It has been delivered to ' . $baseType->manufacturer->headquartersAirport->name . '.');
    }

    public function leaseFromFactory(Request $request, Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $request->validate([
            'base_type_id' => 'required|exists:aircraft_base_types,id',
            'lease_term_weeks' => 'required|integer|min:26|max:208', // 6 months to 4 years
        ]);

        $baseType = AircraftBaseType::with('manufacturer.headquartersAirport')->findOrFail($request->base_type_id);

        if (!$baseType->isInProduction()) {
            throw ValidationException::withMessages([
                'base_type_id' => 'This aircraft is no longer in production.'
            ]);
        }

        $weeklyRate = $this->leaseService->calculateWeeklyLeaseRate($baseType->list_price, $request->lease_term_weeks);

        if ($company->balance < $weeklyRate) {
            throw ValidationException::withMessages([
                'lease_term_weeks' => 'Insufficient funds for first lease payment. Required: $' . number_format($weeklyRate, 2) . ', Available: $' . number_format($company->balance, 2)
            ]);
        }

        $registrationService = app(AircraftRegistrationService::class);
        $registration = $registrationService->generateRegistration($company->id);

        $this->leaseService->createLease(
            $baseType,
            $company,
            $registration,
            $request->lease_term_weeks
        );

        $termLabel = match($request->lease_term_weeks) {
            26 => '6 months',
            52 => '12 months',
            78 => '18 months',
            104 => '24 months',
            156 => '36 months',
            208 => '48 months',
            default => $request->lease_term_weeks . ' weeks'
        };

        return redirect()->route('aircraft-market.factory', $company)
            ->with('success', "Aircraft leased successfully for {$termLabel}! First payment of $" . number_format($weeklyRate, 2) . " has been charged. It has been delivered to " . $baseType->manufacturer->headquartersAirport->name . '.');
    }

    public function purchaseSecondHand(Request $request, Company $company, Aircraft $aircraft)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        if (!$aircraft->isAvailableForSale()) {
            return redirect()->back()->with('error', 'This aircraft is no longer available for purchase.');
        }

        if ($aircraft->company_id === $company->id) {
            return redirect()->back()->with('error', 'You cannot purchase your own aircraft.');
        }

        if ($company->balance < $aircraft->sale_price) {
            throw ValidationException::withMessages([
                'aircraft' => 'Insufficient funds. Required: $' . number_format($aircraft->sale_price, 2) . ', Available: $' . number_format($company->balance, 2)
            ]);
        }

        DB::transaction(function () use ($company, $aircraft) {
            $sellerCompany = $aircraft->company;
            $salePrice = $aircraft->sale_price;
            $aircraftType = $aircraft->baseType->full_name;
            $registration = $aircraft->registration;

            // Transfer aircraft ownership
            $aircraft->update([
                'company_id' => $company->id,
                'for_sale' => false,
                'sale_price' => null,
                'purchase_price' => $salePrice, // Update purchase price for new owner
            ]);

            // Record transactions (these handle balance changes automatically)
            $company->recordTransaction(
                'expense',
                'aircraft_purchase',
                $salePrice,
                "Purchased {$aircraftType} ({$registration}) from {$sellerCompany->name}",
                [
                    'aircraft_id' => $aircraft->id,
                    'aircraft_type' => $aircraftType,
                    'registration' => $registration,
                    'seller_company' => $sellerCompany->name,
                    'seller_company_id' => $sellerCompany->id
                ]
            );

            $sellerCompany->recordTransaction(
                'income',
                'aircraft_sale',
                $salePrice,
                "Sold {$aircraftType} ({$registration}) to {$company->name}",
                [
                    'aircraft_id' => $aircraft->id,
                    'aircraft_type' => $aircraftType,
                    'registration' => $registration,
                    'buyer_company' => $company->name,
                    'buyer_company_id' => $company->id
                ]
            );
        });

        return redirect()->route('companies.show', $company)
            ->with('success', 'Aircraft purchased successfully! It is located at ' . $aircraft->currentAirport->name . '.');
    }

    public function listForSale(Request $request, Company $company, Aircraft $aircraft)
    {
        if ($company->user_id !== auth()->id() || $aircraft->company_id !== $company->id) {
            abort(403, 'You do not have permission to access this aircraft.');
        }

        $request->validate([
            'sale_price' => 'required|numeric|min:1000000|max:1000000000',
        ]);

        if ($aircraft->status !== 'on_ground') {
            return redirect()->back()->with('error', 'Aircraft must be on ground to list for sale.');
        }

        $aircraft->update([
            'for_sale' => true,
            'sale_price' => $request->sale_price,
        ]);

        return redirect()->back()->with('success', 'Aircraft listed for sale successfully!');
    }

    public function removeFromSale(Company $company, Aircraft $aircraft)
    {
        if ($company->user_id !== auth()->id() || $aircraft->company_id !== $company->id) {
            abort(403, 'You do not have permission to access this aircraft.');
        }

        $aircraft->update([
            'for_sale' => false,
            'sale_price' => null,
        ]);

        return redirect()->back()->with('success', 'Aircraft removed from sale.');
    }

    public function terminateLease(Company $company, Aircraft $aircraft)
    {
        if ($company->user_id !== auth()->id() || $aircraft->company_id !== $company->id) {
            abort(403, 'You do not have permission to access this aircraft.');
        }

        if (!$aircraft->canBeTerminated()) {
            return redirect()->back()->with('error', 'This lease cannot be terminated.');
        }

        $this->leaseService->terminateLease($aircraft, 'Early termination by lessee');

        return redirect()->back()->with('success', 'Lease terminated successfully. Aircraft has been returned to the market.');
    }
}
