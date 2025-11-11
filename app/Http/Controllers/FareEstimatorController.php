<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Route;
use App\Services\FareEstimatorService;
use Illuminate\Http\Request;

class FareEstimatorController extends Controller
{
    protected FareEstimatorService $fareEstimatorService;

    public function __construct(FareEstimatorService $fareEstimatorService)
    {
        $this->fareEstimatorService = $fareEstimatorService;
    }

    /**
     * Show the fare estimator index page
     */
    public function index(Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        // Get all active routes for this company with necessary relationships
        $routes = $company->routes()
            ->with([
                'originAirport',
                'destinationAirport',
                'aircraft.baseType',
                'aircraft.seatMap.configurations.seatType'
            ])
            ->where('is_active', true)
            ->whereHas('aircraft', function ($query) {
                $query->whereNotNull('seat_map_id');
            })
            ->orderBy('flight_number')
            ->get();

        return view('fare-estimator.index', compact('company', 'routes'));
    }

    /**
     * Calculate and show fare estimates for a specific route
     */
    public function calculate(Company $company, Route $route)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        if ($route->company_id !== $company->id) {
            abort(403, 'This route does not belong to your company.');
        }

        if (!$route->aircraft || !$route->aircraft->seatMap) {
            return redirect()
                ->route('fare-estimator.index', $company)
                ->with('error', 'This route does not have an aircraft with a seat map assigned.');
        }

        // Calculate fare estimates
        $estimates = $this->fareEstimatorService->calculateFareEstimates($route);

        return view('fare-estimator.show', compact('company', 'route', 'estimates'));
    }
}
