<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ $airline->name }} ({{ $airline->iata_code }})
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Based in {{ $airline->homeAirport->city }}, {{ $airline->homeAirport->country->name ?? 'Unknown' }}
                    • Incorporated {{ $airline->created_at->format('M Y') }}
                </p>
            </div>
            <a href="{{ route('airlines.index') }}" class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                ← Back to Airlines
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Key Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="p-2 bg-blue-100 dark:bg-blue-900 rounded-lg mr-3">
                            <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Fleet Size</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $statistics['total_aircraft'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="p-2 bg-green-100 dark:bg-green-900 rounded-lg mr-3">
                            <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Routes</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $statistics['total_routes'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="p-2 bg-purple-100 dark:bg-purple-900 rounded-lg mr-3">
                            <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Employees</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $statistics['total_crew'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="p-2 bg-yellow-100 dark:bg-yellow-900 rounded-lg mr-3">
                            <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Capacity</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ number_format($statistics['total_passenger_capacity']) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Route Map -->
            @if(count($routeMapData['routes']) > 0)
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Route Network</h3>
                    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
                        {{ count($routeMapData['routes']) }} routes connecting {{ $statistics['airports_served'] }} airports across {{ $statistics['countries_served'] }} countries
                    </div>
                    <div id="routeMap" style="height: 500px; width: 100%;" class="rounded-lg"></div>
                </div>
            </div>
            @endif

            <!-- Detailed Statistics -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                
                <!-- Fleet Details -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Fleet Details</h3>
                        
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600 dark:text-gray-400">Total Aircraft</span>
                                <span class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $statistics['total_aircraft'] }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600 dark:text-gray-400">Passenger Capacity</span>
                                <span class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ number_format($statistics['total_passenger_capacity']) }}</span>
                            </div>
                        </div>

                        @if(count($statistics['fleet_breakdown']) > 0)
                        <div class="mt-6">
                            <h4 class="text-md font-medium text-gray-700 dark:text-gray-300 mb-3">Aircraft Types</h4>
                            <div class="space-y-2">
                                @foreach($statistics['fleet_breakdown'] as $type => $details)
                                <div class="flex justify-between items-center p-2 bg-gray-50 dark:bg-gray-700 rounded">
                                    <div>
                                        <span class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $details['manufacturer'] }} {{ $details['model'] }}</span>
                                    </div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">{{ $details['count'] }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Operational Statistics -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Operations (Last 30 Days)</h3>
                        
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600 dark:text-gray-400">Flights Completed</span>
                                <span class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ number_format($statistics['flights_completed']) }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600 dark:text-gray-400">Passengers Transported</span>
                                <span class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ number_format($statistics['passengers_transported']) }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600 dark:text-gray-400">Network Coverage</span>
                                <span class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $statistics['countries_served'] }} countries, {{ $statistics['airports_served'] }} airports</span>
                            </div>
                        </div>

                        <!-- Crew Breakdown -->
                        @if($statistics['total_crew'] > 0)
                        <div class="mt-6">
                            <h4 class="text-md font-medium text-gray-700 dark:text-gray-300 mb-3">Crew Composition</h4>
                            <div class="space-y-2">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Captains</span>
                                    <span class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $statistics['crew_breakdown']['captains'] }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">First Officers</span>
                                    <span class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $statistics['crew_breakdown']['first_officers'] }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Flight Attendants</span>
                                    <span class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $statistics['crew_breakdown']['flight_attendants'] }}</span>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(count($routeMapData['routes']) > 0)
    <!-- Map Scripts -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize map
            const map = L.map('routeMap').setView([20, 0], 2);
            
            // Add tile layer
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);
            
            // Route data from controller
            const routeData = @json($routeMapData);
            
            // Create airport markers
            const airports = {};
            routeData.airports.forEach(airport => {
                const marker = L.circleMarker([airport.latitude, airport.longitude], {
                    color: airport.is_hub ? '#dc2626' : '#2563eb',
                    fillColor: airport.is_hub ? '#fef2f2' : '#eff6ff',
                    fillOpacity: 0.8,
                    radius: airport.is_hub ? 8 : 5,
                    weight: 2
                }).addTo(map);
                
                marker.bindPopup(`
                    <div class="text-center">
                        <strong>${airport.iata_code}</strong><br>
                        ${airport.name}<br>
                        <small>${airport.city}, ${airport.country}</small>
                        ${airport.is_hub ? '<br><span class="text-red-600 font-semibold">HUB</span>' : ''}
                    </div>
                `);
                
                airports[airport.iata_code] = {
                    marker: marker,
                    lat: airport.latitude,
                    lng: airport.longitude
                };
            });
            
            // Draw routes
            routeData.routes.forEach(route => {
                const origin = airports[route.origin];
                const destination = airports[route.destination];
                
                if (origin && destination) {
                    const polyline = L.polyline([
                        [origin.lat, origin.lng],
                        [destination.lat, destination.lng]
                    ], {
                        color: '#3b82f6',
                        weight: 2,
                        opacity: 0.6
                    }).addTo(map);
                    
                    polyline.bindPopup(`
                        <div class="text-center">
                            <strong>${route.origin} → ${route.destination}</strong><br>
                            <small>Distance: ${Math.round(route.distance)} nm</small>
                        </div>
                    `);
                }
            });
            
            // Fit map to show all routes
            if (routeData.airports.length > 0) {
                const group = new L.featureGroup(Object.values(airports).map(a => a.marker));
                map.fitBounds(group.getBounds().pad(0.1));
            }
        });
    </script>
    @endif
</x-app-layout>