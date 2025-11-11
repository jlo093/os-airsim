<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FuelPrice;
use Carbon\Carbon;

class FuelPriceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->seedHistoricalPrices();
        $this->seedCurrentPrices();
    }

    /**
     * Seed historical fuel prices for the last 12 months
     */
    private function seedHistoricalPrices(): void
    {
        $basePrice = 800; // Base price in USD per tonne
        $startDate = now()->subYear();
        
        for ($i = 0; $i < 365; $i++) {
            $date = $startDate->copy()->addDays($i);
            
            // Add some realistic price movements
            $volatility = rand(-50, 50); // Daily volatility
            $trend = sin($i / 30) * 100; // Seasonal trend
            $random = rand(-20, 20); // Random noise
            
            $price = $basePrice + $volatility + $trend + $random;
            $price = max(600, min(1200, $price)); // Keep prices realistic
            
            FuelPrice::create([
                'price_per_ton' => round($price, 2),
                'price_date' => $date,
                'source' => 'market',
                'notes' => 'Historical market data'
            ]);
        }
    }

    /**
     * Seed current and recent fuel prices
     */
    private function seedCurrentPrices(): void
    {
        $basePrice = 850; // Current base price
        
        // Last 30 days with more realistic daily movements
        for ($i = 30; $i >= 0; $i--) {
            $date = now()->subDays($i);
            
            // Smaller daily movements for recent data
            $dailyChange = rand(-15, 15);
            $price = $basePrice + $dailyChange;
            $price = max(700, min(1000, $price));
            
            FuelPrice::updateOrCreate(
                ['price_date' => $date],
                [
                    'price_per_ton' => round($price, 2),
                    'source' => 'market',
                    'notes' => 'Current market data'
                ]
            );
        }
    }
}
