<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\FuelPrice;
use App\Models\FuelHedgingContract;
use App\Models\FuelHedgingStrategy;
use App\Services\FuelHedgingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FuelHedgingController extends Controller
{
    protected FuelHedgingService $hedgingService;

    public function __construct(FuelHedgingService $hedgingService)
    {
        $this->hedgingService = $hedgingService;
    }

    /**
     * Display the fuel hedging dashboard
     */
    public function index(Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $portfolio = $this->hedgingService->getPortfolioSummary($company);
        $activeContracts = $company->fuelHedgingContracts()->where('status', 'active')->with('transactions')->get();
        $expiredContracts = $company->fuelHedgingContracts()->where('status', 'expired')->with('transactions')->get();
        $currentPrices = $this->getCurrentFuelPrices();
        $recommendations = $this->hedgingService->getHedgingRecommendations($company);

        return view('fuel-hedging.index', compact(
            'company',
            'portfolio',
            'activeContracts',
            'expiredContracts',
            'currentPrices',
            'recommendations'
        ));
    }

    /**
     * Show the form for creating a new hedging contract
     */
    public function create(Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $contractTypes = FuelHedgingContract::CONTRACT_TYPES;
        $fuelTypes = FuelPrice::FUEL_TYPES;
        $regions = FuelPrice::REGIONS;
        $optionTypes = FuelHedgingContract::OPTION_TYPES;
        $currentPrices = $this->getCurrentFuelPrices();
        $strategies = $company->fuelHedgingStrategies()->where('is_active', true)->get();

        return view('fuel-hedging.create', compact(
            'company',
            'contractTypes',
            'fuelTypes',
            'regions',
            'optionTypes',
            'currentPrices',
            'strategies'
        ));
    }

    /**
     * Store a newly created hedging contract
     */
    public function store(Request $request, Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $validated = $request->validate([
            'contract_type' => 'required|in:' . implode(',', array_keys(FuelHedgingContract::CONTRACT_TYPES)),
            'fuel_type' => 'required|in:' . implode(',', array_keys(FuelPrice::FUEL_TYPES)),
            'region' => 'required|in:' . implode(',', array_keys(FuelPrice::REGIONS)),
            'quantity_kg' => 'required|numeric|min:1000|max:10000000',
            'hedged_price_per_kg' => 'required|numeric|min:0.01|max:10.00',
            'start_date' => 'required|date|after:today',
            'end_date' => 'required|date|after:start_date',
            'counterparty' => 'required|string|max:255',
            'strike_price' => 'nullable|numeric|min:0.01|max:10.00',
            'option_type' => 'nullable|in:' . implode(',', array_keys(FuelHedgingContract::OPTION_TYPES)),
            'premium_paid' => 'nullable|numeric|min:0|max:1000000',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            // Calculate contract values
            $totalValue = $validated['quantity_kg'] * $validated['hedged_price_per_kg'];
            $notionalValue = $totalValue;
            $marginRequirement = $totalValue * 0.1; // 10% margin requirement

            $contractData = array_merge($validated, [
                'company_id' => $company->id,
                'total_value' => $totalValue,
                'notional_value' => $notionalValue,
                'margin_requirement' => $marginRequirement,
                'status' => 'active',
                'unrealized_pnl' => 0,
                'realized_pnl' => 0,
            ]);

            $contract = $this->hedgingService->createContract($contractData);

            return redirect()->route('companies.fuel-hedging.show', [$company, $contract])
                ->with('success', 'Hedging contract created successfully!');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified hedging contract
     */
    public function show(Company $company, FuelHedgingContract $contract)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        if ($contract->company_id !== $company->id) {
            abort(403);
        }

        $transactions = $contract->transactions()->orderBy('transaction_date', 'desc')->get();
        $currentPrice = FuelPrice::getCurrentPrice($contract->fuel_type, $contract->region);
        $priceHistory = FuelPrice::getPriceHistory($contract->fuel_type, $contract->region, 90);

        return view('fuel-hedging.show', compact(
            'company',
            'contract',
            'transactions',
            'currentPrice',
            'priceHistory'
        ));
    }

    /**
     * Show the form for editing the specified hedging contract
     */
    public function edit(Company $company, FuelHedgingContract $contract)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        if ($contract->company_id !== $company->id) {
            abort(403);
        }

        if (!$contract->isActive()) {
            return back()->withErrors(['error' => 'Only active contracts can be edited']);
        }

        $contractTypes = FuelHedgingContract::CONTRACT_TYPES;
        $fuelTypes = FuelPrice::FUEL_TYPES;
        $regions = FuelPrice::REGIONS;
        $optionTypes = FuelHedgingContract::OPTION_TYPES;

        return view('fuel-hedging.edit', compact(
            'company',
            'contract',
            'contractTypes',
            'fuelTypes',
            'regions',
            'optionTypes'
        ));
    }

    /**
     * Update the specified hedging contract
     */
    public function update(Request $request, Company $company, FuelHedgingContract $contract)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        if ($contract->company_id !== $company->id) {
            abort(403);
        }

        if (!$contract->isActive()) {
            return back()->withErrors(['error' => 'Only active contracts can be updated']);
        }

        $validated = $request->validate([
            'counterparty' => 'required|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        $contract->update($validated);

        return redirect()->route('companies.fuel-hedging.show', [$company, $contract])
            ->with('success', 'Hedging contract updated successfully!');
    }

    /**
     * Settle the specified hedging contract
     */
    public function settle(Company $company, FuelHedgingContract $contract)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        if ($contract->company_id !== $company->id) {
            abort(403);
        }

        try {
            $result = $this->hedgingService->settleContract($contract);

            return redirect()->route('companies.fuel-hedging.index', $company)
                ->with('success', "Contract settled successfully! Settlement amount: $" . number_format($result['settlement_amount'], 2));

        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Display hedging strategies
     */
    public function strategies(Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $strategies = $company->fuelHedgingStrategies()->with('fuelHedgingContracts')->get();
        $activeStrategy = $company->fuelHedgingStrategies()->where('is_active', true)->first();

        return view('fuel-hedging.strategies', compact(
            'company',
            'strategies',
            'activeStrategy'
        ));
    }

    /**
     * Store a new hedging strategy
     */
    public function storeStrategy(Request $request, Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $validated = $request->validate([
            'strategy_name' => 'required|string|max:255|unique:fuel_hedging_strategies,strategy_name,NULL,id,company_id,' . $company->id,
            'strategy_type' => 'required|in:conservative,moderate,aggressive,dynamic',
            'description' => 'nullable|string|max:1000',
            'target_hedge_ratio' => 'required|numeric|min:0.1|max:1.0',
            'hedge_horizon_months' => 'required|integer|min:3|max:60',
            'max_hedge_ratio' => 'required|numeric|min:0.1|max:1.0|gte:target_hedge_ratio',
            'min_hedge_ratio' => 'required|numeric|min:0.0|max:1.0|lte:target_hedge_ratio',
            'risk_tolerance' => 'required|numeric|min:0.0|max:1.0',
            'budget_allocation' => 'required|numeric|min:0.01|max:0.5',
            'allowed_instruments' => 'required|array',
            'forbidden_instruments' => 'nullable|array',
            'effective_date' => 'required|date|after:today',
            'notes' => 'nullable|string|max:1000',
        ]);

        $validated['company_id'] = $company->id;
        $validated['allowed_instruments'] = json_encode($validated['allowed_instruments']);
        $validated['forbidden_instruments'] = json_encode($validated['forbidden_instruments'] ?? []);
        $validated['review_date'] = Carbon::parse($validated['effective_date'])->addMonths(6);

        FuelHedgingStrategy::create($validated);

        return redirect()->route('companies.fuel-hedging.strategies', $company)
            ->with('success', 'Hedging strategy created successfully!');
    }

    /**
     * Display hedging analytics and reports
     */
    public function analytics(Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $portfolio = $this->hedgingService->getPortfolioSummary($company);
        $currentPrices = $this->getCurrentFuelPrices();
        $recommendations = $this->hedgingService->getHedgingRecommendations($company);
        $priceHistory = FuelPrice::getPriceHistory('jet_a', 'global', 365);
        $priceForecast = FuelPrice::getPriceForecast('jet_a', 'global', 90);
        
        // Mark to market all contracts
        $markToMarket = $this->hedgingService->markToMarket($company);

        return view('fuel-hedging.analytics', compact(
            'company',
            'portfolio',
            'currentPrices',
            'recommendations',
            'priceHistory',
            'priceForecast',
            'markToMarket'
        ));
    }

    /**
     * Simulate hedging scenarios
     */
    public function simulate(Request $request, Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $validated = $request->validate([
            'scenarios' => 'required|array|min:1|max:5',
            'scenarios.*.name' => 'required|string|max:255',
            'scenarios.*.quantity_kg' => 'required|numeric|min:1000|max:10000000',
            'scenarios.*.hedge_price' => 'required|numeric|min:0.01|max:10.00',
            'scenarios.*.market_price' => 'required|numeric|min:0.01|max:10.00',
            'scenarios.*.contract_type' => 'required|in:' . implode(',', array_keys(FuelHedgingContract::CONTRACT_TYPES)),
        ]);

        $results = $this->hedgingService->simulateHedgingScenarios($company, $validated['scenarios']);

        return response()->json($results);
    }

    /**
     * Get current fuel prices for all regions
     */
    private function getCurrentFuelPrices(): array
    {
        $prices = [];
        
        foreach (FuelPrice::REGIONS as $regionKey => $regionName) {
            $prices[$regionKey] = FuelPrice::getCurrentPrice('jet_a', $regionKey);
        }
        
        return $prices;
    }
}
