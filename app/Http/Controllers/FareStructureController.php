<?php

namespace App\Http\Controllers;

use App\Models\Airport;
use App\Models\Company;
use App\Models\FareBucket;
use App\Models\FareStructure;
use Illuminate\Http\Request;

class FareStructureController extends Controller
{
    public function index(Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $fareStructures = FareStructure::with(['originAirport', 'destinationAirport', 'originAirports', 'destinationAirports', 'viaAirports', 'fareBuckets'])
            ->forCompany($company->id)
            ->where('is_template', false)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $templates = FareStructure::templates()
            ->forCompany($company->id)
            ->orderBy('template_name')
            ->get();

        $airports = Airport::orderBy('iata_code')->get();

        return view('fare-structures.index', compact('company', 'fareStructures', 'templates', 'airports'));
    }

    public function create(Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $airports = Airport::orderBy('iata_code')->get();
        $templates = FareStructure::templates()->forCompany($company->id)->get();

        return view('fare-structures.create', compact('company', 'airports', 'templates'));
    }

    public function store(Request $request, Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $rules = [
            'name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'route_type' => 'required|in:point_to_point,multi_city,circular',
            'allows_stopovers' => 'boolean',
            'max_stopovers' => 'nullable|integer|min:1|max:5',
            'buckets' => 'required|array|min:1',
            'buckets.*.bucket_code' => 'required|string|size:1|alpha',
            'buckets.*.seat_class' => 'required|in:economy,premium_economy,business,first',
            'buckets.*.fare_type' => 'required|in:discounted,standard,flex',
            'buckets.*.price_usd' => 'required|numeric|min:0.01|max:99999.99',
            'buckets.*.availability' => 'required|integer|min:1|max:999',
            'buckets.*.priority' => 'required|integer|min:1|max:99',
        ];

        // Route type specific validation
        if ($request->route_type === 'point_to_point') {
            $rules['origin_airports'] = 'required|array|min:1';
            $rules['origin_airports.*'] = 'required|exists:airports,id';
            $rules['destination_airports'] = 'required|array|min:1';
            $rules['destination_airports.*'] = 'required|exists:airports,id';
            $rules['via_airports'] = 'nullable|array';
            $rules['via_airports.*'] = 'required|exists:airports,id';
        } else {
            // Legacy single airport support for backward compatibility
            $rules['origin_airport_id'] = 'required|exists:airports,id';
            $rules['destination_airport_id'] = 'required|exists:airports,id|different:origin_airport_id';
        }

        $request->validate($rules);

        // Ensure bucket codes are unique within the structure (case-insensitive)
        $incomingCodes = collect($request->buckets ?? [])
            ->map(fn ($b) => strtoupper($b['bucket_code']))
            ->values();
        $duplicates = $incomingCodes->duplicates();
        if ($duplicates->isNotEmpty()) {
            return back()
                ->withErrors(['buckets' => 'Bucket codes must be unique per fare structure (case-insensitive). Duplicate(s): ' . $duplicates->unique()->join(', ')])
                ->withInput();
        }

        $fareStructure = FareStructure::create([
            'company_id' => $company->id,
            'name' => $request->name,
            'description' => $request->description,
            'route_type' => $request->route_type,
            'allows_stopovers' => $request->boolean('allows_stopovers', false),
            'max_stopovers' => $request->max_stopovers,
            // Legacy fields for backward compatibility
            'origin_airport_id' => $request->route_type !== 'point_to_point' ? $request->origin_airport_id : null,
            'destination_airport_id' => $request->route_type !== 'point_to_point' ? $request->destination_airport_id : null,
        ]);

        // Sync airports if using new multi-airport system
        if ($request->route_type === 'point_to_point') {
            $fareStructure->syncAirports(
                $request->origin_airports ?? [],
                $request->destination_airports ?? [],
                $request->via_airports ?? []
            );
        }

        // Create fare buckets
        foreach ($request->buckets as $bucketData) {
            FareBucket::create([
                'fare_structure_id' => $fareStructure->id,
                'bucket_code' => strtoupper($bucketData['bucket_code']),
                'seat_class' => $bucketData['seat_class'],
                'fare_type' => $bucketData['fare_type'],
                'price_usd' => $bucketData['price_usd'],
                'availability' => $bucketData['availability'],
                'priority' => $bucketData['priority'],
            ]);
        }

        return redirect()->route('companies.fare-structures.show', [$company, $fareStructure])
            ->with('success', 'Fare structure created successfully.');
    }

    public function show(Company $company, FareStructure $fareStructure)
    {
        if ($company->user_id !== auth()->id() || $fareStructure->company_id !== $company->id) {
            abort(403, 'You do not have permission to access this resource.');
        }

        $fareStructure->load(['originAirport', 'destinationAirport', 'originAirports', 'destinationAirports', 'viaAirports', 'fareBuckets' => function($query) {
            $query->orderBy('seat_class')->orderBy('priority');
        }]);

        return view('fare-structures.show', compact('company', 'fareStructure'));
    }

    public function edit(Company $company, FareStructure $fareStructure)
    {
        if ($company->user_id !== auth()->id() || $fareStructure->company_id !== $company->id) {
            abort(403, 'You do not have permission to access this resource.');
        }

        $fareStructure->load(['fareBuckets', 'originAirports', 'destinationAirports', 'viaAirports']);
        $airports = Airport::orderBy('iata_code')->get();

        return view('fare-structures.edit', compact('company', 'fareStructure', 'airports'));
    }

    public function update(Request $request, Company $company, FareStructure $fareStructure)
    {
        if ($company->user_id !== auth()->id() || $fareStructure->company_id !== $company->id) {
            abort(403, 'You do not have permission to access this resource.');
        }

        $rules = [
            'name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'route_type' => 'required|in:point_to_point,multi_city,circular',
            'allows_stopovers' => 'boolean',
            'max_stopovers' => 'nullable|integer|min:1|max:5',
            'buckets' => 'required|array|min:1',
            'buckets.*.bucket_code' => 'required|string|size:1|alpha',
            'buckets.*.seat_class' => 'required|in:economy,premium_economy,business,first',
            'buckets.*.fare_type' => 'required|in:discounted,standard,flex',
            'buckets.*.price_usd' => 'required|numeric|min:0.01|max:99999.99',
            'buckets.*.availability' => 'required|integer|min:0|max:999',
            'buckets.*.priority' => 'required|integer|min:1|max:99',
            'buckets.*.is_active' => 'boolean',
        ];

        // Route type specific validation
        if ($request->route_type === 'point_to_point') {
            $rules['origin_airports'] = 'required|array|min:1';
            $rules['origin_airports.*'] = 'required|exists:airports,id';
            $rules['destination_airports'] = 'required|array|min:1';
            $rules['destination_airports.*'] = 'required|exists:airports,id';
            $rules['via_airports'] = 'nullable|array';
            $rules['via_airports.*'] = 'required|exists:airports,id';
        }

        $request->validate($rules);

        $fareStructure->update([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active', true),
            'route_type' => $request->route_type,
            'allows_stopovers' => $request->boolean('allows_stopovers', false),
            'max_stopovers' => $request->max_stopovers,
        ]);

        // Update airports if using new multi-airport system
        if ($request->route_type === 'point_to_point') {
            $fareStructure->syncAirports(
                $request->origin_airports ?? [],
                $request->destination_airports ?? [],
                $request->via_airports ?? []
            );
        }

        // Delete existing buckets and recreate
        $fareStructure->fareBuckets()->delete();

        // Ensure bucket codes are unique within the update payload (case-insensitive)
        $incomingCodes = collect($request->buckets ?? [])
            ->map(fn ($b) => strtoupper($b['bucket_code']))
            ->values();
        $duplicates = $incomingCodes->duplicates();
        if ($duplicates->isNotEmpty()) {
            return back()
                ->withErrors(['buckets' => 'Bucket codes must be unique per fare structure (case-insensitive). Duplicate(s): ' . $duplicates->unique()->join(', ')])
                ->withInput();
        }

        foreach ($request->buckets as $bucketData) {
            FareBucket::create([
                'fare_structure_id' => $fareStructure->id,
                'bucket_code' => strtoupper($bucketData['bucket_code']),
                'seat_class' => $bucketData['seat_class'],
                'fare_type' => $bucketData['fare_type'],
                'price_usd' => $bucketData['price_usd'],
                'availability' => $bucketData['availability'],
                'priority' => $bucketData['priority'],
                'is_active' => $bucketData['is_active'] ?? true,
            ]);
        }

        return redirect()->route('companies.fare-structures.show', [$company, $fareStructure])
            ->with('success', 'Fare structure updated successfully.');
    }

    public function destroy(Company $company, FareStructure $fareStructure)
    {
        if ($company->user_id !== auth()->id() || $fareStructure->company_id !== $company->id) {
            abort(403, 'You do not have permission to access this resource.');
        }

        $fareStructure->delete();

        return redirect()->route('companies.fare-structures.index', $company)
            ->with('success', 'Fare structure deleted successfully.');
    }

    public function saveAsTemplate(Request $request, Company $company, FareStructure $fareStructure)
    {
        if ($company->user_id !== auth()->id() || $fareStructure->company_id !== $company->id) {
            abort(403, 'You do not have permission to access this resource.');
        }

        $request->validate([
            'template_name' => 'required|string|max:255',
        ]);

        $template = $fareStructure->createCopy([
            'is_template' => true,
            'template_name' => $request->template_name,
            'origin_airport_id' => null,
            'destination_airport_id' => null,
        ]);

        return back()->with('success', "Template '{$request->template_name}' saved successfully.");
    }

    public function copyFromTemplate(Request $request, Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this company.');
        }

        $rules = [
            'template_id' => 'required|exists:fare_structures,id',
            'route_type' => 'required|in:point_to_point,multi_city,circular',
        ];

        // Route type specific validation
        if ($request->route_type === 'point_to_point') {
            $rules['origin_airports'] = 'required|array|min:1';
            $rules['origin_airports.*'] = 'required|exists:airports,id';
            $rules['destination_airports'] = 'required|array|min:1';
            $rules['destination_airports.*'] = 'required|exists:airports,id';
            $rules['via_airports'] = 'nullable|array';
            $rules['via_airports.*'] = 'required|exists:airports,id';
        } else {
            // Legacy support
            $rules['origin_airport_id'] = 'required|exists:airports,id';
            $rules['destination_airport_id'] = 'required|exists:airports,id|different:origin_airport_id';
        }

        $request->validate($rules);

        $template = FareStructure::findOrFail($request->template_id);
        
        if ($template->company_id !== $company->id || !$template->is_template) {
            abort(403, 'Invalid template.');
        }

        $newStructure = $template->createCopy([
            'route_type' => $request->route_type,
            'origin_airport_id' => $request->route_type !== 'point_to_point' ? $request->origin_airport_id : null,
            'destination_airport_id' => $request->route_type !== 'point_to_point' ? $request->destination_airport_id : null,
        ]);

        // Sync airports if using new multi-airport system
        if ($request->route_type === 'point_to_point') {
            $newStructure->syncAirports(
                $request->origin_airports ?? [],
                $request->destination_airports ?? [],
                $request->via_airports ?? []
            );
        }

        return redirect()->route('companies.fare-structures.show', [$company, $newStructure])
            ->with('success', 'Fare structure created from template successfully.');
    }
}
