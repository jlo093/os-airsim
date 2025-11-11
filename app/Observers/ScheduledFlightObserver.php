<?php

namespace App\Observers;

use App\Models\ScheduledFlight;
use App\Services\FlightFinancialService;
use Illuminate\Support\Facades\Log;

class ScheduledFlightObserver
{
    protected FlightFinancialService $financialService;

    public function __construct(FlightFinancialService $financialService)
    {
        $this->financialService = $financialService;
    }

    /**
     * Handle the ScheduledFlight "updated" event.
     */
    public function updated(ScheduledFlight $scheduledFlight): void
    {
        // Check if status changed to 'in_flight'
        if ($scheduledFlight->wasChanged('status') && $scheduledFlight->status === 'in_flight') {
            $this->handleFlightTakeoff($scheduledFlight);
        }
    }

    /**
     * Handle flight takeoff - deduct costs from company
     */
    private function handleFlightTakeoff(ScheduledFlight $flight): void
    {
        try {
            // Check if costs have already been processed for this flight
            if ($this->financialService->hasFlightCostsBeenProcessed($flight)) {
                Log::info("Flight costs already processed for scheduled flight {$flight->id}");
                return;
            }

            // Process financial deductions
            $success = $this->financialService->processFlightTakeoffCosts($flight);

            if ($success) {
                Log::info("Successfully processed takeoff costs for scheduled flight {$flight->id}");
            } else {
                Log::error("Failed to process takeoff costs for scheduled flight {$flight->id}");
            }
        } catch (\Exception $e) {
            Log::error("Error processing takeoff costs for scheduled flight {$flight->id}: " . $e->getMessage(), [
                'flight_id' => $flight->id,
                'company_id' => $flight->aircraft->company_id ?? null,
                'exception' => $e,
            ]);
        }
    }
}