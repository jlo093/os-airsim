<?php

namespace App\Console\Commands;

use App\Models\ScheduledFlight;
use App\Models\FlightFareBucketBooking;
use Illuminate\Console\Command;

class ClearScheduledFlights extends Command
{
    protected $signature = 'flights:clear
                           {--company= : Clear flights for specific company ID only}
                           {--status= : Clear flights with specific status only}
                           {--future : Clear only future flights (from today onwards)}
                           {--force : Skip confirmation prompt}';

    protected $description = 'Clear all scheduled flights and their bookings';

    public function handle()
    {
        $companyId = $this->option('company');
        $status = $this->option('status');
        $futureOnly = $this->option('future');
        $force = $this->option('force');

        // Build query
        $query = ScheduledFlight::query();
        
        if ($companyId) {
            $query->where('company_id', $companyId);
        }
        
        if ($status) {
            $query->where('status', $status);
        }
        
        if ($futureOnly) {
            $query->where('flight_date', '>=', today());
        }

        $flightCount = $query->count();
        
        if ($flightCount === 0) {
            $this->info('No flights found matching the specified criteria.');
            return Command::SUCCESS;
        }

        // Show what will be deleted
        $this->showDeletionSummary($companyId, $status, $futureOnly, $flightCount);

        // Confirmation prompt unless --force is used
        if (!$force && !$this->confirm("Are you sure you want to delete {$flightCount} scheduled flights? This action cannot be undone.")) {
            $this->info('Operation cancelled.');
            return Command::SUCCESS;
        }

        // Delete flight bookings first (foreign key constraint)
        $bookingQuery = FlightFareBucketBooking::whereIn('scheduled_flight_id', $query->pluck('id'));
        $bookingsCount = $bookingQuery->count();
        
        if ($bookingsCount > 0) {
            $this->info("Deleting {$bookingsCount} flight bookings...");
            $bookingQuery->delete();
        }

        // Delete scheduled flights
        $this->info("Deleting {$flightCount} scheduled flights...");
        $deletedCount = $query->delete();

        $this->info("✅ Successfully deleted {$deletedCount} scheduled flights" . ($bookingsCount > 0 ? " and {$bookingsCount} bookings" : "") . ".");

        return Command::SUCCESS;
    }

    private function showDeletionSummary($companyId, $status, $futureOnly, $flightCount)
    {
        $this->newLine();
        $this->warn('🗑️  DELETION SUMMARY');
        $this->line("Total flights to delete: {$flightCount}");
        
        if ($companyId) {
            $this->line("Company filter: ID {$companyId}");
        } else {
            $this->line("Company filter: All companies");
        }
        
        if ($status) {
            $this->line("Status filter: {$status}");
        } else {
            $this->line("Status filter: All statuses");
        }
        
        if ($futureOnly) {
            $this->line("Date filter: Future flights only (from today)");
        } else {
            $this->line("Date filter: All flights (past and future)");
        }
        
        $this->newLine();
    }
}