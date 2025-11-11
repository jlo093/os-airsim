<?php

namespace App\Services;

use App\Models\Company;
use App\Models\FuelPrice;
use App\Models\FuelHedgingContract;
use App\Models\FuelHedgingTransaction;
use App\Models\FuelHedgingStrategy;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FuelHedgingService
{
    /**
     * Create a new hedging contract
     */
    public function createContract(array $data): FuelHedgingContract
    {
        DB::beginTransaction();
        
        try {
            // Validate company has sufficient balance
            $company = Company::findOrFail($data['company_id']);
            $requiredAmount = $data['total_value'] + ($data['premium_paid'] ?? 0);
            
            if ($company->balance < $requiredAmount) {
                throw new \Exception("Insufficient balance. Required: $" . number_format($requiredAmount, 2) . ", Available: $" . number_format($company->balance, 2));
            }

            // Create the contract
            $contract = FuelHedgingContract::create($data);
            
            // Record company financial transaction and deduct funds
            $accountingService = app(\App\Services\AccountingService::class);
            $accountingService->expense(
                $company,
                'fuel_hedging',
                $requiredAmount,
                "Fuel hedging contract purchase - {$data['fuel_type']} ({$data['quantity_kg']}kg)"
            );
            
            // Record fuel hedging transaction
            $this->recordTransaction($contract, 'contract_purchase', $requiredAmount, $data);
            
            // Update contract P&L
            $this->updateContractPnL($contract);
            
            DB::commit();
            
            Log::info("Fuel hedging contract created", [
                'contract_id' => $contract->id,
                'company_id' => $contract->company_id,
                'type' => $contract->contract_type,
                'amount' => $requiredAmount
            ]);
            
            return $contract;
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Failed to create fuel hedging contract", [
                'error' => $e->getMessage(),
                'data' => $data
            ]);
            throw $e;
        }
    }

    /**
     * Settle a hedging contract
     */
    public function settleContract(FuelHedgingContract $contract): array
    {
        if (!$contract->isActive()) {
            throw new \Exception("Contract is not active and cannot be settled");
        }

        DB::beginTransaction();
        
        try {
            $currentPrice = FuelPrice::getCurrentPrice($contract->fuel_type, $contract->region);
            if (!$currentPrice) {
                throw new \Exception("Current fuel price not available for settlement");
            }

            $marketValue = $contract->calculateMarketValue();
            $settlementAmount = $this->calculateSettlementAmount($contract, $currentPrice->price_per_kg);
            
            // Update contract status
            $contract->update([
                'status' => 'settled',
                'settlement_date' => now(),
                'realized_pnl' => $settlementAmount,
                'unrealized_pnl' => 0
            ]);

            // Record company financial transaction for settlement
            $accountingService = app(\App\Services\AccountingService::class);
            $accountingService->income(
                $contract->company,
                'fuel_hedging',
                $settlementAmount,
                "Fuel hedging contract settlement - {$contract->fuel_type} ({$contract->quantity_kg}kg)"
            );
            
            // Record fuel hedging settlement transaction
            $this->recordTransaction($contract, 'settlement', $settlementAmount, [
                'market_price' => $currentPrice->price_per_kg,
                'settlement_type' => 'contract_expiry'
            ]);

            DB::commit();
            
            Log::info("Fuel hedging contract settled", [
                'contract_id' => $contract->id,
                'settlement_amount' => $settlementAmount,
                'market_price' => $currentPrice->price_per_kg
            ]);

            return [
                'contract_id' => $contract->id,
                'settlement_amount' => $settlementAmount,
                'market_price' => $currentPrice->price_per_kg,
                'realized_pnl' => $settlementAmount
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Failed to settle fuel hedging contract", [
                'contract_id' => $contract->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Calculate settlement amount for a contract
     */
    private function calculateSettlementAmount(FuelHedgingContract $contract, float $marketPrice): float
    {
        switch ($contract->contract_type) {
            case 'futures':
            case 'forwards':
                $priceDifference = $marketPrice - $contract->hedged_price_per_kg;
                return $priceDifference * $contract->quantity_kg;
                
            case 'options':
                if ($contract->option_type === 'call') {
                    $intrinsicValue = max(0, $marketPrice - $contract->strike_price);
                    return ($intrinsicValue * $contract->quantity_kg) - $contract->premium_paid;
                } else {
                    $intrinsicValue = max(0, $contract->strike_price - $marketPrice);
                    return ($intrinsicValue * $contract->quantity_kg) - $contract->premium_paid;
                }
                
            case 'swaps':
                // For swaps, calculate the difference between fixed and floating rates
                $priceDifference = $marketPrice - $contract->hedged_price_per_kg;
                return $priceDifference * $contract->quantity_kg;
                
            default:
                return 0;
        }
    }

    /**
     * Update contract P&L based on current market prices
     */
    public function updateContractPnL(FuelHedgingContract $contract): void
    {
        if (!$contract->isActive()) {
            return;
        }

        $unrealizedPnL = $contract->calculateUnrealizedPnL();
        
        $contract->update([
            'unrealized_pnl' => $unrealizedPnL
        ]);
    }

    /**
     * Mark-to-market all active contracts for a company
     */
    public function markToMarket(Company $company): array
    {
        $contracts = $company->fuelHedgingContracts()->where('status', 'active')->get();
        $totalUnrealizedPnL = 0;
        $totalRealizedPnL = 0;
        
        foreach ($contracts as $contract) {
            $this->updateContractPnL($contract);
            $totalUnrealizedPnL += $contract->unrealized_pnl;
            $totalRealizedPnL += $contract->realized_pnl;
        }

        return [
            'total_contracts' => $contracts->count(),
            'total_unrealized_pnl' => $totalUnrealizedPnL,
            'total_realized_pnl' => $totalRealizedPnL,
            'total_pnl' => $totalUnrealizedPnL + $totalRealizedPnL
        ];
    }

    /**
     * Get hedging portfolio summary for a company
     */
    public function getPortfolioSummary(Company $company): array
    {
        $activeContracts = $company->fuelHedgingContracts()->where('status', 'active')->get();
        $expiredContracts = $company->fuelHedgingContracts()->where('status', 'expired')->get();
        
        $totalHedgedQuantity = $activeContracts->sum('quantity_kg');
        $totalHedgedValue = $activeContracts->sum('total_value');
        $totalUnrealizedPnL = $activeContracts->sum('unrealized_pnl');
        $totalRealizedPnL = $expiredContracts->sum('realized_pnl');
        
        // Calculate hedge ratio based on estimated fuel consumption
        $estimatedMonthlyConsumption = $this->estimateMonthlyFuelConsumption($company);
        $hedgeRatio = $estimatedMonthlyConsumption > 0 ? 
            min(1.0, $totalHedgedQuantity / ($estimatedMonthlyConsumption * 12)) : 0;
        
        return [
            'active_contracts' => $activeContracts->count(),
            'expired_contracts' => $expiredContracts->count(),
            'total_hedged_quantity_kg' => $totalHedgedQuantity,
            'total_hedged_value' => $totalHedgedValue,
            'total_unrealized_pnl' => $totalUnrealizedPnL,
            'total_realized_pnl' => $totalRealizedPnL,
            'total_pnl' => $totalUnrealizedPnL + $totalRealizedPnL,
            'hedge_ratio' => round($hedgeRatio * 100, 1), // Percentage
            'average_hedged_price' => $totalHedgedQuantity > 0 ? 
                $totalHedgedValue / $totalHedgedQuantity : 0,
            'contracts_by_type' => $activeContracts->groupBy('contract_type')
                ->map->count(),
            'contracts_by_fuel_type' => $activeContracts->groupBy('fuel_type')
                ->map->count(),
        ];
    }

    /**
     * Estimate monthly fuel consumption for a company
     */
    private function estimateMonthlyFuelConsumption(Company $company): float
    {
        // This is a simplified estimation - in a real system, you'd calculate based on actual flights
        $totalAircraft = $company->aircraft()->count();
        $averageConsumptionPerHour = 3000; // kg/hour average
        $averageFlightHoursPerMonth = 150; // hours per month per aircraft
        
        return $totalAircraft * $averageConsumptionPerHour * $averageFlightHoursPerMonth;
    }

    /**
     * Record a hedging transaction
     */
    private function recordTransaction(FuelHedgingContract $contract, string $type, float $amount, array $metadata = []): FuelHedgingTransaction
    {
        $currentPrice = FuelPrice::getCurrentPrice($contract->fuel_type, $contract->region);
        
        return FuelHedgingTransaction::create([
            'company_id' => $contract->company_id,
            'fuel_hedging_contract_id' => $contract->id,
            'transaction_type' => $type,
            'fuel_type' => $contract->fuel_type,
            'region' => $contract->region,
            'quantity_kg' => $contract->quantity_kg,
            'price_per_kg' => $currentPrice ? $currentPrice->price_per_kg : $contract->hedged_price_per_kg,
            'total_amount' => $amount,
            'transaction_date' => now(),
            'counterparty' => $contract->counterparty,
            'market_price_per_kg' => $currentPrice ? $currentPrice->price_per_kg : null,
            'market_data' => $currentPrice ? [
                'price_date' => $currentPrice->price_date,
                'volatility' => $currentPrice->volatility,
                'trend' => $currentPrice->trend
            ] : null,
            'description' => $this->getTransactionDescription($type, $contract),
            'metadata' => $metadata
        ]);
    }

    /**
     * Get transaction description
     */
    private function getTransactionDescription(string $type, FuelHedgingContract $contract): string
    {
        return match($type) {
            'contract_purchase' => "Purchase of {$contract->contract_type_label} for {$contract->quantity_kg}kg of {$contract->fuel_type}",
            'settlement' => "Settlement of {$contract->contract_type_label} contract",
            'margin_call' => "Margin call for {$contract->contract_type_label} contract",
            'premium_payment' => "Premium payment for {$contract->contract_type_label} contract",
            'pnl_realization' => "P&L realization for {$contract->contract_type_label} contract",
            default => "Hedging transaction for {$contract->contract_type_label}"
        };
    }

    /**
     * Get hedging recommendations based on company strategy
     */
    public function getHedgingRecommendations(Company $company): array
    {
        $strategy = $company->fuelHedgingStrategies()->where('is_active', true)->first();
        if (!$strategy) {
            return ['message' => 'No active hedging strategy found'];
        }

        $portfolio = $this->getPortfolioSummary($company);
        $currentPrice = FuelPrice::getCurrentPrice();
        
        if (!$currentPrice) {
            return ['message' => 'Current fuel price not available'];
        }

        $recommendations = [];
        
        // Check hedge ratio
        if (isset($portfolio['hedge_ratio']) && $portfolio['hedge_ratio'] < $strategy->target_hedge_ratio * 100) {
            $recommendations[] = [
                'type' => 'increase_hedge',
                'message' => "Consider increasing hedge ratio from {$portfolio['hedge_ratio']}% to " . ($strategy->target_hedge_ratio * 100) . "%",
                'priority' => 'high'
            ];
        }
        
        // Check for expiring contracts
        $expiringContracts = $company->fuelHedgingContracts()
            ->where('end_date', '<=', now()->addDays(30))
            ->where('status', 'active')
            ->get();
            
        if ($expiringContracts->count() > 0) {
            $recommendations[] = [
                'type' => 'renew_contracts',
                'message' => "{$expiringContracts->count()} contracts expiring within 30 days - consider renewals",
                'priority' => 'medium'
            ];
        }
        
        // Check price trends
        if ($currentPrice->trend > 0.1) {
            $recommendations[] = [
                'type' => 'price_rising',
                'message' => "Fuel prices showing upward trend - consider additional hedging",
                'priority' => 'medium'
            ];
        }
        
        return $recommendations;
    }

    /**
     * Simulate hedging scenarios
     */
    public function simulateHedgingScenarios(Company $company, array $scenarios): array
    {
        $results = [];
        $currentPrice = FuelPrice::getCurrentPrice();
        
        if (!$currentPrice) {
            return ['error' => 'Current fuel price not available'];
        }

        foreach ($scenarios as $scenario) {
            $quantity = $scenario['quantity_kg'] ?? 100000;
            $hedgePrice = $scenario['hedge_price'] ?? $currentPrice->price_per_kg;
            $marketPrice = $scenario['market_price'] ?? $currentPrice->price_per_kg;
            $contractType = $scenario['contract_type'] ?? 'futures';
            
            $results[] = [
                'scenario' => $scenario['name'] ?? 'Scenario ' . (count($results) + 1),
                'quantity_kg' => $quantity,
                'hedge_price' => $hedgePrice,
                'market_price' => $marketPrice,
                'contract_type' => $contractType,
                'hedge_cost' => $quantity * $hedgePrice,
                'market_cost' => $quantity * $marketPrice,
                'savings' => ($marketPrice - $hedgePrice) * $quantity,
                'roi' => $hedgePrice > 0 ? (($marketPrice - $hedgePrice) / $hedgePrice) * 100 : 0
            ];
        }
        
        return $results;
    }
}
