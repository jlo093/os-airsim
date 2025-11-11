<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FuelUsage;
use App\Models\Company;
use App\Models\FuelContract;
use Carbon\Carbon;

class FuelUsageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get a company and its fuel contract
        $company = Company::first();
        if (!$company) {
            $this->command->info('No companies found. Skipping fuel usage seeding.');
            return;
        }

        $contract = $company->fuelContracts()->active()->first();
        if (!$contract) {
            $this->command->info('No active fuel contracts found. Skipping fuel usage seeding.');
            return;
        }

        // Generate sample fuel usage data for the contract period
        $startDate = $contract->start_date;
        $endDate = $contract->end_date;
        $currentDate = $startDate->copy();

        while ($currentDate <= $endDate) {
            // Skip weekends (reduce fuel usage on weekends)
            if ($currentDate->isWeekend()) {
                $currentDate->addDay();
                continue;
            }

            // Generate random fuel usage for this day
            $quantity = rand(5, 25); // 5-25 tonnes per day
            $pricePerTon = $contract->price_per_ton;
            $totalCost = $quantity * $pricePerTon;

            FuelUsage::create([
                'company_id' => $company->id,
                'fuel_contract_id' => $contract->id,
                'usage_date' => $currentDate,
                'quantity_tonnes' => $quantity,
                'price_per_ton' => $pricePerTon,
                'total_cost' => $totalCost,
                'flight_id' => null, // No specific flight for now
                'notes' => 'Daily fuel consumption',
            ]);

            $currentDate->addDay();
        }

        $this->command->info('Fuel usage data seeded successfully!');
    }
}
