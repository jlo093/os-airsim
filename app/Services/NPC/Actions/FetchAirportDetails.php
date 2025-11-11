<?php

namespace App\Services\NPC\Actions;

use App\Models\Airport;
use App\Models\Route;
use Exception;

class FetchAirportDetails implements Action
{
    public function execute(array $data)
    {
        try {
            // IATA code is required
            if (empty($data['iataCode'])) {
                throw new Exception("iataCode is required to fetch airport details");
            }

            $airport = Airport::with(['country', 'runways' => function ($q) {
                $q->where('is_active', true);
            }, 'fees'])->where('iata_code', $data['iataCode'])->first();

            if (!$airport) {
                throw new Exception("Airport with IATA code '{$data['iataCode']}' not found");
            }

            // Get routes originating from this airport
            $outboundRoutes = Route::with(['destinationAirport', 'company', 'aircraft.baseType'])
                ->where('origin_airport_id', $airport->id)
                ->where('is_active', true)
                ->get();

            // Get routes arriving at this airport
            $inboundRoutes = Route::with(['originAirport', 'company', 'aircraft.baseType'])
                ->where('destination_airport_id', $airport->id)
                ->where('is_active', true)
                ->get();

            // Analyze competition by destination
            $destinationAnalysis = [];
            foreach ($outboundRoutes as $route) {
                $destCode = $route->destinationAirport->iata_code;
                if (!isset($destinationAnalysis[$destCode])) {
                    $destinationAnalysis[$destCode] = [
                        'destination' => [
                            'id' => $route->destinationAirport->id,
                            'iata_code' => $route->destinationAirport->iata_code,
                            'name' => $route->destinationAirport->name,
                            'city' => $route->destinationAirport->city,
                        ],
                        'competitors' => [],
                        'total_flights' => 0,
                    ];
                }

                $destinationAnalysis[$destCode]['total_flights']++;
                $destinationAnalysis[$destCode]['competitors'][] = [
                    'company' => [
                        'id' => $route->company->id,
                        'name' => $route->company->name,
                    ],
                    'flight_number' => $route->flight_number,
                    'aircraft_type' => $route->aircraft->baseType->full_name,
                    'departure_time' => $route->departure_time,
                    'operating_days' => $route->operating_days,
                ];
            }

            // Analyze competition by origin
            $originAnalysis = [];
            foreach ($inboundRoutes as $route) {
                $origCode = $route->originAirport->iata_code;
                if (!isset($originAnalysis[$origCode])) {
                    $originAnalysis[$origCode] = [
                        'origin' => [
                            'id' => $route->originAirport->id,
                            'iata_code' => $route->originAirport->iata_code,
                            'name' => $route->originAirport->name,
                            'city' => $route->originAirport->city,
                        ],
                        'competitors' => [],
                        'total_flights' => 0,
                    ];
                }

                $originAnalysis[$origCode]['total_flights']++;
                $originAnalysis[$origCode]['competitors'][] = [
                    'company' => [
                        'id' => $route->company->id,
                        'name' => $route->company->name,
                    ],
                    'flight_number' => $route->flight_number,
                    'aircraft_type' => $route->aircraft->baseType->full_name,
                    'departure_time' => $route->departure_time,
                    'operating_days' => $route->operating_days,
                ];
            }

            // Get unique companies operating at this airport
            $allCompanyIds = $outboundRoutes->pluck('company_id')
                ->merge($inboundRoutes->pluck('company_id'))
                ->unique();

            $competitorSummary = [];
            foreach ($allCompanyIds as $companyId) {
                $companyRoutes = $outboundRoutes->where('company_id', $companyId)
                    ->merge($inboundRoutes->where('company_id', $companyId));

                if ($companyRoutes->isNotEmpty()) {
                    $company = $companyRoutes->first()->company;
                    $competitorSummary[] = [
                        'company_id' => $company->id,
                        'company_name' => $company->name,
                        'outbound_routes' => $outboundRoutes->where('company_id', $companyId)->count(),
                        'inbound_routes' => $inboundRoutes->where('company_id', $companyId)->count(),
                        'total_routes' => $companyRoutes->count(),
                    ];
                }
            }

            $fees = $airport->getFeesWithDefaults();

            $totalRoutes = $outboundRoutes->count() + $inboundRoutes->count();
            $message = "Airport {$airport->iata_code}: {$totalRoutes} total routes, " .
                count($destinationAnalysis) . " destinations, " .
                count($originAnalysis) . " origins, " .
                count($competitorSummary) . " competitors";

            return [
                'success' => true,
                'message' => $message,
                'airport' => [
                    'id' => $airport->id,
                    'name' => $airport->name,
                    'iata_code' => $airport->iata_code,
                    'icao_code' => $airport->icao_code,
                    'city' => $airport->city,
                    'country' => [
                        'id' => $airport->country->id,
                        'name' => $airport->country->name,
                    ],
                    'latitude' => $airport->latitude,
                    'longitude' => $airport->longitude,
                    'timezone' => $airport->timezone,
                    'elevation_ft' => $airport->elevation_ft,
                    'traffic_level' => $airport->traffic_level,
                    'max_runway_length_ft' => $airport->getMaxRunwayLength(),
                    'fees' => [
                        'landing_fee' => $fees->landing_fee ?? null,
                        'parking_fee' => $fees->parking_fee ?? null,
                        'handling_fee' => $fees->handling_fee ?? null,
                    ],
                ],
                'route_statistics' => [
                    'total_outbound_routes' => $outboundRoutes->count(),
                    'total_inbound_routes' => $inboundRoutes->count(),
                    'unique_destinations' => count($destinationAnalysis),
                    'unique_origins' => count($originAnalysis),
                    'total_competitors' => count($competitorSummary),
                ],
                'destinations' => array_values($destinationAnalysis),
                'origins' => array_values($originAnalysis),
                'competitors' => $competitorSummary,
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
            'iataCode' => '(required) IATA code of the airport to analyze',
        ];
    }

    public function getIdentifier(): string
    {
        return 'fetchAirportDetails';
    }

    public function getDescription(): string
    {
        return 'Fetch detailed airport information including all routes (inbound and outbound), competitor analysis, destination coverage, and market presence at the airport';
    }
}
