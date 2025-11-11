<?php

namespace App\Services\NPC;

use App\Models\Company;
use App\Services\NPC\Actions\ActionFactory;
use Exception;
use Illuminate\Support\Facades\Log;

class NPCOrchestrator
{
    private const MAXIMUM_ACTIONS_PER_TICK = 10;
    private const TICK_DELAY_SECONDS = 5;

    private DeepSeekService $deepSeekService;

    public function __construct(DeepSeekService $deepSeekService)
    {
        $this->deepSeekService = $deepSeekService;
    }

    /**
     * Execute one tick for a specific NPC company
     *
     * @param Company $company The NPC company to execute actions for
     * @param array $gameState Optional additional game state information
     * @return array Results of the tick execution
     */
    public function tick(Company $company, array $gameState = [], ?array $lastActionResult = null): array
    {
        $results = [
            'company_id' => $company->id,
            'company_name' => $company->name,
            'actions_executed' => 0,
            'actions_details' => [],
            'errors' => [],
        ];

        try {
            // Request action from DeepSeek API
            Log::info("NPC Tick: Requesting action for company {$company->name}", [
                'company_id' => $company->id,
            ]);

            $actionData = $this->deepSeekService->requestAction($company, $gameState, $lastActionResult);

            if (!$actionData) {
                $results['errors'][] = 'Failed to get response from DeepSeek API';
                Log::error('NPC Tick: No action data received from DeepSeek', [
                    'company_id' => $company->id,
                ]);
                return $results;
            }

            // Parse response
            $llmResponse = new LLMActionResponse($actionData);

            if (!$llmResponse->isValid()) {
                $results['errors'][] = 'Invalid action response from API';
                Log::error('NPC Tick: Invalid LLM response', [
                    'company_id' => $company->id,
                    'response' => $actionData,
                ]);
                return $results;
            }

            Log::info("NPC Tick: AI decided on action", [
                'company_id' => $company->id,
                'action' => $llmResponse->getAction(),
                'reasoning' => $llmResponse->getReasoning(),
            ]);

            // Execute the action
            $actionResult = $this->executeAction(
                $llmResponse->getAction(),
                $llmResponse->getParameters()
            );

            $results['actions_executed'] = 1;
            $results['actions_details'][] = [
                'action' => $llmResponse->getAction(),
                'parameters' => $llmResponse->getParameters(),
                'reasoning' => $llmResponse->getReasoning(),
                'result' => $actionResult,
            ];

            if ($actionResult['success'] ?? false) {
                Log::info("NPC Tick: Action executed successfully", [
                    'company_id' => $company->id,
                    'action' => $llmResponse->getAction(),
                    'result' => $actionResult,
                ]);
            } else {
                Log::warning("NPC Tick: Action execution failed", [
                    'company_id' => $company->id,
                    'action' => $llmResponse->getAction(),
                    'error' => $actionResult['error'] ?? 'Unknown error',
                ]);
            }

            // Save conversation history
            $this->saveConversationHistory($company, $llmResponse, $actionResult);

        } catch (Exception $e) {
            $results['errors'][] = $e->getMessage();
            Log::error('NPC Tick: Exception occurred', [
                'company_id' => $company->id,
                'exception' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }

        return $results;
    }

    /**
     * Execute multiple ticks for a company (batch processing)
     *
     * @param Company $company The NPC company
     * @param int $tickCount Number of ticks to execute
     * @param array $gameState Optional game state
     * @return array Aggregated results
     */
    public function tickMultiple(Company $company, int $tickCount = 1, array $gameState = []): array
    {
        $tickCount = min($tickCount, self::MAXIMUM_ACTIONS_PER_TICK);
        $aggregatedResults = [
            'company_id' => $company->id,
            'company_name' => $company->name,
            'total_ticks' => $tickCount,
            'total_actions_executed' => 0,
            'ticks' => [],
            'errors' => [],
        ];

        $lastActionResult = null;
        for ($i = 0; $i < $tickCount; $i++) {
            $tickResult = $this->tick($company, $gameState, $lastActionResult);
            $aggregatedResults['ticks'][] = $tickResult;
            $aggregatedResults['total_actions_executed'] += $tickResult['actions_executed'];
            $aggregatedResults['errors'] = array_merge($aggregatedResults['errors'], $tickResult['errors']);

            // Get the result of the last action for the next tick
            if (!empty($tickResult['actions_details'])) {
                $lastActionResult = end($tickResult['actions_details'])['result'] ?? null;
            }

            // Reload company to get latest data including conversation history
            $company->refresh();

            // Small delay between ticks to prevent rate limiting and allow game state to update
            if ($i < $tickCount - 1) {
                sleep(self::TICK_DELAY_SECONDS);
            }
        }

        return $aggregatedResults;
    }

    /**
     * Execute a specific action with parameters
     *
     * @param string $actionName Name of the action to execute
     * @param array $parameters Action parameters
     * @return array Action execution result
     */
    private function executeAction(string $actionName, array $parameters): array
    {
        try {
            $action = ActionFactory::make($actionName);
            return $action->execute($parameters);
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => "Failed to execute action '{$actionName}': " . $e->getMessage(),
            ];
        }
    }

    /**
     * Save conversation history (assistant's action + result)
     * Keeps only the last 10 exchanges to prevent history from growing too large
     */
    private function saveConversationHistory(Company $company, LLMActionResponse $llmResponse, array $actionResult): void
    {
        $history = $company->npc_conversation_history ?? [];

        // Add assistant's decision
        $history[] = [
            'role' => 'assistant',
            'content' => json_encode([
                'action' => $llmResponse->getAction(),
                'parameters' => $llmResponse->getParameters(),
                'reasoning' => $llmResponse->getReasoning(),
            ]),
        ];

        // Add result as user message (feedback to the AI)
        $resultSummary = [
            'success' => $actionResult['success'] ?? false,
            'message' => $actionResult['message'] ?? null,
            'error' => $actionResult['error'] ?? null,
        ];

        // Include limited data from successful fetch operations
        if ($actionResult['success'] ?? false) {
            if (isset($actionResult['count'])) {
                $resultSummary['count'] = $actionResult['count'];
            }

            // For fetch operations, include a brief summary of key data
            if (str_starts_with($llmResponse->getAction(), 'fetch')) {
                $action = $llmResponse->getAction();

                // Include first few items of fetched data as summary
                if ($action === 'fetchAircrafts' && isset($actionResult['aircraft_types'])) {
                    $resultSummary['aircraft_summary'] = array_slice(
                        array_map(fn($a) => [
                            'base_type_id' => $a['base_type_id'],
                            'name' => $a['name'],
                            'capacity' => $a['passenger_capacity'],
                            'range_nm' => $a['range_nm'],
                            'purchase_price' => $a['purchase_price'],
                            'estimated_weekly_lease_rate' => $a['estimated_weekly_lease_rate'],
                        ], $actionResult['aircraft_types']),
                        0,
                        3
                    );
                } elseif ($action === 'fetchAirports' && isset($actionResult['airports'])) {
                    $resultSummary['airport_summary'] = array_slice(
                        array_map(fn($a) => [
                            'iata_code' => $a['iata_code'],
                            'name' => $a['name'],
                            'city' => $a['city'],
                            'country' => $a['country']['name'],
                            'traffic_level' => $a['traffic_level'],
                        ], $actionResult['airports']),
                        0,
                        5
                    );
                } elseif ($action === 'fetchFleet' && isset($actionResult['fleet'])) {
                    $resultSummary['fleet_summary'] = array_slice(
                        array_map(fn($a) => [
                            'id' => $a['id'],
                            'registration' => $a['registration'],
                            'type' => $a['base_type']['name'],
                            'location' => $a['current_airport']['iata_code'] ?? 'Unknown',
                            'status' => $a['status'],
                        ], $actionResult['fleet']),
                        0,
                        5
                    );
                } else {
                    $resultSummary['data_available'] = true;
                }
            }
        }

        $history[] = [
            'role' => 'user',
            'content' => "Result of your action: " . json_encode($resultSummary, JSON_PRETTY_PRINT),
        ];

        // Keep only the last 10 exchanges (20 messages: 10 assistant + 10 user)
        if (count($history) > 20) {
            $history = array_slice($history, -20);
        }

        $company->npc_conversation_history = $history;
        $company->save();
    }

    /**
     * Get all available actions for documentation/debugging
     *
     * @return array List of all available actions with their schemas
     */
    public function getAvailableActions(): array
    {
        $actions = ActionFactory::all();
        $actionsList = [];

        foreach ($actions as $action) {
            $actionsList[] = [
                'identifier' => $action->getIdentifier(),
                'description' => $action->getDescription(),
                'parameters' => $action->getInputDefinitionAsArray(),
            ];
        }

        return $actionsList;
    }
}
