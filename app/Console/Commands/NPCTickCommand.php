<?php

namespace App\Console\Commands;

use App\Models\Company;
use App\Services\NPC\NPCOrchestrator;
use Illuminate\Console\Command;

class NPCTickCommand extends Command
{
    protected $signature = 'npc:tick
                            {company_id? : The ID of the NPC company to execute a tick for}
                            {--all : Execute tick for all NPC companies}
                            {--count=1 : Number of ticks to execute}';

    protected $description = 'Execute NPC AI decision-making and actions';

    public function handle(NPCOrchestrator $orchestrator): int
    {
        $tickCount = (int) $this->option('count');

        if ($this->option('all')) {
            return $this->handleAllNPCs($orchestrator, $tickCount);
        }

        $companyId = $this->argument('company_id');
        if (!$companyId) {
            $this->error('Please provide a company_id or use --all flag');
            return Command::FAILURE;
        }

        return $this->handleSingleNPC($orchestrator, $companyId, $tickCount);
    }

    private function handleSingleNPC(NPCOrchestrator $orchestrator, int $companyId, int $tickCount): int
    {
        $company = Company::find($companyId);
        if (!$company) {
            $this->error("Company with ID {$companyId} not found");
            return Command::FAILURE;
        }

        $this->info("Executing {$tickCount} tick(s) for NPC: {$company->name}");
        $this->newLine();

        if ($tickCount > 1) {
            $results = $orchestrator->tickMultiple($company, $tickCount);
            $this->displayMultipleTickResults($results);
        } else {
            $results = $orchestrator->tick($company);
            $this->displaySingleTickResults($results);
        }

        return Command::SUCCESS;
    }

    private function handleAllNPCs(NPCOrchestrator $orchestrator, int $tickCount): int
    {
        // You can add logic here to identify NPC companies
        // For example, using a 'is_npc' flag on the Company model
        $this->info('Executing ticks for all NPC companies...');

        // Example implementation:
        // $npcCompanies = Company::where('is_npc', true)->get();
        // foreach ($npcCompanies as $company) {
        //     $this->handleSingleNPC($orchestrator, $company->id, $tickCount);
        // }

        $this->warn('All NPCs feature not yet implemented. Add is_npc flag to Company model.');
        return Command::SUCCESS;
    }

    private function displaySingleTickResults(array $results): void
    {
        $this->info("Company: {$results['company_name']} (ID: {$results['company_id']})");
        $this->info("Actions Executed: {$results['actions_executed']}");
        $this->newLine();

        foreach ($results['actions_details'] as $action) {
            $this->line("Action: {$action['action']}");

            if ($action['reasoning']) {
                $this->line("Reasoning: {$action['reasoning']}");
            }

            if ($action['result']['success'] ?? false) {
                $this->line("<fg=green>✓ Success:</> {$action['result']['message']}");
            } else {
                $this->line("<fg=red>✗ Failed:</> {$action['result']['error']}");
            }

            $this->newLine();
        }

        if (!empty($results['errors'])) {
            $this->error('Errors:');
            foreach ($results['errors'] as $error) {
                $this->line("  - {$error}");
            }
        }
    }

    private function displayMultipleTickResults(array $results): void
    {
        $this->info("Company: {$results['company_name']} (ID: {$results['company_id']})");
        $this->info("Total Ticks: {$results['total_ticks']}");
        $this->info("Total Actions Executed: {$results['total_actions_executed']}");
        $this->newLine();

        foreach ($results['ticks'] as $index => $tick) {
            $tickNumber = $index + 1;
            $this->line("<fg=cyan>Tick #{$tickNumber}</>");
            $this->line(str_repeat('-', 50));

            foreach ($tick['actions_details'] as $action) {
                $this->line("  Action: {$action['action']}");

                if ($action['reasoning']) {
                    $this->line("  Reasoning: {$action['reasoning']}");
                }

                if ($action['result']['success'] ?? false) {
                    $this->line("  <fg=green>✓ Success:</> {$action['result']['message']}");
                } else {
                    $this->line("  <fg=red>✗ Failed:</> {$action['result']['error']}");
                }

                $this->newLine();
            }
        }

        if (!empty($results['errors'])) {
            $this->error('Errors:');
            foreach ($results['errors'] as $error) {
                $this->line("  - {$error}");
            }
        }
    }
}
