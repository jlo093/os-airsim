<?php

namespace App\Services\NPC\Actions;

use App\Models\Company;
use App\Models\MaintenanceProvider;
use App\Models\CompanyMaintenanceProvider;
use Exception;

class SelectMaintenanceProvider implements Action
{
    public function execute(array $data)
    {
        try {
            $company = Company::find($data['companyId']);
            if (!$company) {
                throw new Exception("Company not found.");
            }

            $provider = MaintenanceProvider::find($data['providerId']);
            if (!$provider) {
                throw new Exception("Maintenance provider with ID '{$data['providerId']}' not found.");
            }

            // Deactivate current provider selection if exists
            CompanyMaintenanceProvider::where('company_id', $company->id)
                ->where('is_active', true)
                ->update(['is_active' => false]);

            // Create new provider selection
            $selection = CompanyMaintenanceProvider::create([
                'company_id' => $company->id,
                'maintenance_provider_id' => $provider->id,
                'selected_at' => now(),
                'expires_at' => now()->addWeeks(4), // 4 week contract
                'is_active' => true,
            ]);

            return [
                'success' => true,
                'message' => "Maintenance provider '{$provider->name}' selected successfully",
                'provider_id' => $provider->id,
                'provider_name' => $provider->name,
                'contract_expires' => $selection->expires_at->toDateString(),
                'cost_per_hour' => $provider->cost_per_flight_hour,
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
            'companyId' => 'The ID of the company selecting the maintenance provider',
            'providerId' => 'The ID of the maintenance provider to select',
        ];
    }

    public function getIdentifier(): string
    {
        return 'selectMaintenanceProvider';
    }

    public function getDescription(): string
    {
        return 'Select a maintenance provider for aircraft maintenance services';
    }
}
