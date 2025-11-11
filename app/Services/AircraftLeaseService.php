<?php

namespace App\Services;

use App\Models\Aircraft;
use App\Models\AircraftBaseType;
use App\Models\AircraftLeasePayment;
use App\Models\Company;
use App\Services\AccountingService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AircraftLeaseService
{
    protected AccountingService $accountingService;

    public function __construct(AccountingService $accountingService)
    {
        $this->accountingService = $accountingService;
    }

    public function calculateWeeklyLeaseRate(float $listPrice, int $termWeeks): float
    {
        $baseRate = 0.00075; // 0.075%

        $rateMultiplier = match (true) {
            $termWeeks < 26 => 1.3,
            $termWeeks >= 26 && $termWeeks < 52 => 1.0,
            $termWeeks >= 52 && $termWeeks < 104 => 0.9,
            $termWeeks >= 104 => 0.8,
            default => 1.0
        };

        return round($listPrice * $baseRate * $rateMultiplier, 2);
    }

    /**
     * Get available lease terms with their rates
     */
    public function getLeaseTermOptions(float $listPrice): array
    {
        $terms = [
            ['label' => '6 months', 'weeks' => 26],
            ['label' => '12 months', 'weeks' => 52],
            ['label' => '18 months', 'weeks' => 78],
            ['label' => '24 months', 'weeks' => 104],
            ['label' => '36 months', 'weeks' => 156],
            ['label' => '48 months', 'weeks' => 208],
        ];

        return collect($terms)->map(function ($term) use ($listPrice) {
            $weeklyRate = $this->calculateWeeklyLeaseRate($listPrice, $term['weeks']);
            $totalCost = $weeklyRate * $term['weeks'];

            return [
                'label' => $term['label'],
                'weeks' => $term['weeks'],
                'weekly_rate' => $weeklyRate,
                'total_cost' => $totalCost,
                'savings_vs_purchase' => max(0, $listPrice - $totalCost),
            ];
        })->toArray();
    }

    /**
     * Create a new aircraft lease
     */
    public function createLease(
        AircraftBaseType $baseType,
        Company $company,
        string $registration,
        int $termWeeks,
        ?int $deliveryAirportId = null,
    ): Aircraft {
        $weeklyRate = $this->calculateWeeklyLeaseRate($baseType->list_price, $termWeeks);
        $startDate = now()->toDateString();
        $endDate = now()->addWeeks($termWeeks)->toDateString();
        $nextPaymentDue = now()->addWeek()->toDateString();

        return DB::transaction(function () use (
            $baseType, $company, $registration, $termWeeks,
            $weeklyRate, $startDate, $endDate, $nextPaymentDue,
            $deliveryAirportId
        ) {
            $aircraft = Aircraft::create([
                'company_id' => $company->id,
                'base_type_id' => $baseType->id,
                'registration' => strtoupper($registration),
                'purchase_price' => 0,
                'current_airport_id' => $deliveryAirportId ?: $baseType->manufacturer->headquarters_airport_id,
                'status' => 'on_ground',
                'ownership_type' => 'leased',
                'weekly_lease_rate' => $weeklyRate,
                'lease_start_date' => $startDate,
                'lease_end_date' => $endDate,
                'next_payment_due' => $nextPaymentDue,
                'lease_term_weeks' => $termWeeks,
            ]);

            AircraftLeasePayment::create([
                'aircraft_id' => $aircraft->id,
                'company_id' => $company->id,
                'amount' => $weeklyRate,
                'payment_date' => now()->toDateString(),
                'period_start' => $startDate,
                'period_end' => now()->addWeek()->toDateString(),
                'status' => 'paid',
            ]);

            $this->accountingService->expense(
                $company,
                'aircraft_lease',
                $weeklyRate,
                "Initial lease payment for {$baseType->full_name} ({$aircraft->registration})",
                Aircraft::class,
                $aircraft->id,
                [
                    'aircraft_id' => $aircraft->id,
                    'aircraft_type' => $baseType->full_name,
                    'registration' => $aircraft->registration,
                    'lease_term_weeks' => $termWeeks,
                    'payment_type' => 'initial',
                    'weekly_rate' => $weeklyRate
                ]
            );

            return $aircraft;
        });
    }

    /**
     * Process weekly lease payments for all active leases
     */
    public function processWeeklyPayments(): array
    {
        $results = [
            'processed' => 0,
            'failed' => 0,
            'terminated' => 0,
            'errors' => [],
        ];

        $duePayments = Aircraft::where('ownership_type', 'leased')
            ->where('next_payment_due', '<=', now()->toDateString())
            ->where('lease_end_date', '>', now()->toDateString())
            ->with(['company', 'baseType'])
            ->get();

        foreach ($duePayments as $aircraft) {
            try {
                $this->processLeasePayment($aircraft);
                $results['processed']++;
            } catch (\Exception $e) {
                $results['failed']++;
                $results['errors'][] = "Aircraft {$aircraft->registration}: " . $e->getMessage();
            }
        }

        // Check for expired leases
        $expiredLeases = Aircraft::where('ownership_type', 'leased')
            ->where('lease_end_date', '<=', now()->toDateString())
            ->get();

        foreach ($expiredLeases as $aircraft) {
            $this->terminateLease($aircraft);
            $results['terminated']++;
        }

        return $results;
    }

    /**
     * Process a single lease payment
     */
    protected function processLeasePayment(Aircraft $aircraft): void
    {
        DB::transaction(function () use ($aircraft) {
            $company = $aircraft->company;

            if ($company->balance < $aircraft->weekly_lease_rate) {
                // Insufficient funds - terminate lease immediately
                $this->terminateLease($aircraft, 'Insufficient funds for lease payment');
                throw new \Exception("Lease terminated due to insufficient funds");
            }

            // Create payment record
            $periodStart = Carbon::parse($aircraft->next_payment_due);
            $periodEnd = $periodStart->copy()->addWeek();

            AircraftLeasePayment::create([
                'aircraft_id' => $aircraft->id,
                'company_id' => $company->id,
                'amount' => $aircraft->weekly_lease_rate,
                'payment_date' => now()->toDateString(),
                'period_start' => $periodStart->toDateString(),
                'period_end' => $periodEnd->toDateString(),
                'status' => 'paid',
            ]);

            // Record transaction for lease payment (this also handles balance deduction)
            $company->recordTransaction(
                'expense',
                'aircraft_lease',
                $aircraft->weekly_lease_rate,
                "Weekly lease payment for {$aircraft->baseType->full_name} ({$aircraft->registration})",
                [
                    'aircraft_id' => $aircraft->id,
                    'aircraft_type' => $aircraft->baseType->full_name,
                    'registration' => $aircraft->registration,
                    'payment_period_start' => $periodStart->toDateString(),
                    'payment_period_end' => $periodEnd->toDateString(),
                    'payment_type' => 'weekly'
                ]
            );

            // Update next payment due date
            $aircraft->update([
                'next_payment_due' => $periodEnd->toDateString(),
            ]);
        });
    }

    /**
     * Terminate a lease and return aircraft to market
     */
    public function terminateLease(Aircraft $aircraft, string $reason = 'Lease expired'): void
    {
        DB::transaction(function () use ($aircraft, $reason) {
            // Mark final payment as terminated if needed
            if ($reason !== 'Lease expired') {
                AircraftLeasePayment::create([
                    'aircraft_id' => $aircraft->id,
                    'company_id' => $aircraft->company_id,
                    'amount' => 0,
                    'payment_date' => now()->toDateString(),
                    'period_start' => now()->toDateString(),
                    'period_end' => now()->toDateString(),
                    'status' => 'terminated',
                ]);
            }

            // Return aircraft to second-hand market with reasonable price
            $marketPrice = $aircraft->baseType->list_price * 0.85; // 15% discount from new

            $aircraft->update([
                'company_id' => null, // Remove company ownership
                'ownership_type' => 'purchased', // Convert back to purchasable
                'purchase_price' => $marketPrice,
                'for_sale' => true,
                'sale_price' => $marketPrice,
                'weekly_lease_rate' => null,
                'lease_start_date' => null,
                'lease_end_date' => null,
                'next_payment_due' => null,
                'lease_term_weeks' => null,
            ]);
        });
    }

    /**
     * Get lease summary for an aircraft
     */
    public function getLeaseSummary(Aircraft $aircraft): array
    {
        if (!$aircraft->isLeased()) {
            return [];
        }

        $totalPaid = $aircraft->leasePayments()
            ->where('status', 'paid')
            ->sum('amount');

        $remainingWeeks = now()->diffInWeeks($aircraft->lease_end_date, false);
        $remainingCost = max(0, $remainingWeeks * $aircraft->weekly_lease_rate);

        return [
            'weekly_rate' => $aircraft->weekly_lease_rate,
            'total_paid' => $totalPaid,
            'remaining_cost' => $remainingCost,
            'remaining_weeks' => max(0, $remainingWeeks),
            'next_payment_due' => $aircraft->next_payment_due,
            'lease_end_date' => $aircraft->lease_end_date,
            'can_terminate' => $aircraft->canBeTerminated(),
        ];
    }
}
