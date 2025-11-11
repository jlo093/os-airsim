<?php

namespace App\Services\NPC\Actions;

use App\Models\Aircraft;
use App\Models\AircraftBaseType;
use App\Models\Airport;
use App\Models\Company;
use App\Services\AircraftLeaseService;
use App\Services\AircraftRegistrationService;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Str;

class LeaseAircraft implements Action
{
    public function __construct(protected AircraftLeaseService $leaseService)
    {
    }

    public function execute(array $data)
    {
        try {
            $baseType = AircraftBaseType::find($data['baseTypeId']);
            if (!$baseType) {
                throw new Exception("Aircraft base type with ID '{$data['baseTypeId']}' not found.");
            }

            $airport = Airport::where('iata_code', $data['airportCode'])->first();
            if (!$airport) {
                throw new Exception("Airport with code '{$data['airportCode']}' not found.");
            }

            $company = Company::find($data['companyId']);
            if (!$company) {
                throw new Exception("Company not found.");
            }

            $leaseTermWeeks = $data['leaseTermWeeks'] ?? 52;
            $weeklyLeaseRate = $this->leaseService->calculateWeeklyLeaseRate($baseType->list_price, $leaseTermWeeks);

            if ($company->balance < $weeklyLeaseRate) {
                throw new Exception("Insufficient funds for first lease payment. Required: {$weeklyLeaseRate}, Available: {$company->balance}");
            }

            $registrationService = app(AircraftRegistrationService::class);
            $registration = $registrationService->generateRegistration($company->id);

            $leaseStartDate = Carbon::now();
            $leaseEndDate = $leaseStartDate->copy()->addWeeks($leaseTermWeeks);

            $aircraft = $this->leaseService->createLease(
                $baseType,
                $company,
                $registration,
                $leaseTermWeeks,
                $airport->id
            );

            return [
                'success' => true,
                'message' => "Aircraft leased successfully: {$baseType->name} ({$registration})",
                'aircraft_id' => $aircraft->id,
                'registration' => $registration,
                'weekly_rate' => $weeklyLeaseRate,
                'lease_term_weeks' => $leaseTermWeeks,
                'lease_end_date' => $leaseEndDate->toDateString(),
                'remaining_balance' => $company->balance,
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
            'companyId' => 'The ID of the company leasing the aircraft',
            'baseTypeId' => 'The ID of the aircraft base type to lease',
            'airportCode' => 'IATA code of the airport where aircraft will be delivered',
            'leaseTermWeeks' => 'Number of weeks for the lease term (default: 52)',
        ];
    }

    public function getIdentifier(): string
    {
        return 'leaseAircraft';
    }

    public function getDescription(): string
    {
        return 'Lease an aircraft for the fleet with weekly payments';
    }
}
