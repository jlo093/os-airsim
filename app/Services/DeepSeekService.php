<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;

class DeepSeekService
{
    protected Client $client;
    protected ?string $apiKey;
    protected string $baseUrl = 'https://api.deepseek.com';

    public function __construct()
    {
        $this->client = new Client();
        $this->apiKey = config('services.deepseek.api_key');
    }

    public function enrichAirportData(string $airportCode, ?string $airportName = null): ?array
    {
        if (!$this->apiKey) {
            Log::warning('DeepSeek API key not configured');
            return null;
        }

        $prompt = $this->buildAirportPrompt($airportCode, $airportName);

        try {
            $response = $this->makeApiRequest($prompt);
            return $this->parseAirportResponse($response);
        } catch (GuzzleException $e) {
            Log::error('DeepSeek API request failed', [
                'airport_code' => $airportCode,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    public function createAirportFromDescription(string $description): ?array
    {
        if (!$this->apiKey) {
            Log::warning('DeepSeek API key not configured');
            return null;
        }

        $prompt = "Based on the following description, provide detailed airport information in JSON format:\n\n" . $description . "\n\n" . $this->getJsonStructurePrompt();

        try {
            $response = $this->makeApiRequest($prompt);
            return $this->parseAirportResponse($response);
        } catch (GuzzleException $e) {
            Log::error('DeepSeek API request failed for airport creation', [
                'description' => $description,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    protected function buildAirportPrompt(string $airportCode, ?string $airportName = null): string
    {
        $airportInfo = $airportName ? "$airportCode ($airportName)" : $airportCode;

        return "Please provide comprehensive information about {$airportInfo} airport in JSON format. " . $this->getJsonStructurePrompt();
    }

    protected function getJsonStructurePrompt(): string
    {
        return "Include the following structure:
        {
            \"name\": \"Full airport name\",
            \"iata_code\": \"3-letter IATA code\",
            \"icao_code\": \"4-letter ICAO code\",
            \"city\": \"City name\",
            \"country\": \"Country name\",
            \"latitude\": decimal_latitude,
            \"longitude\": decimal_longitude,
            \"elevation_ft\": elevation_in_feet,
            \"timezone\": \"Timezone (e.g., America/New_York)\",
            \"traffic_level\": traffic_level_1_to_10,
            \"runways\": [
                {
                    \"designator\": \"Runway designation (e.g., 07L/25R)\",
                    \"length_ft\": length_in_feet,
                    \"width_ft\": width_in_feet,
                    \"surface_type\": \"Surface type (Asphalt/Concrete/Grass/etc.)\",
                    \"heading_degrees\": magnetic_heading,
                    \"elevation_ft\": runway_elevation_in_feet,
                    \"is_active\": true/false,
                    \"notes\": \"Any additional notes about the runway\"
                }
            ]
        }

        Respond with ONLY valid JSON, no additional text or explanations.";
    }

    protected function makeApiRequest(string $prompt): array
    {
        $response = $this->client->post($this->baseUrl . '/v1/chat/completions', [
            'headers' => [
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ],
            'json' => [
                'model' => 'deepseek-chat',
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'temperature' => 0.1,
                'response_format' => [
                    'type' => 'json_object'
                ],
                'max_tokens' => 2000
            ]
        ]);

        return json_decode($response->getBody()->getContents(), true);
    }

    protected function parseAirportResponse(array $response): ?array
    {
        if (!isset($response['choices'][0]['message']['content'])) {
            return null;
        }

        $content = $response['choices'][0]['message']['content'];
        $jsonData = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::error('Failed to parse DeepSeek JSON response', [
                'content' => $content,
                'json_error' => json_last_error_msg()
            ]);
            return null;
        }

        return $jsonData;
    }
}
