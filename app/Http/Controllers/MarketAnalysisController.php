<?php

namespace App\Http\Controllers;

use App\Models\Airport;
use App\Models\Company;
use App\Services\MarketAnalysisService;
use Illuminate\Http\Request;

class MarketAnalysisController extends Controller
{
    protected MarketAnalysisService $marketAnalysisService;

    public function __construct(MarketAnalysisService $marketAnalysisService)
    {
        $this->marketAnalysisService = $marketAnalysisService;
    }

    /**
     * Show the market analysis form
     */
    public function index(Company $company, Request $request)
    {
        // Ensure user has access to this company
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $originId = $request->query('origin_id');
        $destinationId = $request->query('destination_id');
        
        // Load company with home airport
        $company->load('homeAirport.country');
        
        $origin = $originId ? Airport::with('country')->find($originId) : null;
        $destination = $destinationId ? Airport::with('country')->find($destinationId) : null;
        $airports = Airport::with('country')->orderBy('iata_code')->get();
        
        return view('market-analysis.index', compact('company', 'origin', 'destination', 'airports'));
    }

    /**
     * Perform market analysis for a route pair
     */
    public function analyze(Company $company, Request $request)
    {
        // Ensure user has access to this company
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $request->validate([
            'origin_airport_id' => 'required|exists:airports,id',
            'destination_airport_id' => 'required|exists:airports,id',
        ]);

        $origin = Airport::findOrFail($request->origin_airport_id);
        $destination = Airport::findOrFail($request->destination_airport_id);

        // Always use the current company for analysis
        $analysis = $this->marketAnalysisService->analyzeRoutePair($origin, $destination, $company);

        return view('market-analysis.results', compact('company', 'analysis', 'origin', 'destination'));
    }

    /**
     * Get analysis as JSON (for API usage)
     */
    public function apiAnalyze(Request $request)
    {
        $request->validate([
            'origin_airport_id' => 'required|exists:airports,id',
            'destination_airport_id' => 'required|exists:airports,id',
            'company_id' => 'nullable|exists:companies,id',
        ]);

        $origin = Airport::findOrFail($request->origin_airport_id);
        $destination = Airport::findOrFail($request->destination_airport_id);
        
        $company = null;
        if ($request->company_id) {
            $company = Company::findOrFail($request->company_id);
            
            if ($company->user_id !== auth()->id()) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }
        }

        $analysis = $this->marketAnalysisService->analyzeRoutePair($origin, $destination, $company);

        return response()->json($analysis);
    }
}

