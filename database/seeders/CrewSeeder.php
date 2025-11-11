<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\CrewMember;
use App\Models\Airport;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CrewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ryanair = Company::where('name', 'Ryanair')->first();
        
        if (!$ryanair) {
            echo "Ryanair company not found, skipping crew seeding.\n";
            return;
        }

        $dublinAirport = Airport::where('iata_code', 'DUB')->first();
        
        if (!$dublinAirport) {
            echo "Dublin airport not found, skipping crew seeding.\n";
            return;
        }

        // Create initial crew for Ryanair
        $crewMembers = [
            // Captains
            ['role' => 'captain', 'experience' => 'veteran', 'first' => 'Michael', 'last' => 'O\'Leary'],
            ['role' => 'captain', 'experience' => 'senior', 'first' => 'James', 'last' => 'Murphy'],
            ['role' => 'captain', 'experience' => 'senior', 'first' => 'Sarah', 'last' => 'Kelly'],
            
            // First Officers
            ['role' => 'first_officer', 'experience' => 'senior', 'first' => 'David', 'last' => 'Ryan'],
            ['role' => 'first_officer', 'experience' => 'junior', 'first' => 'Emma', 'last' => 'Walsh'],
            ['role' => 'first_officer', 'experience' => 'junior', 'first' => 'Connor', 'last' => 'McCarthy'],
            
            // Flight Attendants
            ['role' => 'flight_attendant', 'experience' => 'senior', 'first' => 'Aoife', 'last' => 'O\'Sullivan'],
            ['role' => 'flight_attendant', 'experience' => 'senior', 'first' => 'Niamh', 'last' => 'Byrne'],
            ['role' => 'flight_attendant', 'experience' => 'junior', 'first' => 'Cian', 'last' => 'Fitzgerald'],
            ['role' => 'flight_attendant', 'experience' => 'junior', 'first' => 'Siobhan', 'last' => 'Clarke'],
            ['role' => 'flight_attendant', 'experience' => 'junior', 'first' => 'Oisin', 'last' => 'Doyle'],
            ['role' => 'flight_attendant', 'experience' => 'junior', 'first' => 'Caoimhe', 'last' => 'O\'Brien'],
        ];

        foreach ($crewMembers as $crew) {
            $payRates = CrewMember::calculatePayRates($crew['role'], $crew['experience']);
            
            CrewMember::create([
                'company_id' => $ryanair->id,
                'first_name' => $crew['first'],
                'last_name' => $crew['last'],
                'role' => $crew['role'],
                'experience_level' => $crew['experience'],
                'base_salary_monthly' => $payRates['monthly'],
                'flight_hour_rate' => $payRates['hourly'],
                'base_airport_id' => $dublinAirport->id,
                'hire_date' => now()->subDays(rand(30, 365)),
            ]);
            
            echo "Created {$crew['role']}: {$crew['first']} {$crew['last']} ({$crew['experience']})\n";
        }
    }
}
