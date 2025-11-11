<?php

namespace App\Console\Commands;

use App\Services\AircraftLeaseService;
use Illuminate\Console\Command;

class ProcessLeasePayments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'aircraft:process-lease-payments {--dry-run : Show what would be processed without making changes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process weekly lease payments for all active aircraft leases';

    protected $leaseService;

    public function __construct(AircraftLeaseService $leaseService)
    {
        parent::__construct();
        $this->leaseService = $leaseService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Processing aircraft lease payments...');
        $startTime = now();

        try {
            if ($this->option('dry-run')) {
                $this->warn('DRY RUN MODE - No actual payments will be processed');
                // For dry run, we could show what would be processed
                $this->showPendingPayments();
                return 0;
            }

            $results = $this->leaseService->processWeeklyPayments();

            $this->info("Lease payment processing completed in " . $startTime->diffForHumans(now(), true));
            $this->table(
                ['Metric', 'Count'],
                [
                    ['Payments Processed', $results['processed']],
                    ['Failed Payments', $results['failed']],
                    ['Leases Terminated', $results['terminated']],
                ]
            );

            if (!empty($results['errors'])) {
                $this->error('Errors encountered:');
                foreach ($results['errors'] as $error) {
                    $this->line("  - {$error}");
                }
            }

            if ($results['failed'] > 0 || !empty($results['errors'])) {
                return 1; // Exit with error code
            }

            return 0;

        } catch (\Exception $e) {
            $this->error('Fatal error processing lease payments: ' . $e->getMessage());
            return 1;
        }
    }

    protected function showPendingPayments()
    {
        $pendingPayments = \App\Models\Aircraft::where('ownership_type', 'leased')
            ->where('next_payment_due', '<=', now()->toDateString())
            ->where('lease_end_date', '>', now()->toDateString())
            ->with(['company', 'baseType'])
            ->get();

        if ($pendingPayments->count() === 0) {
            $this->info('No pending lease payments found.');
            return;
        }

        $this->info("Found {$pendingPayments->count()} pending lease payments:");
        
        $tableData = $pendingPayments->map(function ($aircraft) {
            return [
                $aircraft->registration,
                $aircraft->company->name,
                $aircraft->baseType->full_name,
                '$' . number_format($aircraft->weekly_lease_rate, 2),
                $aircraft->next_payment_due->format('Y-m-d'),
            ];
        })->toArray();

        $this->table(
            ['Registration', 'Company', 'Aircraft Type', 'Weekly Rate', 'Due Date'],
            $tableData
        );

        $expiredLeases = \App\Models\Aircraft::where('ownership_type', 'leased')
            ->where('lease_end_date', '<=', now()->toDateString())
            ->with(['company', 'baseType'])
            ->get();

        if ($expiredLeases->count() > 0) {
            $this->warn("Found {$expiredLeases->count()} expired leases that would be terminated:");
            
            $expiredData = $expiredLeases->map(function ($aircraft) {
                return [
                    $aircraft->registration,
                    $aircraft->company->name,
                    $aircraft->baseType->full_name,
                    $aircraft->lease_end_date->format('Y-m-d'),
                ];
            })->toArray();

            $this->table(
                ['Registration', 'Company', 'Aircraft Type', 'Expired Date'],
                $expiredData
            );
        }
    }
}
