<x-app-layout>
    <x-company-nav :company="$company" />

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Market Analysis Results - {{ $company->name }}
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    {{ $analysis['origin']['iata_code'] }} → {{ $analysis['destination']['iata_code'] }}
                </p>
            </div>
            <a href="{{ route('companies.market-analysis.index', $company) }}?origin_id={{ $analysis['origin']['id'] }}&destination_id={{ $analysis['destination']['id'] }}"
               class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                ← New Analysis
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Route Overview -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Route Overview</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span class="font-medium text-gray-900 dark:text-gray-100">Origin:</span>
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ $analysis['origin']['name'] }} ({{ $analysis['origin']['iata_code'] }})</span>
                            </div>
                            <div class="text-sm text-gray-500 dark:text-gray-400 ml-7">
                                {{ $analysis['origin']['city'] }}, {{ $analysis['origin']['country'] ?? 'N/A' }}
                            </div>
                            <div class="text-sm text-gray-500 dark:text-gray-400 ml-7">
                                Traffic Level: {{ $analysis['airport_characteristics']['origin']['traffic_level_label'] }}
                            </div>
                        </div>
                        <div class="space-y-2">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span class="font-medium text-gray-900 dark:text-gray-100">Destination:</span>
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ $analysis['destination']['name'] }} ({{ $analysis['destination']['iata_code'] }})</span>
                            </div>
                            <div class="text-sm text-gray-500 dark:text-gray-400 ml-7">
                                {{ $analysis['destination']['city'] }}, {{ $analysis['destination']['country'] ?? 'N/A' }}
                            </div>
                            <div class="text-sm text-gray-500 dark:text-gray-400 ml-7">
                                Traffic Level: {{ $analysis['airport_characteristics']['destination']['traffic_level_label'] }}
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <div class="text-sm text-gray-600 dark:text-gray-400">Distance</div>
                            <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ number_format($analysis['route']['distance_nm']) }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">nautical miles</div>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <div class="text-sm text-gray-600 dark:text-gray-400">Category</div>
                            <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $analysis['route']['route_category'] }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ number_format($analysis['route']['distance_km']) }} km</div>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <div class="text-sm text-gray-600 dark:text-gray-400">Flight Time</div>
                            <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ floor($analysis['route']['estimated_flight_time_minutes'] / 60) }}h {{ $analysis['route']['estimated_flight_time_minutes'] % 60 }}m</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">estimated</div>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <div class="text-sm text-gray-600 dark:text-gray-400">Competitors</div>
                            <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $analysis['market_metrics']['competitor_count'] }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">companies</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Market Metrics -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Market Metrics</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="p-4 border border-gray-200 dark:border-gray-700 rounded-lg">
                            <div class="text-sm text-gray-600 dark:text-gray-400 mb-1">Market Opportunity</div>
                            <div class="text-xl font-semibold text-gray-900 dark:text-gray-100">{{ $analysis['market_metrics']['market_opportunity'] }}</div>
                        </div>
                        <div class="p-4 border border-gray-200 dark:border-gray-700 rounded-lg">
                            <div class="text-sm text-gray-600 dark:text-gray-400 mb-1">Competitiveness</div>
                            <div class="text-xl font-semibold text-gray-900 dark:text-gray-100">{{ $analysis['market_metrics']['competitiveness'] }}</div>
                        </div>
                        <div class="p-4 border border-gray-200 dark:border-gray-700 rounded-lg">
                            <div class="text-sm text-gray-600 dark:text-gray-400 mb-1">Market Saturation</div>
                            <div class="text-xl font-semibold text-gray-900 dark:text-gray-100">{{ $analysis['market_metrics']['market_saturation'] }}</div>
                        </div>
                    </div>
                    <div class="mt-4 text-sm text-gray-600 dark:text-gray-400">
                        <strong>Total Routes:</strong> {{ $analysis['market_metrics']['total_routes'] }} | 
                        <strong>Weekly Flights:</strong> {{ $analysis['market_metrics']['total_weekly_flights'] }}
                    </div>
                </div>
            </div>

            <!-- Competitors -->
            @if(count($analysis['competitors']) > 0)
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Competitors</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Company</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Routes</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Frequency/Week</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Upcoming Flights (30d)</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aircraft Types</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($analysis['competitors'] as $competitor)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-medium text-gray-900 dark:text-gray-100">{{ $competitor['company_name'] }}</div>
                                        @if($competitor['iata_code'])
                                            <div class="text-sm text-gray-500 dark:text-gray-400">{{ $competitor['iata_code'] }}</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                        {{ $competitor['routes_count'] }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                        {{ $competitor['average_frequency_per_week'] }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                        {{ $competitor['upcoming_flights_30d'] }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($competitor['aircraft_types'] as $type)
                                                <span class="px-2 py-1 bg-gray-100 dark:bg-gray-700 rounded text-xs">{{ $type }}</span>
                                            @endforeach
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @else
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="text-center py-8">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">No Competitors</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">This route appears to be unserved. Great opportunity!</p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Viable Aircraft -->
            @if(count($analysis['viable_aircraft']) > 0)
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Viable Aircraft Types</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aircraft</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Capacity</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Range</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Flight Time</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Est. Fuel Cost</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Est. Airport Fees</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Suitability</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($analysis['viable_aircraft'] as $aircraft)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-medium text-gray-900 dark:text-gray-100">{{ $aircraft['full_name'] }}</div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ $aircraft['manufacturer'] }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                        {{ $aircraft['passenger_capacity'] }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                        {{ number_format($aircraft['range_nm']) }} nm
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                        {{ floor($aircraft['estimated_flight_time_minutes'] / 60) }}h {{ $aircraft['estimated_flight_time_minutes'] % 60 }}m
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                        ${{ number_format($aircraft['estimated_fuel_cost'], 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                        ${{ number_format($aircraft['estimated_airport_fees'], 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $score = $aircraft['suitability_score'];
                                            if ($score >= 80) {
                                                $bgClass = 'bg-green-100 dark:bg-green-800';
                                                $textClass = 'text-green-800 dark:text-green-100';
                                            } elseif ($score >= 60) {
                                                $bgClass = 'bg-yellow-100 dark:bg-yellow-800';
                                                $textClass = 'text-yellow-800 dark:text-yellow-100';
                                            } else {
                                                $bgClass = 'bg-red-100 dark:bg-red-800';
                                                $textClass = 'text-red-800 dark:text-red-100';
                                            }
                                        @endphp
                                        <span class="px-2 py-1 {{ $bgClass }} {{ $textClass }} rounded text-xs font-medium">
                                            {{ $score }}/100
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            <!-- Operating Costs -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Estimated Operating Costs</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Airport Fees</h4>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Origin Takeoff Fee:</span>
                                    <span class="font-medium text-gray-900 dark:text-gray-100">${{ number_format($analysis['airport_fees']['origin']['takeoff_fee'], 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Destination Landing Fee:</span>
                                    <span class="font-medium text-gray-900 dark:text-gray-100">${{ number_format($analysis['airport_fees']['destination']['landing_fee'], 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Parking Fee:</span>
                                    <span class="font-medium text-gray-900 dark:text-gray-100">${{ number_format($analysis['airport_fees']['destination']['parking_fee'], 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Passenger Fees (per passenger):</span>
                                    <span class="font-medium text-gray-900 dark:text-gray-100">${{ number_format($analysis['airport_fees']['per_passenger_total'], 2) }}</span>
                                </div>
                                <div class="border-t border-gray-200 dark:border-gray-700 pt-2 mt-2">
                                    <div class="flex justify-between font-semibold">
                                        <span>Total per Flight:</span>
                                        <span class="text-lg">${{ number_format($analysis['airport_fees']['total_per_flight'], 2) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div>
                            <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Fuel Costs</h4>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Current Price:</span>
                                    <span class="font-medium text-gray-900 dark:text-gray-100">${{ number_format($analysis['fuel_costs']['current_price_per_ton'], 2) }}/ton</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Average Fuel Cost:</span>
                                    <span class="font-medium text-gray-900 dark:text-gray-100">${{ number_format($analysis['fuel_costs']['average_cost'], 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Min Fuel Cost:</span>
                                    <span class="font-medium text-gray-900 dark:text-gray-100">${{ number_format($analysis['fuel_costs']['min_cost'], 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Max Fuel Cost:</span>
                                    <span class="font-medium text-gray-900 dark:text-gray-100">${{ number_format($analysis['fuel_costs']['max_cost'], 2) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Existing Routes -->
            @if(count($analysis['existing_routes']) > 0)
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Existing Routes</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Flight</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Company</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aircraft</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Schedule</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Operating Days</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($analysis['existing_routes'] as $route)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-medium text-gray-900 dark:text-gray-100">{{ $route['flight_number'] }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900 dark:text-gray-100">{{ $route['company'] }}</div>
                                        @if($route['company_iata'])
                                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $route['company_iata'] }}</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                        {{ $route['aircraft'] }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                        @if($route['departure_time'] && $route['arrival_time'])
                                            {{ $route['departure_time'] }} → {{ $route['arrival_time'] }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                        {{ $route['operating_days'] }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            <!-- Frequency Statistics -->
            @if(isset($analysis['frequency_statistics']))
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Flight Frequency Statistics</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <div class="text-sm text-gray-600 dark:text-gray-400">Total Flights (Next 30 Days)</div>
                            <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $analysis['frequency_statistics']['total_flights_next_30d'] }}</div>
                        </div>
                        <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <div class="text-sm text-gray-600 dark:text-gray-400">Average per Week</div>
                            <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $analysis['frequency_statistics']['average_per_week'] }}</div>
                        </div>
                        @if(!empty($analysis['frequency_statistics']['by_day_of_week']))
                        <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <div class="text-sm text-gray-600 dark:text-gray-400 mb-2">Flights by Day</div>
                            <div class="space-y-1 text-xs">
                                @foreach($analysis['frequency_statistics']['by_day_of_week'] as $day => $count)
                                    <div class="flex justify-between">
                                        <span>{{ $day }}:</span>
                                        <span class="font-medium">{{ $count }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>
</x-app-layout>

