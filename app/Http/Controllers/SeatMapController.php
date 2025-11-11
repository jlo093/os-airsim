<?php

namespace App\Http\Controllers;

use App\Models\AircraftBaseType;
use App\Models\SeatMap;
use App\Models\SeatMapConfiguration;
use App\Models\SeatType;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SeatMapController extends Controller
{
    public function index(Company $company, AircraftBaseType $aircraftBaseType)
    {
        $seatMaps = $aircraftBaseType->seatMaps()
            ->where('user_id', auth()->id())
            ->with(['configurations.seatType'])
            ->orderBy('is_default', 'desc')
            ->orderBy('name')
            ->get();

        return view('seat-maps.index', compact('company', 'aircraftBaseType', 'seatMaps'));
    }

    public function create(Company $company, AircraftBaseType $aircraftBaseType)
    {
        $seatTypes = SeatType::where('is_active', true)
            ->orderBy('class')
            ->orderBy('space_factor')
            ->get()
            ->groupBy('class');

        return view('seat-maps.create', compact('company', 'aircraftBaseType', 'seatTypes'));
    }

    public function store(Request $request, Company $company, AircraftBaseType $aircraftBaseType)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'is_default' => 'boolean',
                'seat_configurations' => 'required|array|min:1',
                'seat_configurations.*.seat_type_id' => 'required|integer|exists:seat_types,id',
                'seat_configurations.*.seat_count' => 'required|integer|min:0',
            ]);

            // Convert associative array to indexed array for processing
            $seatConfigs = [];
            foreach ($validated['seat_configurations'] as $config) {
                if ($config['seat_count'] > 0) {
                    $seatConfigs[] = $config;
                }
            }
            $validated['seat_configurations'] = $seatConfigs;

            DB::transaction(function () use ($validated, $aircraftBaseType) {
                // If this is set as default, unset other defaults for this user
                if ($validated['is_default'] ?? false) {
                    $aircraftBaseType->seatMaps()
                        ->where('user_id', auth()->id())
                        ->update(['is_default' => false]);
                }

                $seatMap = $aircraftBaseType->seatMaps()->create([
                    'user_id' => auth()->id(),
                    'name' => $validated['name'],
                    'description' => $validated['description'] ?? null,
                    'is_default' => $validated['is_default'] ?? false,
                ]);

                // Create seat configurations
                foreach ($validated['seat_configurations'] as $config) {
                    if ($config['seat_count'] > 0) {
                        $seatMap->configurations()->create([
                            'seat_type_id' => $config['seat_type_id'],
                            'seat_count' => $config['seat_count'],
                        ]);
                    }
                }
            });

            return redirect()
                ->route('companies.aircraft-base-types.seat-maps.index', [$company, $aircraftBaseType])
                ->with('success', 'Seat map created successfully.');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function show(Company $company, AircraftBaseType $aircraftBaseType, SeatMap $seatMap)
    {
        $seatMap->load(['configurations.seatType']);
        
        return view('seat-maps.show', compact('company', 'aircraftBaseType', 'seatMap'));
    }

    public function edit(Company $company, AircraftBaseType $aircraftBaseType, SeatMap $seatMap)
    {
        $seatMap->load(['configurations.seatType']);
        
        $seatTypes = SeatType::where('is_active', true)
            ->orderBy('class')
            ->orderBy('space_factor')
            ->get()
            ->groupBy('class');

        return view('seat-maps.edit', compact('company', 'aircraftBaseType', 'seatMap', 'seatTypes'));
    }

    public function update(Request $request, Company $company, AircraftBaseType $aircraftBaseType, SeatMap $seatMap)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_default' => 'boolean',
            'seat_configurations' => 'required|array|min:1',
            'seat_configurations.*.seat_type_id' => 'required|exists:seat_types,id',
            'seat_configurations.*.seat_count' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request, $aircraftBaseType, $seatMap) {
            // If this is set as default, unset other defaults for this user
            if ($request->boolean('is_default')) {
                $aircraftBaseType->seatMaps()
                    ->where('user_id', auth()->id())
                    ->where('id', '!=', $seatMap->id)
                    ->update(['is_default' => false]);
            }

            $seatMap->update([
                'name' => $request->name,
                'description' => $request->description,
                'is_default' => $request->boolean('is_default'),
            ]);

            // Delete existing configurations and recreate
            $seatMap->configurations()->delete();

            foreach ($request->seat_configurations as $config) {
                if ($config['seat_count'] > 0) {
                    $seatMap->configurations()->create([
                        'seat_type_id' => $config['seat_type_id'],
                        'seat_count' => $config['seat_count'],
                    ]);
                }
            }
        });

        return redirect()
            ->route('companies.aircraft-base-types.seat-maps.show', [$company, $aircraftBaseType, $seatMap])
            ->with('success', 'Seat map updated successfully.');
    }

    public function destroy(Company $company, AircraftBaseType $aircraftBaseType, SeatMap $seatMap)
    {
        // Check if any aircraft are using this seat map
        if ($seatMap->aircraft()->count() > 0) {
            return redirect()
                ->route('companies.aircraft-base-types.seat-maps.index', [$company, $aircraftBaseType])
                ->with('error', 'Cannot delete seat map that is currently in use by aircraft.');
        }

        $seatMap->delete();

        return redirect()
            ->route('companies.aircraft-base-types.seat-maps.index', [$company, $aircraftBaseType])
            ->with('success', 'Seat map deleted successfully.');
    }

    public function globalIndex(Company $company)
    {
        // Get aircraft base types that are in the company's fleet
        $aircraftTypes = AircraftBaseType::whereHas('aircraft', function($query) use ($company) {
                $query->where('company_id', $company->id);
            })
            ->with(['seatMaps' => function($query) {
                $query->where('user_id', auth()->id())
                      ->with(['configurations.seatType', 'aircraft'])
                      ->orderBy('is_default', 'desc')
                      ->orderBy('name');
            }])
            ->orderBy('manufacturer')
            ->orderBy('model')
            ->get();

        return view('seat-maps.global-index', compact('company', 'aircraftTypes'));
    }

    public function apiIndex(AircraftBaseType $aircraftBaseType)
    {
        $seatMaps = $aircraftBaseType->seatMaps()
            ->where('user_id', auth()->id())
            ->where('is_active', true)
            ->with(['configurations.seatType'])
            ->orderBy('is_default', 'desc')
            ->orderBy('name')
            ->get()
            ->map(function ($seatMap) {
                return [
                    'id' => $seatMap->id,
                    'name' => $seatMap->name,
                    'description' => $seatMap->description,
                    'is_default' => $seatMap->is_default,
                    'total_seats' => $seatMap->total_seats,
                    'seats_by_class' => $seatMap->seats_by_class,
                ];
            });

        return response()->json($seatMaps);
    }
}
