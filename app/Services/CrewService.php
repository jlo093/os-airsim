<?php

namespace App\Services;

use App\Models\Company;
use App\Models\CrewMember;
use App\Models\Aircraft;
use App\Models\ScheduledFlight;
use App\Models\AircraftFlight;

class CrewService
{
    /**
     * Check if company has sufficient crew for a specific flight
     */
    public function hasRequiredCrew(Company $company, $flight): bool
    {
        $aircraft = $flight->aircraft;
        $crewRequirement = $aircraft->baseType->crewRequirement;
        
        if (!$crewRequirement) {
            return false; // No crew requirements defined
        }

        // Check each role
        $activeCrew = $company->crewMembers()->active();
        
        $availableCaptains = $activeCrew->byRole('captain')->count();
        $availableFirstOfficers = $activeCrew->byRole('first_officer')->count();
        $availableFlightAttendants = $activeCrew->byRole('flight_attendant')->count();

        return $availableCaptains >= $crewRequirement->captains_required &&
               $availableFirstOfficers >= $crewRequirement->first_officers_required &&
               $availableFlightAttendants >= $crewRequirement->flight_attendants_required;
    }

    /**
     * Calculate crew cost for a flight based on flight duration
     */
    public function calculateFlightCrewCost(Company $company, $flight): array
    {
        $aircraft = $flight->aircraft;
        $crewRequirement = $aircraft->baseType->crewRequirement;
        
        if (!$crewRequirement) {
            return ['total' => 0, 'breakdown' => []];
        }

        // Calculate flight duration in hours
        $flightDuration = $this->getFlightDurationHours($flight);
        
        // Get average crew costs by role
        $avgCaptainRate = $company->crewMembers()->active()->byRole('captain')->avg('flight_hour_rate') ?? 150;
        $avgFirstOfficerRate = $company->crewMembers()->active()->byRole('first_officer')->avg('flight_hour_rate') ?? 100;
        $avgFlightAttendantRate = $company->crewMembers()->active()->byRole('flight_attendant')->avg('flight_hour_rate') ?? 50;

        // Calculate costs
        $captainCost = $crewRequirement->captains_required * $avgCaptainRate * $flightDuration;
        $firstOfficerCost = $crewRequirement->first_officers_required * $avgFirstOfficerRate * $flightDuration;
        $flightAttendantCost = $crewRequirement->flight_attendants_required * $avgFlightAttendantRate * $flightDuration;

        $totalCost = $captainCost + $firstOfficerCost + $flightAttendantCost;

        return [
            'total' => round($totalCost, 2),
            'breakdown' => [
                'captain_cost' => round($captainCost, 2),
                'first_officer_cost' => round($firstOfficerCost, 2),
                'flight_attendant_cost' => round($flightAttendantCost, 2),
                'flight_duration_hours' => round($flightDuration, 2),
            ]
        ];
    }

    /**
     * Get crew shortage details for a company
     */
    public function getCrewShortage(Company $company): array
    {
        $shortages = [];
        $totalShortageFlights = 0;

        // Get all company aircraft and their requirements
        $aircraftWithRequirements = $company->aircraft()
            ->with('baseType.crewRequirement')
            ->get()
            ->filter(fn($aircraft) => $aircraft->baseType->crewRequirement);

        if ($aircraftWithRequirements->isEmpty()) {
            return ['shortages' => $shortages, 'total_shortage_flights' => 0];
        }

        // Calculate maximum crew requirements across all aircraft
        $maxCaptains = $aircraftWithRequirements->max(fn($aircraft) => $aircraft->baseType->crewRequirement->captains_required);
        $maxFirstOfficers = $aircraftWithRequirements->max(fn($aircraft) => $aircraft->baseType->crewRequirement->first_officers_required);
        $maxFlightAttendants = $aircraftWithRequirements->max(fn($aircraft) => $aircraft->baseType->crewRequirement->flight_attendants_required);

        // Get available crew
        $activeCrew = $company->crewMembers()->active();
        $availableCaptains = $activeCrew->byRole('captain')->count();
        $availableFirstOfficers = $activeCrew->byRole('first_officer')->count();
        $availableFlightAttendants = $activeCrew->byRole('flight_attendant')->count();

        // Check for shortages
        if ($availableCaptains < $maxCaptains) {
            $shortages['captain'] = $maxCaptains - $availableCaptains;
        }
        if ($availableFirstOfficers < $maxFirstOfficers) {
            $shortages['first_officer'] = $maxFirstOfficers - $availableFirstOfficers;
        }
        if ($availableFlightAttendants < $maxFlightAttendants) {
            $shortages['flight_attendant'] = $maxFlightAttendants - $availableFlightAttendants;
        }

        // Calculate how many flights could be affected
        if (!empty($shortages)) {
            $totalShortageFlights = $aircraftWithRequirements->count();
        }

        return [
            'shortages' => $shortages,
            'total_shortage_flights' => $totalShortageFlights,
            'crew_summary' => [
                'available_captains' => $availableCaptains,
                'available_first_officers' => $availableFirstOfficers,
                'available_flight_attendants' => $availableFlightAttendants,
                'required_captains' => $maxCaptains,
                'required_first_officers' => $maxFirstOfficers,
                'required_flight_attendants' => $maxFlightAttendants,
            ]
        ];
    }

    /**
     * Get flight duration in hours
     */
    private function getFlightDurationHours($flight): float
    {
        if ($flight instanceof ScheduledFlight) {
            return $flight->scheduled_departure->diffInMinutes($flight->scheduled_arrival) / 60;
        } elseif ($flight instanceof AircraftFlight) {
            return ($flight->flight_time_minutes ?? 120) / 60; // Default 2 hours if not set
        }
        
        return 2.0; // Default fallback
    }

    /**
     * Get crew cost breakdown for multiple flights
     */
    public function calculateMonthlyCrewCosts(Company $company): array
    {
        $upcomingFlights = $company->scheduledFlights()
            ->where('flight_date', '>=', now())
            ->where('flight_date', '<=', now()->addMonth())
            ->with('aircraft.baseType.crewRequirement')
            ->get();

        $totalFlightCosts = 0;
        $totalFlightHours = 0;
        $flightCount = 0;

        foreach ($upcomingFlights as $flight) {
            if ($flight->aircraft->baseType->crewRequirement) {
                $flightCosts = $this->calculateFlightCrewCost($company, $flight);
                $totalFlightCosts += $flightCosts['total'];
                $totalFlightHours += $flightCosts['breakdown']['flight_duration_hours'];
                $flightCount++;
            }
        }

        // Get base salaries
        $monthlySalaries = $company->crewMembers()->active()->sum('base_salary_monthly');

        return [
            'monthly_salaries' => round($monthlySalaries, 2),
            'estimated_flight_costs' => round($totalFlightCosts, 2),
            'total_estimated_monthly_cost' => round($monthlySalaries + $totalFlightCosts, 2),
            'flight_count' => $flightCount,
            'total_flight_hours' => round($totalFlightHours, 2),
        ];
    }
}