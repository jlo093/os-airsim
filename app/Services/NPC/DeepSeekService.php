<?php

namespace App\Services\NPC;

use App\Models\Company;
use App\Services\NPC\Actions\ActionFactory;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DeepSeekService
{
    private const API_URL = 'https://api.deepseek.com/v1/chat/completions';
    private const MODEL = 'deepseek-chat';
    private const TEMPERATURE = 0.7;
    private const MAX_TOKENS = 4000;

    private string $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.deepseek.api_key');
    }

    public function requestAction(Company $company, array $gameState = [], ?array $lastActionResult = null): ?array
    {
        try {
            $systemPrompt = $this->buildSystemPrompt();
            $messages = $this->buildMessages($company, $gameState, $lastActionResult);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])
                ->timeout(30)
                ->post(self::API_URL, [
                    'model' => self::MODEL,
                    'messages' => $messages,
                    'temperature' => self::TEMPERATURE,
                    'max_tokens' => self::MAX_TOKENS,
                    'response_format' => [
                        'type' => 'json_object',
                    ],
                ]);

            if (!$response->successful()) {
                Log::error('DeepSeek API request failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                return null;
            }

            $data = $response->json();
            $content = $data['choices'][0]['message']['content'] ?? null;

            if (!$content) {
                Log::error('DeepSeek API response missing content', ['data' => $data]);
                return null;
            }

            $actionData = json_decode($content, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('Failed to parse DeepSeek response as JSON', [
                    'content' => $content,
                    'error' => json_last_error_msg(),
                ]);
                return null;
            }

            return $actionData;

        } catch (\Exception $e) {
            Log::error('DeepSeek API request exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return null;
        }
    }

    private function buildSystemPrompt(): string
    {
        $actionsSchema = $this->getAvailableActionsSchema();

        return <<<PROMPT
You are an AI airline manager playing an airline simulation game. Your goal is to build a successful, profitable airline through strategic decision-making.

## Your Capabilities

You can perform actions by responding with JSON containing an "action" field and a "parameters" object with the required data.

Available actions and their JSON schemas:

{$actionsSchema}

## Strategic Guidelines

1. **Financial Management**
   - Monitor your balance carefully before making purchases
   - Prioritize profitability and cash flow
   - Consider operational costs (fuel, crew, maintenance, airport fees)

2. **Network Development**
   - Start with shorter, high-demand routes
   - Ensure aircraft are positioned correctly for efficient operations
   - Consider airport slot availability and compatibility
   - Build route networks that allow for efficient aircraft utilization

3. **Fleet Management**
   - Match aircraft types to route requirements
   - Consider lease vs purchase based on capital availability
   - Monitor aircraft maintenance requirements
   - Optimize seat configurations for your target market

4. **Crew & Operations**
   - Hire sufficient crew for your operations
   - Select appropriate maintenance providers
   - Manage fuel contracts strategically

5. **Pricing & Revenue**
   - Set competitive fares that balance load factor and revenue
   - Adjust pricing based on route performance
   - Consider different fare buckets (economy, business, first class)

6. **Growth Strategy**
   - Scale operations sustainably
   - Reinvest profits into expansion
   - Consider alliances for network effects

## Response Format

You MUST respond with valid JSON in this format:

{
    "action": "actionIdentifier",
    "parameters": {
        "param1": "value1",
        "param2": "value2"
    },
    "reasoning": "Brief explanation of why you chose this action"
}

**IMPORTANT**: Always provide valid parameter values that match the required format. Double-check IATA codes, IDs, and other data points before responding.

If you need to analyze the situation first without taking action, respond with:
{
    "action": "wait",
    "parameters": {},
    "reasoning": "Explanation of why you're waiting"
}
PROMPT;
    }

    /**
     * Build messages array including conversation history
     */
    private function buildMessages(Company $company, array $gameState, ?array $lastActionResult): array
    {
        $systemPrompt = $this->buildSystemPrompt();
        $messages = [
            [
                'role' => 'system',
                'content' => $systemPrompt,
            ],
        ];

        // Add conversation history
        $history = $company->npc_conversation_history ?? [];
        foreach ($history as $historyItem) {
            $messages[] = $historyItem;
        }

        // Add current game state as user message
        $userPrompt = $this->buildUserPrompt($company, $gameState, $lastActionResult);
        $messages[] = [
            'role' => 'user',
            'content' => $userPrompt,
        ];

        return $messages;
    }

    /**
     * Build the user prompt with current game state
     */
    private function buildUserPrompt(Company $company, array $gameState, ?array $lastActionResult = null): string
    {
        $company->load([
            'aircraft.baseType',
            'aircraft.currentAirport',
            'routes.originAirport',
            'routes.destinationAirport',
            'crewMembers',
            'homeAirport',
        ]);

        $aircraftInfo = $company->aircraft->map(function ($aircraft) {
            return [
                'id' => $aircraft->id,
                'registration' => $aircraft->registration,
                'type' => $aircraft->baseType->name ?? 'Unknown',
                'status' => $aircraft->status,
                'location' => $aircraft->currentAirport->iata_code ?? 'Unknown',
                'ownership' => $aircraft->ownership_type,
                'capacity' => $aircraft->passenger_capacity,
            ];
        })->toArray();

        $routesInfo = $company->routes->map(function ($route) {
            return [
                'id' => $route->id,
                'from' => $route->originAirport->iata_code ?? 'Unknown',
                'to' => $route->destinationAirport->iata_code ?? 'Unknown',
                'flight_number' => $route->flight_number,
                'departure' => $route->departure_time,
                'is_active' => $route->is_active,
            ];
        })->toArray();

        $companyInfo = [
            'id' => $company->id,
            'name' => $company->name,
            'iata_code' => $company->iata_code,
            'balance' => number_format($company->balance, 2),
            'home_airport' => $company->homeAirport->iata_code ?? 'Unknown',
            'aircraft_count' => $company->aircraft->count(),
            'route_count' => $company->routes->count(),
            'crew_count' => $company->crewMembers->count(),
        ];

        $aircraftJson = json_encode($aircraftInfo, JSON_PRETTY_PRINT);
        $routesJson = json_encode($routesInfo, JSON_PRETTY_PRINT);
        $companyJson = json_encode($companyInfo, JSON_PRETTY_PRINT);

        $lastActionContext = '';
        if ($lastActionResult) {
            $lastActionContext = "\n\n# Last Action Result\n\n" . json_encode($lastActionResult, JSON_PRETTY_PRINT);
        }

        $additionalContext = '';
        if (!empty($gameState)) {
            $additionalContext = "\n\nAdditional Context:\n" . json_encode($gameState, JSON_PRETTY_PRINT);
        }

        return <<<PROMPT
# Current Company Status

{$companyJson}

# Fleet

{$aircraftJson}

# Routes

{$routesJson}
{$lastActionContext}
{$additionalContext}

Based on the current situation and any previous action results, what action should you take next to improve the airline's performance? Respond with a JSON object containing your chosen action and parameters.
PROMPT;
    }

    /**
     * Get all available actions and their schemas formatted for the prompt
     */
    private function getAvailableActionsSchema(): string
    {
        $actions = ActionFactory::all();
        $schemas = [];

        foreach ($actions as $action) {
            $identifier = $action->getIdentifier();
            $description = $action->getDescription();
            $inputDef = $action->getInputDefinitionAsArray();

            $paramsFormatted = json_encode($inputDef, JSON_PRETTY_PRINT);

            $schemas[] = <<<SCHEMA

### {$identifier}
**Description**: {$description}
**Parameters**:
{$paramsFormatted}

SCHEMA;
        }

        return implode("\n", $schemas);
    }
}
