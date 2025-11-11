# NPC (AI-Powered) Airline Management System

This system enables AI-powered NPCs (Non-Player Companies) to autonomously manage airlines in your simulation game using the DeepSeek API.

## Overview

The NPC system consists of several key components:

1. **DeepSeekService**: Communicates with the DeepSeek API to get AI decisions
2. **NPCOrchestrator**: Orchestrates the decision-making and action execution
3. **Action System**: Individual actions that NPCs can perform
4. **LLMActionResponse**: Parses and validates API responses

## Architecture

```
┌─────────────────┐
│  NPCOrchestrator│
└────────┬────────┘
         │
         ├──► DeepSeekService ◄──► DeepSeek API
         │
         └──► ActionFactory ──┬──► CreateRoute
                              ├──► PurchaseAircraft
                              ├──► LeaseAircraft
                              ├──► HireCrew
                              └──► ... (11 total actions)
```

## Setup

### 1. Configure DeepSeek API Key

Add your DeepSeek API key to your `.env` file:

```env
DEEPSEEK_API_KEY=your_api_key_here
```

The configuration is already set up in `config/services.php`.

### 2. Mark Companies as NPCs (Optional)

You may want to add an `is_npc` boolean flag to your `companies` table to distinguish NPC companies from human players:

```php
Schema::table('companies', function (Blueprint $table) {
    $table->boolean('is_npc')->default(false);
});
```

## Available Actions

The NPC can perform the following actions:

### Fleet Management
- **purchaseAircraft**: Buy a new aircraft
- **leaseAircraft**: Lease an aircraft with weekly payments
- **sellAircraft**: Sell an owned aircraft
- **relocateAircraft**: Move aircraft to another airport

### Route Management
- **createRoute**: Create a new scheduled route
- **deleteRoute**: Remove a route
- **updateRouteStatus**: Activate/deactivate routes
- **setRouteFares**: Set pricing for different fare buckets

### Operations
- **hireCrew**: Hire pilots, first officers, or cabin crew
- **selectMaintenanceProvider**: Choose a maintenance provider

### Strategic
- **wait**: Analyze the situation without taking action

## Usage

### Using the Console Command

```bash
# Execute a single tick for a specific company
php artisan npc:tick 123

# Execute multiple ticks
php artisan npc:tick 123 --count=5

# Execute for all NPC companies (requires is_npc flag)
php artisan npc:tick --all
```

### Using in Code

```php
use App\Services\NPC\NPCOrchestrator;
use App\Models\Company;

// Get the orchestrator (will auto-inject DeepSeekService)
$orchestrator = app(NPCOrchestrator::class);

// Get an NPC company
$company = Company::find(123);

// Execute a single tick
$results = $orchestrator->tick($company);

// Execute multiple ticks with additional game state
$gameState = [
    'market_conditions' => 'good',
    'fuel_prices' => 'low',
];
$results = $orchestrator->tickMultiple($company, 5, $gameState);

// Get available actions (for debugging)
$actions = $orchestrator->getAvailableActions();
```

### Example Response

```php
[
    'company_id' => 123,
    'company_name' => 'Sky Airlines',
    'actions_executed' => 1,
    'actions_details' => [
        [
            'action' => 'purchaseAircraft',
            'parameters' => [
                'companyId' => 123,
                'baseTypeId' => 5,
                'airportCode' => 'JFK',
            ],
            'reasoning' => 'Company has sufficient capital and needs more aircraft to expand operations',
            'result' => [
                'success' => true,
                'message' => 'Aircraft purchased successfully: Boeing 737-800 (SA-XYZ)',
                'aircraft_id' => 456,
                'registration' => 'SA-XYZ',
                'cost' => 45000000,
                'remaining_balance' => 15000000,
            ],
        ],
    ],
    'errors' => [],
]
```

## System Prompt

The NPC is guided by a comprehensive system prompt that includes:

1. **Strategic Guidelines**:
   - Financial management principles
   - Network development strategies
   - Fleet management best practices
   - Crew and operations management
   - Pricing and revenue optimization
   - Growth strategies

2. **Action Schemas**: All available actions with their parameters and descriptions

3. **Response Format**: JSON structure the AI must follow

## Adding New Actions

To add a new action:

1. Create a new class in `app/Services/NPC/Actions/` implementing the `Action` interface:

```php
<?php

namespace App\Services\NPC\Actions;

use Exception;

class MyNewAction implements Action
{
    public function execute(array $data)
    {
        try {
            // Your action logic here

            return [
                'success' => true,
                'message' => 'Action completed successfully',
                // Additional data...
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
            'param1' => 'Description of param1',
            'param2' => 'Description of param2',
        ];
    }

    public function getIdentifier(): string
    {
        return 'myNewAction';
    }

    public function getDescription(): string
    {
        return 'Description of what this action does';
    }
}
```

2. Register it in `ActionFactory.php`:

```php
public static function make(string $actionName): Action
{
    return match ($actionName) {
        // ... existing actions ...
        'myNewAction' => new MyNewAction(),
        default => throw new Exception("Unknown action '{$actionName}'."),
    };
}

public static function all(): array
{
    return [
        // ... existing actions ...
        new MyNewAction(),
    ];
}
```

## Scheduling NPC Ticks

You can schedule NPC ticks to run automatically using Laravel's task scheduler:

```php
// app/Console/Kernel.php

protected function schedule(Schedule $schedule)
{
    // Run NPC ticks every hour for all NPC companies
    $schedule->command('npc:tick --all')
             ->hourly()
             ->withoutOverlapping();
}
```

## Logging

All NPC activities are logged to Laravel's log system with detailed information:

- Action requests sent to DeepSeek API
- AI reasoning and decisions
- Action execution results
- Errors and exceptions

Check `storage/logs/laravel.log` for NPC activity.

## Cost Management

The DeepSeek API charges per token. To manage costs:

1. Adjust `MAXIMUM_ACTIONS_PER_TICK` in `NPCOrchestrator.php`
2. Modify `TICK_DELAY_SECONDS` to control API request frequency
3. Monitor your DeepSeek API usage dashboard

## Testing

To test the NPC system:

1. Create a test company with some initial capital
2. Run a single tick: `php artisan npc:tick {company_id}`
3. Check the logs and database for changes
4. Review the action results in the console output

## Troubleshooting

### "Failed to get response from DeepSeek API"
- Check your API key in `.env`
- Verify your DeepSeek API account has credits
- Check internet connectivity

### "Invalid action response from API"
- Check the logs for the actual API response
- Verify the system prompt is correctly formatted
- The AI might be returning invalid JSON

### Actions failing with errors
- Check the specific error message in the result
- Verify the company has sufficient balance
- Ensure required entities (airports, aircraft types, etc.) exist in the database

## Future Enhancements

Potential improvements:

1. Add learning/memory system for NPCs
2. Implement personality traits for different NPC behaviors
3. Add competitive analysis actions
4. Create alliance and negotiation actions
5. Add market research and demand analysis
6. Implement route profitability analysis actions

## Support

For issues or questions about the NPC system, check:
- Application logs: `storage/logs/laravel.log`
- DeepSeek API documentation: https://platform.deepseek.com/docs
- Laravel documentation: https://laravel.com/docs
