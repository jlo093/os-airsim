<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SeatTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $seatTypes = [
            // Economy Class
            [
                'name' => 'Economy Non-Recline',
                'class' => 'economy',
                'description' => 'Basic economy seat with no recline feature',
                'space_factor' => 1.00,
                'price_multiplier' => 1.00,
                'unit_cost' => 5000, // $5,000 per seat
            ],
            [
                'name' => 'Economy Standard',
                'class' => 'economy',
                'description' => 'Standard economy seat with basic recline',
                'space_factor' => 1.15,
                'price_multiplier' => 1.10,
                'unit_cost' => 8000, // $8,000 per seat
            ],
            [
                'name' => 'Economy Plus',
                'class' => 'economy',
                'description' => 'Enhanced economy with extra legroom',
                'space_factor' => 1.30,
                'price_multiplier' => 1.25,
                'unit_cost' => 12000, // $12,000 per seat
            ],

            // Premium Economy Class
            [
                'name' => 'Premium Economy Standard',
                'class' => 'premium_economy',
                'description' => 'Enhanced comfort with wider seats and more pitch',
                'space_factor' => 1.60,
                'price_multiplier' => 1.75,
                'unit_cost' => 20000, // $20,000 per seat
            ],
            [
                'name' => 'Premium Economy Plus',
                'class' => 'premium_economy',
                'description' => 'Premium economy with extra amenities',
                'space_factor' => 1.80,
                'price_multiplier' => 2.00,
                'unit_cost' => 30000, // $30,000 per seat
            ],

            // Business Class
            [
                'name' => 'Business Recliner',
                'class' => 'business',
                'description' => 'Business class with wide reclining seats',
                'space_factor' => 2.20,
                'price_multiplier' => 3.50,
                'unit_cost' => 40000, // $40,000 per seat
            ],
            [
                'name' => 'Business Lie-Flat',
                'class' => 'business',
                'description' => 'Business class with fully flat beds',
                'space_factor' => 2.80,
                'price_multiplier' => 4.00,
                'unit_cost' => 50000, // $50,000 per seat
            ],
            [
                'name' => 'Business Suite',
                'class' => 'business',
                'description' => 'Premium business with enclosed suites',
                'space_factor' => 3.20,
                'price_multiplier' => 4.50,
                'unit_cost' => 70000, // $70,000 per seat
            ],

            // First Class
            [
                'name' => 'First Class Standard',
                'class' => 'first',
                'description' => 'Luxury first class with premium amenities',
                'space_factor' => 4.00,
                'price_multiplier' => 6.00,
                'unit_cost' => 80000, // $80,000 per seat
            ],
            [
                'name' => 'First Class Suite',
                'class' => 'first',
                'description' => 'Ultra-luxury private suites',
                'space_factor' => 5.50,
                'price_multiplier' => 8.00,
                'unit_cost' => 100000, // $100,000 per seat
            ],
            [
                'name' => 'First Class Apartment',
                'class' => 'first',
                'description' => 'Premium apartment-style accommodations',
                'space_factor' => 7.00,
                'price_multiplier' => 10.00,
                'unit_cost' => 150000, // $150,000 per seat
            ],
        ];

        foreach ($seatTypes as $seatType) {
            \App\Models\SeatType::updateOrCreate(
                ['name' => $seatType['name'], 'class' => $seatType['class']],
                $seatType
            );
        }
    }
}
