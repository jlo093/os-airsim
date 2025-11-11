<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SeatMapSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Truncate seat maps and configurations
        \App\Models\SeatMapConfiguration::truncate();
        \App\Models\SeatMap::truncate();

        // Get the first user (assuming seeding is for demo purposes)
        $user = \App\Models\User::first();
        if (!$user) {
            $this->command->warn('No users found. Please seed users first.');
            return;
        }

        // Get aircraft base types
        $boeing737800 = \App\Models\AircraftBaseType::where('iata_code', 'B738')->first();
        $airbusA320 = \App\Models\AircraftBaseType::where('iata_code', 'A320')->first();

        // Get seat types
        $economyNonRecline = \App\Models\SeatType::where('name', 'Economy Non-Recline')->first();
        $economyStandard = \App\Models\SeatType::where('name', 'Economy Standard')->first();
        $businessLieFlat = \App\Models\SeatType::where('name', 'Business Lie-Flat')->first();
        $firstSuite = \App\Models\SeatType::where('name', 'First Class Suite')->first();

        if ($boeing737800) {
            // All Economy Dense Configuration for B737-800
            $allEconomySeatMap = $boeing737800->seatMaps()->create([
                'user_id' => $user->id,
                'name' => 'All Economy High-Density',
                'description' => 'Maximum capacity with non-recline economy seats',
                'is_default' => true,
                'is_active' => true,
            ]);

            $allEconomySeatMap->configurations()->create([
                'seat_type_id' => $economyNonRecline->id,
                'seat_count' => 189, // Boeing 737-800 standard capacity
            ]);

            // Mixed Configuration for B737-800
            $mixedSeatMap = $boeing737800->seatMaps()->create([
                'user_id' => $user->id,
                'name' => 'Business & Economy Mix',
                'description' => 'Premium configuration with business and economy',
                'is_default' => false,
                'is_active' => true,
            ]);

            $mixedSeatMap->configurations()->create([
                'seat_type_id' => $businessLieFlat->id,
                'seat_count' => 16,
            ]);

            $mixedSeatMap->configurations()->create([
                'seat_type_id' => $economyStandard->id,
                'seat_count' => 140,
            ]);
        }

        if ($airbusA320) {
            // All Economy Configuration for A320
            $allEconomySeatMap = $airbusA320->seatMaps()->create([
                'user_id' => $user->id,
                'name' => 'All Economy Standard',
                'description' => 'Standard economy configuration',
                'is_default' => true,
                'is_active' => true,
            ]);

            $allEconomySeatMap->configurations()->create([
                'seat_type_id' => $economyStandard->id,
                'seat_count' => 180, // A320 standard capacity
            ]);

            // Premium Configuration for A320
            $premiumSeatMap = $airbusA320->seatMaps()->create([
                'user_id' => $user->id,
                'name' => 'First & Business Configuration',
                'description' => 'Luxury configuration with first and business class',
                'is_default' => false,
                'is_active' => true,
            ]);

            $premiumSeatMap->configurations()->create([
                'seat_type_id' => $firstSuite->id,
                'seat_count' => 8,
            ]);

            $premiumSeatMap->configurations()->create([
                'seat_type_id' => $businessLieFlat->id,
                'seat_count' => 24,
            ]);

            $premiumSeatMap->configurations()->create([
                'seat_type_id' => $economyStandard->id,
                'seat_count' => 100,
            ]);
        }

        $this->command->info('Seat maps seeded successfully for user: ' . $user->email);
    }
}
