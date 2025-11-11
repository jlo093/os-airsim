<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\MaintenanceProvider;
use App\Models\CompanyMaintenanceProvider;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MaintenanceController extends Controller
{
    /**
     * Display the maintenance page with provider selection and fleet status
     */
    public function index(Request $request, Company $company): View
    {
        // Ensure user owns this company
        if ($company->user_id !== auth()->id()) {
            abort(403);
        }

        // Get current maintenance provider selection
        $currentSelection = CompanyMaintenanceProvider::getCurrentForCompany($company->id);
        $currentProvider = $currentSelection ? $currentSelection->maintenanceProvider : null;

        // Get all available maintenance providers with hangar airports
        $availableProviders = MaintenanceProvider::with('hangarAirports')->get();

        // Get fleet maintenance status
        $fleet = $company->aircraft()->with('baseType')->get();
        $fleetMaintenanceStatus = $fleet->map(function ($aircraft) {
            return array_merge($aircraft->getMaintenanceStatus(), [
                'aircraft' => $aircraft,
                'registration' => $aircraft->registration,
                'aircraft_type' => $aircraft->baseType->iata_code,
            ]);
        });

        return view('companies.maintenance.index', compact(
            'company',
            'currentProvider',
            'currentSelection',
            'availableProviders',
            'fleetMaintenanceStatus'
        ));
    }

    /**
     * Select a maintenance provider
     */
    public function selectProvider(Request $request, Company $company): RedirectResponse
    {
        // Ensure user owns this company
        if ($company->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'maintenance_provider_id' => 'required|exists:maintenance_providers,id',
        ]);

        $provider = MaintenanceProvider::findOrFail($request->maintenance_provider_id);

        // Check if company has an active selection
        $currentSelection = CompanyMaintenanceProvider::getCurrentForCompany($company->id);

        if ($currentSelection && !$currentSelection->canChangeSelection()) {
            return redirect()->back()->with('error', 'You cannot change your maintenance provider until your current selection expires.');
        }

        // Create or update the selection
        if ($currentSelection) {
            $currentSelection->changeProvider($provider);
        } else {
            CompanyMaintenanceProvider::create([
                'company_id' => $company->id,
                'maintenance_provider_id' => $provider->id,
                'selected_at' => now(),
                'expires_at' => now()->addWeeks(4),
                'is_active' => true,
            ]);
        }

        return redirect()->back()->with('success', 'Maintenance provider selected successfully. Your selection is locked for 4 weeks.');
    }

    /**
     * Extend current maintenance provider selection
     */
    public function extendSelection(Request $request, Company $company): RedirectResponse
    {
        // Ensure user owns this company
        if ($company->user_id !== auth()->id()) {
            abort(403);
        }

        $currentSelection = CompanyMaintenanceProvider::getCurrentForCompany($company->id);

        if (!$currentSelection) {
            return redirect()->back()->with('error', 'No active maintenance provider selection found.');
        }

        $currentSelection->extendSelection();

        return redirect()->back()->with('success', 'Maintenance provider selection extended for another 4 weeks.');
    }

    /**
     * Get maintenance provider details (for AJAX)
     */
    public function getProviderDetails(Request $request, MaintenanceProvider $provider): \Illuminate\Http\JsonResponse
    {
        $hangarAirports = $provider->hangarAirports()->with('country')->get()->map(function ($airport) {
            return [
                'id' => $airport->id,
                'iata_code' => $airport->iata_code,
                'name' => $airport->name,
                'city' => $airport->city,
                'country' => $airport->country->name ?? '',
                'check_types_supported' => json_decode($airport->pivot->check_types_supported, true),
            ];
        });

        return response()->json([
            'provider' => $provider,
            'hangar_airports' => $hangarAirports,
            'check_intervals' => [
                'A' => $provider->check_a_interval_hours . ' hours',
                'B' => $provider->check_b_interval_hours . ' hours',
                'C' => $provider->check_c_interval_hours . ' hours',
                'D' => $provider->check_d_interval_hours . ' hours',
            ],
            'check_durations' => [
                'A' => $provider->check_a_duration_hours . ' hours',
                'B' => $provider->check_b_duration_hours . ' hours',
                'C' => $provider->check_c_duration_hours . ' hours',
                'D' => $provider->check_d_duration_hours . ' hours',
            ],
        ]);
    }

    /**
     * Get fleet maintenance status (for AJAX updates)
     */
    public function getFleetStatus(Request $request, Company $company): \Illuminate\Http\JsonResponse
    {
        // Ensure user owns this company
        if ($company->user_id !== auth()->id()) {
            abort(403);
        }

        $fleet = $company->aircraft()->with('baseType')->get();
        $fleetStatus = $fleet->map(function ($aircraft) {
            $status = $aircraft->getMaintenanceStatus();
            return [
                'aircraft_id' => $aircraft->id,
                'registration' => $aircraft->registration,
                'aircraft_type' => $aircraft->baseType->iata_code,
                'total_flight_hours' => $status['total_flight_hours'],
                'next_check_type' => $status['next_check_type'],
                'hours_until_due' => $status['hours_until_due'],
                'needs_maintenance' => $status['needs_maintenance'],
                'status' => $status['status'],
                'maintenance_provider' => $status['provider'] ? $status['provider']->name : 'None',
            ];
        });

        return response()->json([
            'fleet_status' => $fleetStatus,
            'last_updated' => now()->toISOString(),
        ]);
    }
}
