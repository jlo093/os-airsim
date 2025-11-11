<?php

namespace App\Console\Commands;

use App\Models\CompanyTransaction;
use Illuminate\Console\Command;

class CheckTransactions extends Command
{
    protected $signature = 'check:transactions {--flight-id=} {--company-id=1}';
    protected $description = 'Check transactions for a specific flight';

    public function handle()
    {
        $flightId = $this->option('flight-id');
        $companyId = $this->option('company-id');
        
        if ($this->option('flight-id')) {
            // Show transactions for specific flight
            $transactions = CompanyTransaction::where('reference_id', $flightId)
                ->where('reference_type', 'App\\Models\\ScheduledFlight')
                ->get(['category', 'amount', 'description'])
                ->toArray();
                
            $this->info("Transactions for flight {$flightId}:");
            foreach ($transactions as $transaction) {
                $this->line("Category: {$transaction['category']} | Amount: $" . number_format($transaction['amount'], 2) . " | Description: {$transaction['description']}");
            }
            
            $total = CompanyTransaction::where('reference_id', $flightId)
                ->where('reference_type', 'App\\Models\\ScheduledFlight')
                ->sum('amount');
                
            $this->info("Total cost: $" . number_format($total, 2));
        } else {
            // Show all transactions for company
            $transactions = CompanyTransaction::where('company_id', $companyId)
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get(['category', 'amount', 'type', 'description', 'created_at']);
                
            $this->info("Recent transactions for company {$companyId}:");
            foreach ($transactions as $transaction) {
                $this->line("{$transaction['created_at']->format('Y-m-d H:i')} | {$transaction['type']} | {$transaction['category']} | $" . number_format($transaction['amount'], 2) . " | {$transaction['description']}");
            }
        }
    }
}