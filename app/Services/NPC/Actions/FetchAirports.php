<?php

namespace App\Services\NPC\Actions;

use App\Models\Airport;
use Exception;

class FetchAirports implements Action
{
    public function execute(array $data)
    {
        try {
            $query = Airport::with(['country', 'runways' => function ($q) {
                $q->where('is_active', true);
            }, 'fees']);

            // Filter by IATA code if provided
            if (!empty($data['iataCode'])) {
                $query->where('iata_code', $data['iataCode']);
            }

            // Filter by country if provided (accepts ID or name)
            if (!empty($data['countryId'])) {
                $query->where('country_id', $data['countryId']);
            } elseif (!empty($data['countryName'])) {
                $query->whereHas('country', function ($q) use ($data) {
                    $q->where('name', 'like', '%' . $data['countryName'] . '%');
                });
            }

            // Filter by city if provided
            if (!empty($data['city'])) {
                $query->where('city', 'like', '%' . $data['city'] . '%');
            }

            // Filter by minimum traffic level if provided
            if (!empty($data['minTrafficLevel'])) {
                $query->where('traffic_level', '>=', $data['minTrafficLevel']);
            }

            // Filter by maximum traffic level if provided
            if (!empty($data['maxTrafficLevel'])) {
                $query->where('traffic_level', '<=', $data['maxTrafficLevel']);
            }

            // Filter by minimum runway length if provided
            if (!empty($data['minRunwayLength'])) {
                $query->whereHas('runways', function ($q) use ($data) {
                    $q->where('is_active', true)
                      ->where('length_ft', '>=', $data['minRunwayLength']);
                });
            }

            // Limit results
            $limit = !empty($data['limit']) ? min((int)$data['limit'], 100) : 50;
            $airports = $query->orderBy('name', 'asc')->limit($limit)->get();

            $airportData = $airports->map(function ($airport) {
                $fees = $airport->getFeesWithDefaults();

                return [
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
                ];
            })->toArray();

            return [
                'success' => true,
                'message' => "Found " . count($airportData) . " airport(s)",
                'airports' => $airportData,
                'count' => count($airportData),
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
            'iataCode' => '(optional) Filter by IATA code',
            'countryName' => '(optional) Filter by country name (e.g., "United Kingdom", "France", "Germany") - partial match supported',
            'countryId' => '(optional) Filter by country ID - prefer using countryName instead',
            'city' => '(optional) Filter by city name (partial match)',
            'minTrafficLevel' => '(optional) Filter by minimum traffic level (1-10)',
            'maxTrafficLevel' => '(optional) Filter by maximum traffic level (1-10)',
            'minRunwayLength' => '(optional) Filter by minimum runway length in feet',
            'limit' => '(optional) Maximum number of results to return (default: 50, max: 100)',
        ];
    }

    public function getIdentifier(): string
    {
        return 'fetchAirports';
    }

    public function getDescription(): string
    {
        return 'Fetch airport information with optional filters for location, traffic level, and runway specifications';
    }
}
