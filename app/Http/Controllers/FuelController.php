<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\FuelContract;
use App\Models\FuelPrice;
use App\Services\FuelContractService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FuelController extends Controller
{
    protected $fuelService;

    public function __construct(FuelContractService $fuelService)
    {
        $this->fuelService = $fuelService;
    }

    /**
     * Display fuel management dashboard
     */
    public function index(Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $currentPrice = FuelPrice::getCurrentPrice();
        $currentContract = $this->fuelService->getCurrentContract($company);
        $contractHistory = $this->fuelService->getContractHistory($company);
        $priceHistory = FuelPrice::getPriceHistory(90); // Last 3 months
        $trend = FuelPrice::getPriceTrend(30); // 30-day trend
        $recommendations = $this->fuelService->getRecommendations($company);
        $canHaveNewContract = $this->fuelService->canHaveNewContract($company);
        
        // Get fuel usage data for the current contract period
        $fuelUsage = collect();
        if ($currentContract) {
            $fuelUsage = \App\Models\FuelUsage::where('company_id', $company->id)
                ->whereBetween('usage_date', [$currentContract->start_date, $currentContract->end_date])
                ->orderBy('usage_date', 'desc')
                ->get();
        }

        return view('fuel.index', compact(
            'company',
            'currentPrice',
            'currentContract',
            'contractHistory',
            'priceHistory',
            'trend',
            'recommendations',
            'canHaveNewContract',
            'fuelUsage'
        ));
    }

    /**
     * Show available contract offers
     */
    public function offers(Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        if (!$this->fuelService->canHaveNewContract($company)) {
            return redirect()->route('companies.fuel.index', $company)
                ->with('error', 'You already have an active fuel contract. Only one contract is allowed at a time.');
        }

        $offers = $this->fuelService->getAvailableOffers();
        $currentPrice = FuelPrice::getCurrentPrice();
        $monthlyConsumption = $this->fuelService->estimateMonthlyFuelConsumption($company);

        return view('fuel.offers', compact(
            'company',
            'offers',
            'currentPrice',
            'monthlyConsumption'
        ));
    }

    /**
     * Show the form for creating a new contract
     */
    public function create(Company $company, Request $request)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        if (!$this->fuelService->canHaveNewContract($company)) {
            return redirect()->route('companies.fuel.index', $company)
                ->with('error', 'You already have an active fuel contract.');
        }

        $contractLength = (int) $request->get('length');
        $offers = $this->fuelService->getAvailableOffers();
        $selectedOffer = collect($offers)->firstWhere('months', $contractLength);

        if (!$selectedOffer) {
            return redirect()->route('companies.fuel.offers', $company)
                ->with('error', 'Invalid contract length selected.');
        }

        return view('fuel.create', compact(
            'company',
            'selectedOffer'
        ));
    }

    /**
     * Store a newly created contract
     */
    public function store(Request $request, Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        if (!$this->fuelService->canHaveNewContract($company)) {
            return redirect()->route('companies.fuel.index', $company)
                ->with('error', 'You already have an active fuel contract.');
        }

                $validated = $request->validate([
            'contract_length_months' => ['required', 'integer', Rule::in(array_keys(FuelContract::CONTRACT_LENGTHS))],
            'price_per_ton' => 'required|numeric|min:0.01|max:10000',
            'supplier_name' => ['required', 'string', Rule::in(array_keys(FuelContract::SUPPLIERS))],
            'start_date' => 'required|date|after_or_equal:today',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            // Add company_id to the validated data
            $validated['company_id'] = $company->id;
            
            $contract = $this->fuelService->createContract($validated);

            return redirect()->route('companies.fuel.index', $company)
                ->with('success', 'Fuel contract created successfully!');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified contract
     */
    public function show(Company $company, FuelContract $contract)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        if ($contract->company_id !== $company->id) {
            abort(404);
        }

        $currentPrice = FuelPrice::getCurrentPrice();

        return view('fuel.show', compact(
            'company',
            'contract',
            'currentPrice'
        ));
    }

    /**
     * Cancel an active contract
     */
    public function cancel(Company $company, FuelContract $contract)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        if ($contract->company_id !== $company->id) {
            abort(404);
        }

        if (!$contract->is_active) {
            return redirect()->route('companies.fuel.show', [$company, $contract])
                ->with('error', 'Only active contracts can be cancelled.');
        }

        try {
            $contract->update(['status' => 'cancelled']);

            return redirect()->route('companies.fuel.index', $company)
                ->with('success', 'Fuel contract cancelled successfully.');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Show price history chart
     */
    public function prices(Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $currentPrice = FuelPrice::getCurrentPrice();
        $priceHistory = FuelPrice::getPriceHistory(365); // Last year
        $trend = FuelPrice::getPriceTrend(30); // Last 30 days

        return view('fuel.prices', compact(
            'company',
            'currentPrice',
            'priceHistory',
            'trend'
        ));
    }
}
