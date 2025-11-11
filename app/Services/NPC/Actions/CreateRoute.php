<?php

namespace App\Services\NPC\Actions;

use App\Models\Aircraft;
use App\Models\Airport;
use App\Models\AircraftFlight;
use App\Models\Route;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;

class CreateRoute implements Action
{
    public function execute(array $data)
    {
        try {
            $originAirport = Airport::where('iata_code', $data['originAirport'])->first();
            if (!$originAirport) {
                throw new Exception("Origin airport '{$data['originAirport']}' not found.");
            }

            $destinationAirport = Airport::where('iata_code', $data['destinationAirport'])->first();
            if (!$destinationAirport) {
                throw new Exception("Destination airport '{$data['destinationAirport']}' not found.");
            }

            $aircraft = Aircraft::with(['company', 'baseType'])->find($data['aircraftId']);
            if (!$aircraft) {
                throw new Exception("Aircraft with ID '{$data['aircraftId']}' not found.");
            }

            if (!$aircraft->company) {
                throw new Exception("Aircraft does not belong to any company.");
            }

            if (!$aircraft->baseType) {
                throw new Exception("Aircraft base type not found.");
            }

            $flightDetails = AircraftFlight::calculateFlightTime(
                $originAirport,
                $destinationAirport,
                $aircraft->baseType
            );

            $departureTime = Carbon::createFromFormat('H:i', $data['departureTime']);
            $arrivalTime = $departureTime->copy()->addMinutes($flightDetails['flight_time_minutes']);

            $conflict = Route::hasSchedulingConflict(
                $aircraft,
                $departureTime->format('H:i'),
                $arrivalTime->format('H:i')
            );

            if ($conflict['hasConflict']) {
                throw new Exception("Scheduling conflict detected with existing route(s): {$conflict['conflictDetails']}");
            }

            $flightNumber = $this->getNextAvailableFlightNumber($aircraft->company);

            $route = DB::transaction(function () use ($aircraft, $originAirport, $destinationAirport, $flightDetails, $departureTime, $arrivalTime, $flightNumber, $data) {
                return $aircraft->company->routes()->create([
                    'origin_airport_id' => $originAirport->id,
                    'destination_airport_id' => $destinationAirport->id,
                    'aircraft_id' => $aircraft->id,
                    'flight_number' => $flightNumber,
                    'departure_time' => $departureTime->format('H:i:s'),
                    'arrival_time' => $arrivalTime->format('H:i:s'),
                    'flight_duration_minutes' => $flightDetails['flight_time_minutes'],
                    'distance_nm' => $flightDetails['distance_nm'],
                    'operating_days' => json_encode(explode(',', $data['weekDays'])),
                    'effective_from' => now()->toDateString(),
                    'effective_until' => null,
                    'is_active' => true,
                    'notes' => 'Route created by NPC automation',
                ]);
            });

            return [
                'success' => true,
                'message' => "Route created successfully: {$originAirport->iata_code} → {$destinationAirport->iata_code}",
                'route_id' => $route->id,
                'flight_number' => $flightNumber,
                'distance_nm' => $flightDetails['distance_nm'],
                'duration_minutes' => $flightDetails['flight_time_minutes'],
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    public function getInputDefinitionAsArray(): array
    {
        return [
            'originAirport' => 'iata code of origin airport',
            'destinationAirport' => 'iata code of destination airport',
            'departureTime' => 'departure time - local',
            'aircraftId' => 'id of the aircraft to fly the scheduled route',
            'weekDays' => 'comma separated list of week days the flight operates, i.e.: monday,tuesday,wednesday,thursday,friday,saturday,sunday',
        ];
    }

    public function getIdentifier(): string
    {
        return 'createRoute';
    }

    public function getDescription(): string
    {
        return 'Create a new route';
    }

    private function getNextAvailableFlightNumber($company): string
    {
        $latestFlightNumber = Route::where('company_id', $company->id)
            ->orderBy('id', 'desc')
            ->limit(1)
            ->first();

        $flightNumber = 0;
        if ($latestFlightNumber) {
            $flightNumber = (int) $latestFlightNumber->flight_number;
        }

        return $flightNumber + 1;
    }
}
