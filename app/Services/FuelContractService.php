<?php

namespace App\Services;

use App\Models\FuelContract;
use App\Models\FuelPrice;
use App\Models\Company;
use Carbon\Carbon;

class FuelContractService
{
    /**
     * Get available contract offers based on current market price
     */
    public function getAvailableOffers(): array
    {
        $currentPrice = FuelPrice::getCurrentPrice();
        if (!$currentPrice) {
            return [];
        }

        $offers = [];
        $basePrice = $currentPrice->price_per_ton;

        // Generate offers for each contract length
        foreach (FuelContract::CONTRACT_LENGTHS as $months => $label) {
            $offers[] = [
                'months' => $months,
                'label' => $label,
                'price_per_ton' => $this->calculateContractPrice($basePrice, $months),
                'supplier' => $this->getRandomSupplier(),
                'start_date' => now(),
                'end_date' => now()->addMonths($months),
                'description' => $this->getContractDescription($months, $basePrice)
            ];
        }

        return $offers;
    }

    /**
     * Calculate contract price based on length
     * Longer contracts = higher prices (more security)
     * Shorter contracts = lower prices (less security)
     */
    private function calculateContractPrice(float $basePrice, int $months): float
    {
        // Base pricing logic:
        // 1 month: 5% discount (less security)
        // 3 months: 2% discount
        // 6 months: 1% premium
        // 12 months: 3% premium
        // 18 months: 5% premium
        // 24 months: 8% premium (most security)

        $multipliers = [
            1 => 0.95,   // 5% discount
            3 => 0.98,   // 2% discount
            6 => 1.01,   // 1% premium
            12 => 1.03,  // 3% premium
            18 => 1.05,  // 5% premium
            24 => 1.08   // 8% premium
        ];

        $multiplier = $multipliers[$months] ?? 1.0;
        return round($basePrice * $multiplier, 2);
    }

    /**
     * Get a random supplier name
     */
    private function getRandomSupplier(): string
    {
        $suppliers = array_keys(FuelContract::SUPPLIERS);
        return $suppliers[array_rand($suppliers)];
    }

    /**
     * Get contract description explaining the pricing
     */
    private function getContractDescription(int $months, float $basePrice): string
    {
        if ($months <= 3) {
            return "Short-term contract with discounted pricing. Less price security but immediate cost savings.";
        } elseif ($months <= 12) {
            return "Medium-term contract with balanced pricing. Good balance of cost and security.";
        } else {
            return "Long-term contract with premium pricing. Maximum price security for long-term planning.";
        }
    }

    /**
     * Create a new fuel contract
     */
    public function createContract(array $data): FuelContract
    {
        // Calculate end date based on contract length
        $startDate = Carbon::parse($data['start_date']);
        $contractLengthMonths = (int) $data['contract_length_months']; // Cast to integer
        $endDate = $startDate->copy()->addMonths($contractLengthMonths);

        $contractData = array_merge($data, [
            'end_date' => $endDate,
            'status' => 'active'
        ]);

        return FuelContract::create($contractData);
    }

    /**
     * Check if company can have a new contract
     * (Only one active contract at a time)
     */
    public function canHaveNewContract(Company $company): bool
    {
        return !$company->fuelContracts()->active()->exists();
    }

    /**
     * Get company's current fuel contract
     */
    public function getCurrentContract(Company $company): ?FuelContract
    {
        return $company->fuelContracts()->active()->first();
    }

    /**
     * Get company's fuel contract history
     */
    public function getContractHistory(Company $company): \Illuminate\Database\Eloquent\Collection
    {
        return $company->fuelContracts()
            ->orderBy('start_date', 'desc')
            ->get();
    }

    /**
     * Calculate monthly fuel consumption estimate
     * This is a placeholder - in a real game, this would be based on actual flight operations
     */
    public function estimateMonthlyFuelConsumption(Company $company): float
    {
        // Placeholder: estimate based on company size
        // In reality, this would be calculated from actual flight data
        $baseConsumption = 100; // tonnes per month base
        
        // Could be enhanced with actual flight data later
        return $baseConsumption;
    }

    /**
     * Get contract recommendations based on company situation
     */
    public function getRecommendations(Company $company): array
    {
        $currentContract = $this->getCurrentContract($company);
        $currentPrice = FuelPrice::getCurrentPrice();
        $recommendations = [];

        if (!$currentPrice) {
            return ['message' => 'Current fuel price not available'];
        }

        if (!$currentContract) {
            // No contract - recommend based on price trend
            $trend = FuelPrice::getPriceTrend(30);
            
            if ($trend > 0.05) { // 5% increase in last 30 days
                $recommendations[] = [
                    'type' => 'price_rising',
                    'message' => 'Fuel prices are rising. Consider a longer-term contract for price security.',
                    'priority' => 'high'
                ];
            } elseif ($trend < -0.05) { // 5% decrease in last 30 days
                $recommendations[] = [
                    'type' => 'price_falling',
                    'message' => 'Fuel prices are falling. A short-term contract might offer better value.',
                    'priority' => 'medium'
                ];
            } else {
                $recommendations[] = [
                    'type' => 'stable_prices',
                    'message' => 'Fuel prices are stable. Any contract length offers good value.',
                    'priority' => 'low'
                ];
            }
        } else {
            // Has contract - check if expiring soon
            if ($currentContract->days_until_expiration <= 30) {
                $recommendations[] = [
                    'type' => 'expiring_soon',
                    'message' => "Your contract expires in {$currentContract->days_until_expiration} days. Consider renewing soon.",
                    'priority' => 'high'
                ];
            }

            // Check if current contract is good value
            $savings = $currentContract->savings_vs_market;
            if ($savings < 0) {
                $recommendations[] = [
                    'type' => 'overpaying',
                    'message' => 'Your current contract price is higher than market. Consider shorter contracts when renewing.',
                    'priority' => 'medium'
                ];
            }
        }

        return $recommendations;
    }

    /**
     * Update expired contracts status
     */
    public function updateExpiredContracts(): int
    {
        $expiredContracts = FuelContract::where('status', 'active')
            ->where('end_date', '<=', now())
            ->get();

        $updated = 0;
        foreach ($expiredContracts as $contract) {
            $contract->update(['status' => 'expired']);
            $updated++;
        }

        return $updated;
    }
}
