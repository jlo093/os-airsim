<x-app-layout>
    <x-company-nav :company="$company" />

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin=""/>

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Create Route - Step 3 of 3
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Assign aircraft and schedule for Flight {{ $routeData['flight_number'] ?? '' }}
                </p>
            </div>
            <a href="{{ route('companies.routes.create.step2', $company) }}"
               class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                ← Previous Step
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Progress Bar -->
            <div class="mb-8">
                <div class="flex items-center">
                    <div class="flex items-center text-green-600 dark:text-green-400">
                        <span class="flex items-center justify-center w-8 h-8 border-2 border-green-600 dark:border-green-400 rounded-full bg-green-600 dark:bg-green-400 text-white text-sm font-medium">
                            ✓
                        </span>
                        <span class="ml-2 text-sm font-medium">Airports</span>
                    </div>
                    <div class="flex-1 mx-4 h-0.5 bg-green-600 dark:bg-green-400"></div>
                    <div class="flex items-center text-green-600 dark:text-green-400">
                        <span class="flex items-center justify-center w-8 h-8 border-2 border-green-600 dark:border-green-400 rounded-full bg-green-600 dark:bg-green-400 text-white text-sm font-medium">
                            ✓
                        </span>
                        <span class="ml-2 text-sm font-medium">Flight Details</span>
                    </div>
                    <div class="flex-1 mx-4 h-0.5 bg-blue-600 dark:bg-blue-400"></div>
                    <div class="flex items-center text-blue-600 dark:text-blue-400">
                        <span class="flex items-center justify-center w-8 h-8 border-2 border-blue-600 dark:border-blue-400 rounded-full bg-blue-600 dark:bg-blue-400 text-white text-sm font-medium">
                            3
                        </span>
                        <span class="ml-2 text-sm font-medium">Aircraft & Schedule</span>
                    </div>
                </div>
            </div>

            <!-- Route Summary -->
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4 mb-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-blue-800 dark:text-blue-200">Flight Details</h3>
                            <div class="mt-1 text-sm text-blue-700 dark:text-blue-300">
                                <strong>Flight {{ ($company->iata_code ?? substr($company->name, 0, 2)) . ($routeData['flight_number'] ?? '') }}</strong>:
                                {{ $originAirport->iata_code }} → {{ $destinationAirport->iata_code }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Route Preview Map -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-semibold mb-4">Route Preview</h3>
                    <div id="routeMap" class="w-full h-96 rounded-lg border border-gray-300 dark:border-gray-700"></div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('companies.routes.store.step3', $company) }}">
                        @csrf

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                            <!-- Aircraft Selection -->
                            <div class="space-y-6">
                                <div>
                                    <x-input-label for="aircraft_id" :value="__('Select Aircraft')" />

                                    @php
                                        $runwayIssues = $aircraft->filter(fn($plane) => !$plane->runway_compatible)->count();
                                        $rangeIssues = $aircraft->filter(fn($plane) => $plane->baseType->range_nm < $plane->route_distance_nm)->count();
                                        $scheduleIssues = $aircraft->filter(fn($plane) => $plane->has_scheduling_conflicts)->count();
                                        $availableAircraft = $aircraft->filter(fn($plane) => $plane->can_fly_route && !$plane->has_scheduling_conflicts)->count();
                                    @endphp

                                    @if($rangeIssues > 0 || $scheduleIssues > 0 || $runwayIssues > 0)
                                        <div class="mt-2 p-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-md">
                                            <div class="flex">
                                                <div class="flex-shrink-0">
                                                    <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                                    </svg>
                                                </div>
                                                <div class="ml-3">
                                                    <p class="text-sm text-blue-800 dark:text-blue-200">
                                                        <strong>Aircraft Status Summary:</strong>
                                                        {{ $availableAircraft }} available
                                                        @if($rangeIssues > 0)
                                                            , {{ $rangeIssues }} with range issues
                                                        @endif
                                                        @if($runwayIssues > 0)
                                                            , {{ $runwayIssues }} with runway restrictions
                                                        @endif
                                                        @if($scheduleIssues > 0)
                                                            , {{ $scheduleIssues }} with schedule conflicts
                                                        @endif
                                                    </p>
                                                    <p class="text-xs text-blue-700 dark:text-blue-300 mt-1">
                                                        You can still select aircraft with limitations, but validation errors will occur during form submission.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="mt-3">
                                        @if($aircraft->count() > 0)
                                            <select id="aircraft_id" name="aircraft_id" class="w-full" required>
                                                <option value="">Select an aircraft...</option>
                                                @foreach($aircraft as $plane)
                                                    <option value="{{ $plane->id }}"
                                                        {{ old('aircraft_id') == $plane->id ? 'selected' : '' }}
                                                        data-registration="{{ $plane->registration }}"
                                                        data-current-airport="{{ $plane->currentAirport->iata_code ?? 'Unknown' }}"
                                                        data-range="{{ number_format($plane->baseType->range_nm ?? 0) }}"
                                                        data-route-distance="{{ number_format($plane->route_distance_nm ?? 0) }}"
                                                        data-can-fly="{{ $plane->can_fly_route ? 'true' : 'false' }}"
                                                        data-has-conflicts="{{ $plane->has_scheduling_conflicts ? 'true' : 'false' }}"
                                                        data-range-shortfall="{{ $plane->can_fly_route ? '' : number_format($plane->range_shortfall_nm) }}"
                                                        data-route-needed="{{ $plane->can_fly_route ? '' : number_format($plane->route_distance_nm) }}"
                                                        data-range-available="{{ $plane->can_fly_route ? '' : number_format($plane->baseType->range_nm) }}"
                                                        data-runway-compatible="{{ $plane->runway_compatible ? 'true' : 'false' }}"
                                                        data-can-use-origin="{{ $plane->can_use_origin_runway ? 'true' : 'false' }}"
                                                        data-can-use-destination="{{ $plane->can_use_destination_runway ? 'true' : 'false' }}"
                                                        data-min-runway="{{ $plane->baseType->minimum_runway_length_ft ? number_format($plane->baseType->minimum_runway_length_ft) : 'N/A' }}"
                                                        data-origin-max-runway="{{ $plane->origin_max_runway_ft ? number_format($plane->origin_max_runway_ft) : 'N/A' }}"
                                                        data-dest-max-runway="{{ $plane->destination_max_runway_ft ? number_format($plane->destination_max_runway_ft) : 'N/A' }}">
                                                        {{ $plane->baseType->full_name }} ({{ $plane->registration }})
                                                    </option>
                                                @endforeach
                                            </select>

                                            <!-- Aircraft Details Display -->
                                            <div id="aircraft_details" class="hidden mt-3 p-4 border rounded-lg"></div>
                                        @else
                                            <div class="text-center py-6 text-gray-500 dark:text-gray-400">
                                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                                </svg>
                                                <p class="mt-2">No available aircraft for this route.</p>
                                                <p class="text-sm">Make sure you have aircraft that are not currently in flight and can reach the destination.</p>
                                            </div>
                                        @endif
                                    </div>
                                    <x-input-error :messages="$errors->get('aircraft_id')" class="mt-2" />
                                </div>
                            </div>

                            <!-- Schedule Configuration -->
                            <div class="space-y-6">
                                <!-- Departure Time -->
                                <div>
                                    <x-input-label for="departure_time" :value="__('Departure Time')" />
                                    <x-text-input
                                        id="departure_time"
                                        name="departure_time"
                                        type="time"
                                        :value="old('departure_time')"
                                        required
                                        class="mt-1 block w-full" />
                                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                        End time will be calculated automatically based on flight duration
                                    </p>
                                    <x-input-error :messages="$errors->get('departure_time')" class="mt-2" />
                                </div>

                                <!-- Arrival Time Display -->
                                <div id="arrival_info" class="hidden">
                                    <x-input-label :value="__('Estimated Arrival Time')" />
                                    <div class="mt-1 p-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-md">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center">
                                                <svg class="h-5 w-5 text-blue-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                                </svg>
                                                <span class="text-sm font-medium text-blue-800 dark:text-blue-200">
                                                    Arrival: <span id="arrival_time_display">-</span>
                                                </span>
                                            </div>
                                            <div class="text-sm text-blue-700 dark:text-blue-300">
                                                Flight time: <span id="flight_duration_display">-</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Connection Flights -->
                                <div id="connections_section" class="hidden">
                                    <x-input-label :value="__('Potential Connections')" />
                                    <div id="connections_container" class="mt-1 space-y-2">
                                        <!-- Connections will be populated by JavaScript -->
                                    </div>
                                    <div id="no_connections" class="hidden mt-1 p-3 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-md">
                                        <p class="text-sm text-gray-600 dark:text-gray-400 text-center">
                                            No connecting flights found within 1-12 hour window
                                        </p>
                                    </div>
                                </div>

                                <!-- Operating Days -->
                                <div>
                                    <x-input-label :value="__('Operating Days')" />
                                    <div class="mt-3 grid grid-cols-7 gap-2">
                                        @php
                                            $days = [
                                                'monday' => 'Mon',
                                                'tuesday' => 'Tue', 
                                                'wednesday' => 'Wed',
                                                'thursday' => 'Thu',
                                                'friday' => 'Fri',
                                                'saturday' => 'Sat',
                                                'sunday' => 'Sun'
                                            ];
                                        @endphp
                                        @foreach($days as $value => $label)
                                            <div>
                                                <input type="checkbox" 
                                                       id="day_{{ $value }}" 
                                                       name="operating_days[]" 
                                                       value="{{ $value }}" 
                                                       class="sr-only"
                                                       {{ (is_array(old('operating_days')) && in_array($value, old('operating_days'))) ? 'checked' : '' }}>
                                                <label for="day_{{ $value }}" 
                                                       class="flex items-center justify-center p-2 border border-gray-200 dark:border-gray-700 rounded cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 text-sm font-medium text-center day-checkbox">
                                                    {{ $label }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                    <x-input-error :messages="$errors->get('operating_days')" class="mt-2" />
                                    <x-input-error :messages="$errors->get('operating_days.*')" class="mt-2" />
                                </div>

                                <!-- Effective Dates -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <x-input-label for="effective_from" :value="__('Effective From')" />
                                        <x-text-input 
                                            id="effective_from" 
                                            name="effective_from" 
                                            type="date" 
                                            :value="old('effective_from', date('Y-m-d'))" 
                                            required 
                                            class="mt-1 block w-full" />
                                        <x-input-error :messages="$errors->get('effective_from')" class="mt-2" />
                                    </div>

                                    <div>
                                        <x-input-label for="effective_until" :value="__('Effective Until (Optional)')" />
                                        <x-text-input 
                                            id="effective_until" 
                                            name="effective_until" 
                                            type="date" 
                                            :value="old('effective_until')" 
                                            class="mt-1 block w-full" />
                                        <x-input-error :messages="$errors->get('effective_until')" class="mt-2" />
                                    </div>
                                </div>

                                <!-- Notes -->
                                <div>
                                    <x-input-label for="notes" :value="__('Notes (Optional)')" />
                                    <textarea 
                                        id="notes" 
                                        name="notes" 
                                        rows="3" 
                                        class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                                        placeholder="Any additional notes about this route...">{{ old('notes') }}</textarea>
                                    <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                            <a href="{{ route('companies.routes.create.step2', $company) }}" 
                               class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                ← Previous
                            </a>
                            <x-primary-button>
                                {{ __('Create Route') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""></script>

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        // Route Preview Map
        document.addEventListener('DOMContentLoaded', function() {
            const originLat = {{ $originAirport->latitude ?? 0 }};
            const originLon = {{ $originAirport->longitude ?? 0 }};
            const destLat = {{ $destinationAirport->latitude ?? 0 }};
            const destLon = {{ $destinationAirport->longitude ?? 0 }};

            // Calculate center point and zoom level
            const centerLat = (originLat + destLat) / 2;
            const centerLon = (originLon + destLon) / 2;

            // Initialize map
            const map = L.map('routeMap').setView([centerLat, centerLon], 4);

            // Add OpenStreetMap tiles
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(map);

            // Custom airport icon
            const airportIcon = L.divIcon({
                className: 'custom-airport-marker',
                html: '<div style="background-color: #3b82f6; width: 12px; height: 12px; border-radius: 50%; border: 2px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.3);"></div>',
                iconSize: [12, 12],
                iconAnchor: [6, 6]
            });

            // Add origin marker
            const originMarker = L.marker([originLat, originLon], { icon: airportIcon }).addTo(map);
            originMarker.bindPopup(`<b>{{ $originAirport->iata_code }}</b><br>{{ $originAirport->name }}`);

            // Add destination marker
            const destMarker = L.marker([destLat, destLon], { icon: airportIcon }).addTo(map);
            destMarker.bindPopup(`<b>{{ $destinationAirport->iata_code }}</b><br>{{ $destinationAirport->name }}`);

            // Draw route line (great circle approximation with polyline)
            const routeLine = L.polyline([
                [originLat, originLon],
                [destLat, destLon]
            ], {
                color: '#3b82f6',
                weight: 3,
                opacity: 0.7,
                dashArray: '10, 10'
            }).addTo(map);

            // Fit bounds to show entire route
            map.fitBounds(routeLine.getBounds(), { padding: [50, 50] });
        });

        // Aircraft Selection with Select2
        document.addEventListener('DOMContentLoaded', function() {
            const aircraftSelect = $('#aircraft_id');

            // Initialize Select2
            aircraftSelect.select2({
                placeholder: 'Search for an aircraft...',
                allowClear: true,
                width: '100%',
                theme: 'default'
            });

            // Function to display aircraft details
            function displayAircraftDetails(option) {
                const detailsDiv = document.getElementById('aircraft_details');

                if (!option || !option.value) {
                    detailsDiv.classList.add('hidden');
                    return;
                }

                const canFly = option.dataset.canFly === 'true';
                const hasConflicts = option.dataset.hasConflicts === 'true';
                const runwayCompatible = option.dataset.runwayCompatible === 'true';
                const canUseOrigin = option.dataset.canUseOrigin === 'true';
                const canUseDestination = option.dataset.canUseDestination === 'true';

                let statusBadges = [];
                let statusClass = '';
                let detailsHtml = '';

                if (!canFly) {
                    statusClass = 'border-red-300 dark:border-red-700 bg-red-50 dark:bg-red-900/20';

                    // Check if it's a runway issue or range issue
                    if (!runwayCompatible) {
                        statusBadges.push(`
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-800 dark:text-red-200">
                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                Runway Restriction
                            </span>
                        `);

                        let runwayDetails = [];
                        if (!canUseOrigin) {
                            runwayDetails.push(`Origin runway: ${option.dataset.originMaxRunway} ft (requires ${option.dataset.minRunway} ft)`);
                        }
                        if (!canUseDestination) {
                            runwayDetails.push(`Destination runway: ${option.dataset.destMaxRunway} ft (requires ${option.dataset.minRunway} ft)`);
                        }

                        detailsHtml += `
                            <p class="text-xs text-red-600 dark:text-red-400 mt-2">
                                <strong>Runway incompatible:</strong> ${runwayDetails.join(' | ')}
                            </p>
                        `;
                    }

                    if (option.dataset.rangeShortfall && option.dataset.rangeShortfall !== '') {
                        statusBadges.push(`
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-800 dark:text-red-200">
                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                Range Issue
                            </span>
                        `);
                        detailsHtml += `
                            <p class="text-xs text-red-600 dark:text-red-400 mt-2">
                                <strong>Range shortfall:</strong> ${option.dataset.rangeShortfall} nm (needs ${option.dataset.routeNeeded} nm, has ${option.dataset.rangeAvailable} nm)
                            </p>
                        `;
                    }
                } else if (hasConflicts) {
                    statusClass = 'border-yellow-300 dark:border-yellow-700 bg-yellow-50 dark:bg-yellow-900/20';
                    statusBadges.push(`
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-800 dark:text-yellow-200">
                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            Schedule Conflict
                        </span>
                    `);
                    detailsHtml = `
                        <p class="text-xs text-yellow-600 dark:text-yellow-400 mt-2">
                            This aircraft has active scheduled routes that may conflict
                        </p>
                    `;
                } else {
                    statusClass = 'border-green-300 dark:border-green-700 bg-green-50 dark:bg-green-900/20';
                    statusBadges.push(`
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-200">
                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            Available
                        </span>
                    `);
                }

                detailsDiv.className = `mt-3 p-4 border rounded-lg ${statusClass}`;
                detailsDiv.innerHTML = `
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <div class="flex items-center space-x-2 mb-2 flex-wrap">
                                <p class="text-sm font-medium">${option.text}</p>
                                ${statusBadges.join('')}
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                Registration: ${option.dataset.registration}
                            </p>
                            ${detailsHtml}
                        </div>
                        <div class="text-right ml-4">
                            <p class="text-xs text-gray-600 dark:text-gray-400">
                                Currently at ${option.dataset.currentAirport}
                            </p>
                            <p class="text-xs text-gray-600 dark:text-gray-400">
                                Range: ${option.dataset.range} nm
                            </p>
                            <p class="text-xs text-gray-600 dark:text-gray-400">
                                Route: ${option.dataset.routeDistance} nm
                            </p>
                            ${option.dataset.minRunway !== 'N/A' ? `
                                <p class="text-xs text-gray-600 dark:text-gray-400">
                                    Min Runway: ${option.dataset.minRunway} ft
                                </p>
                            ` : ''}
                        </div>
                    </div>
                `;
                detailsDiv.classList.remove('hidden');
            }

            // Handle aircraft selection
            aircraftSelect.on('select2:select', function(e) {
                const selectedOption = e.params.data.element;
                displayAircraftDetails(selectedOption);
            });

            aircraftSelect.on('select2:clear', function() {
                document.getElementById('aircraft_details').classList.add('hidden');
            });

            // Display details if aircraft is pre-selected
            const selectedOption = document.querySelector('#aircraft_id option:checked');
            if (selectedOption && selectedOption.value) {
                displayAircraftDetails(selectedOption);
            }
        });

        // Operating days checkbox styling
        document.addEventListener('DOMContentLoaded', function() {
            const dayCheckboxes = document.querySelectorAll('input[name="operating_days[]"]');

            dayCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    const label = document.querySelector(`label[for="${this.id}"]`);

                    if (this.checked) {
                        label.classList.remove('border-gray-200', 'dark:border-gray-700');
                        label.classList.add('border-blue-500', 'bg-blue-50', 'dark:bg-blue-900/20', 'text-blue-700', 'dark:text-blue-200');
                    } else {
                        label.classList.remove('border-blue-500', 'bg-blue-50', 'dark:bg-blue-900/20', 'text-blue-700', 'dark:text-blue-200');
                        label.classList.add('border-gray-200', 'dark:border-gray-700');
                    }
                });
            });

            // Initialize selected states on page load
            dayCheckboxes.forEach(checkbox => {
                checkbox.dispatchEvent(new Event('change'));
            });
        });

        // Arrival time calculation and connections
        document.addEventListener('DOMContentLoaded', function() {
            const departureTimeInput = document.getElementById('departure_time');
            const aircraftSelect = document.getElementById('aircraft_id');
            const arrivalInfo = document.getElementById('arrival_info');
            const connectionsSection = document.getElementById('connections_section');
            const connectionsContainer = document.getElementById('connections_container');
            const noConnections = document.getElementById('no_connections');
            const routeData = @json($routeData);

            function calculateArrivalAndConnections() {
                const departureTime = departureTimeInput.value;
                const aircraftId = aircraftSelect ? aircraftSelect.value : null;

                if (!departureTime || !aircraftId || !routeData.origin_airport_id || !routeData.destination_airport_id) {
                    arrivalInfo.classList.add('hidden');
                    connectionsSection.classList.add('hidden');
                    return;
                }

                // Prepare data for AJAX request
                const data = {
                    origin_airport_id: routeData.origin_airport_id,
                    destination_airport_id: routeData.destination_airport_id,
                    aircraft_id: aircraftId,
                    departure_time: departureTime
                };

                // Show loading state
                document.getElementById('arrival_time_display').textContent = 'Calculating...';
                document.getElementById('flight_duration_display').textContent = 'Calculating...';
                arrivalInfo.classList.remove('hidden');
                connectionsContainer.innerHTML = '<div class="text-center text-sm text-gray-500">Loading connections...</div>';
                connectionsSection.classList.remove('hidden');
                noConnections.classList.add('hidden');

                // Make AJAX request
                fetch(`{{ route('companies.routes.calculate-arrival-connections', $company) }}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(data)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update arrival time display
                        document.getElementById('arrival_time_display').textContent = data.arrival_time;
                        document.getElementById('flight_duration_display').textContent = formatFlightDuration(data.flight_duration);

                        // Update connections display
                        if (data.connections && data.connections.length > 0) {
                            displayConnections(data.connections);
                        } else {
                            connectionsContainer.innerHTML = '';
                            noConnections.classList.remove('hidden');
                        }
                    } else {
                        console.error('Error calculating arrival time:', data);
                        document.getElementById('arrival_time_display').textContent = 'Error';
                        document.getElementById('flight_duration_display').textContent = 'Error';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('arrival_time_display').textContent = 'Error';
                    document.getElementById('flight_duration_display').textContent = 'Error';
                });
            }

            function formatFlightDuration(minutes) {
                const hours = Math.floor(minutes / 60);
                const remainingMinutes = minutes % 60;

                if (hours > 0) {
                    return `${hours}h ${remainingMinutes}m`;
                }
                return `${remainingMinutes}m`;
            }

            function displayConnections(connections) {
                connectionsContainer.innerHTML = '';

                connections.forEach(connection => {
                    const connectionElement = document.createElement('div');
                    connectionElement.className = 'p-3 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-md';

                    connectionElement.innerHTML = `
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <svg class="h-5 w-5 text-green-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div>
                                    <div class="text-sm font-medium text-green-800 dark:text-green-200">
                                        Flight ${connection.flight_number} → ${connection.destination}
                                    </div>
                                    <div class="text-xs text-green-700 dark:text-green-300">
                                        ${connection.destination_name}
                                    </div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-medium text-green-800 dark:text-green-200">
                                    ${connection.departure_time}
                                </div>
                                <div class="text-xs text-green-700 dark:text-green-300">
                                    ${connection.connection_time_formatted} connection
                                </div>
                            </div>
                        </div>
                        <div class="mt-2 text-xs text-green-700 dark:text-green-300">
                            <span class="font-medium">Aircraft:</span> ${connection.aircraft_type} |
                            <span class="font-medium">Distance:</span> ${connection.distance} nm |
                            <span class="font-medium">Flight time:</span> ${formatFlightDuration(connection.flight_duration)}
                        </div>
                    `;

                    connectionsContainer.appendChild(connectionElement);
                });
            }

            // Add event listeners
            departureTimeInput.addEventListener('change', calculateArrivalAndConnections);

            // Listen for aircraft selection changes (Select2 compatible)
            $('#aircraft_id').on('select2:select', function() {
                if (departureTimeInput.value) {
                    calculateArrivalAndConnections();
                }
            });

            // Calculate on page load if we have valid data
            if (aircraftSelect && aircraftSelect.value && departureTimeInput.value) {
                calculateArrivalAndConnections();
            }
        });
    </script>

    <style>
        .day-checkbox:has(input:checked) {
            border-color: rgb(59 130 246);
            background-color: rgb(239 246 255);
            color: rgb(29 78 216);
        }

        .dark .day-checkbox:has(input:checked) {
            background-color: rgb(30 58 138 / 0.2);
            color: rgb(147 197 253);
        }

        /* Select2 Dark Mode Styling */
        .dark .select2-container--default .select2-selection--single {
            background-color: rgb(17 24 39);
            border-color: rgb(55 65 81);
            color: rgb(209 213 219);
        }

        .dark .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: rgb(209 213 219);
        }

        .dark .select2-container--default .select2-selection--single .select2-selection__placeholder {
            color: rgb(107 114 128);
        }

        .dark .select2-container--default .select2-selection--single .select2-selection__arrow b {
            border-color: rgb(156 163 175) transparent transparent transparent;
        }

        .dark .select2-container--default.select2-container--open .select2-selection--single .select2-selection__arrow b {
            border-color: transparent transparent rgb(156 163 175) transparent;
        }

        .dark .select2-dropdown {
            background-color: rgb(31 41 55);
            border-color: rgb(55 65 81);
        }

        .dark .select2-container--default .select2-search--dropdown .select2-search__field {
            background-color: rgb(17 24 39);
            border-color: rgb(55 65 81);
            color: rgb(209 213 219);
        }

        .dark .select2-container--default .select2-results__option {
            color: rgb(209 213 219);
        }

        .dark .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background-color: rgb(59 130 246);
            color: white;
        }

        .dark .select2-container--default .select2-results__option[aria-selected="true"] {
            background-color: rgb(55 65 81);
        }

        /* Select2 sizing */
        .select2-container--default .select2-selection--single {
            height: 42px;
            padding: 6px 12px;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 28px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 40px;
        }
    </style>
</x-app-layout>