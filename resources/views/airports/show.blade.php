<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ $airport->name }}
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    {{ $airport->iata_code }} • {{ $airport->icao_code }} • {{ $airport->city }}, {{ $airport->country->name }}
                </p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('airports.by-country', $airport->country) }}" class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                    ← Back to {{ $airport->country->name }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Tab Navigation -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="border-b border-gray-200 dark:border-gray-700">
                    <nav class="flex space-x-8 px-6" aria-label="Tabs">
                        <button data-tab="overview" class="airport-tab active whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm focus:outline-none">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Overview
                        </button>
                        @if($airport->runways->count() > 0)
                        <button data-tab="runways" class="airport-tab whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm focus:outline-none">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            Runways
                        </button>
                        @endif
                        <button data-tab="fees" class="airport-tab whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm focus:outline-none">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                            Fees & Charges
                        </button>
                        <button data-tab="flights" class="airport-tab whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm focus:outline-none">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                            Flights
                            <span class="ml-1 text-xs bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-2 py-1 rounded-full">
                                {{ $departures->count() + $arrivals->count() }}
                            </span>
                        </button>
                        <button data-tab="slots" class="airport-tab whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm focus:outline-none">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Slot Management
                        </button>
                        @if($airport->latitude && $airport->longitude)
                        <button data-tab="location" class="airport-tab whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm focus:outline-none">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Location
                        </button>
                        @endif
                    </nav>
                </div>
            </div>

            <!-- Tab Content -->
            <div class="tab-content space-y-6">
                <!-- Overview Tab -->
                <div id="overview-content" class="tab-panel">
                    <!-- Airport Information -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-medium mb-6">Airport Information</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2">
                                Basic Information
                            </h4>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Full Name:</span>
                                    <span class="font-medium">{{ $airport->name }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">IATA Code:</span>
                                    <span class="font-medium">{{ $airport->iata_code }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">ICAO Code:</span>
                                    <span class="font-medium">{{ $airport->icao_code }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">City:</span>
                                    <span class="font-medium">{{ $airport->city }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Country:</span>
                                    <span class="font-medium">{{ $airport->country->name }}</span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2">
                                Geographic Data
                            </h4>
                            <div class="space-y-2">
                                @if($airport->latitude && $airport->longitude)
                                    <div class="flex justify-between">
                                        <span class="text-gray-600 dark:text-gray-400">Latitude:</span>
                                        <span class="font-medium">{{ number_format($airport->latitude, 6) }}°</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600 dark:text-gray-400">Longitude:</span>
                                        <span class="font-medium">{{ number_format($airport->longitude, 6) }}°</span>
                                    </div>
                                @endif
                                @if($airport->elevation_ft)
                                    <div class="flex justify-between">
                                        <span class="text-gray-600 dark:text-gray-400">Elevation:</span>
                                        <span class="font-medium">{{ number_format($airport->elevation_ft) }} ft</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600 dark:text-gray-400">Elevation (m):</span>
                                        <span class="font-medium">{{ number_format($airport->elevation_ft * 0.3048, 1) }} m</span>
                                    </div>
                                @endif
                                @if($airport->timezone)
                                    <div class="flex justify-between">
                                        <span class="text-gray-600 dark:text-gray-400">Timezone:</span>
                                        <span class="font-medium">{{ $airport->timezone }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div>
                            <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2">
                                Game Statistics
                            </h4>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Airlines Based Here:</span>
                                    <span class="font-medium">{{ $airlinesBasedHere }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Nearby Airports:</span>
                                    <span class="font-medium">{{ $nearbyAirports->count() }} within 200km</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
                </div>

                <!-- Runways Tab -->
                @if($airport->runways->count() > 0)
                <div id="runways-content" class="tab-panel hidden">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-medium mb-6">Runways</h3>

                        <div class="space-y-4">
                            @foreach($airport->runways as $runway)
                                <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                                    <div class="flex items-center justify-between mb-3">
                                        <div class="flex items-center space-x-3">
                                            <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                                {{ $runway->designator }}
                                            </h4>
                                            @if($runway->is_active)
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                                    Active
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                                                    Inactive
                                                </span>
                                            @endif
                                        </div>
                                        @if($runway->surface_type)
                                            <div class="text-sm text-gray-600 dark:text-gray-400 font-medium">
                                                {{ $runway->surface_type }}
                                            </div>
                                        @endif
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                                        @if($runway->length_ft)
                                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                                                <div class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Length</div>
                                                <div class="font-medium">{{ number_format($runway->length_ft) }} ft</div>
                                                <div class="text-xs text-gray-500 dark:text-gray-400">{{ number_format($runway->length_ft * 0.3048, 0) }} m</div>
                                            </div>
                                        @endif

                                        @if($runway->width_ft)
                                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                                                <div class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Width</div>
                                                <div class="font-medium">{{ $runway->width_ft }} ft</div>
                                                <div class="text-xs text-gray-500 dark:text-gray-400">{{ number_format($runway->width_ft * 0.3048, 1) }} m</div>
                                            </div>
                                        @endif

                                        @if($runway->heading_degrees)
                                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                                                <div class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Heading</div>
                                                <div class="font-medium">{{ $runway->heading_degrees }}°</div>
                                                <div class="text-xs text-gray-500 dark:text-gray-400">Magnetic</div>
                                            </div>
                                        @endif

                                        @if($runway->elevation_ft)
                                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                                                <div class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Elevation</div>
                                                <div class="font-medium">{{ number_format($runway->elevation_ft) }} ft</div>
                                                <div class="text-xs text-gray-500 dark:text-gray-400">{{ number_format($runway->elevation_ft * 0.3048, 0) }} m</div>
                                            </div>
                                        @endif
                                    </div>

                                    @if($runway->notes)
                                        <div class="mt-3 p-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
                                            <div class="flex items-start">
                                                <svg class="w-4 h-4 text-blue-600 dark:text-blue-400 mt-0.5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                <div class="text-sm text-blue-700 dark:text-blue-300">
                                                    {{ $runway->notes }}
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        @if($airport->runways->count() > 1)
                            <div class="mt-6 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-gray-600 dark:text-gray-400">Total Runways:</span>
                                    <span class="font-medium">{{ $airport->runways->count() }}</span>
                                </div>
                                @if($airport->runways->where('is_active', true)->count() > 0)
                                    <div class="flex items-center justify-between text-sm mt-2">
                                        <span class="text-gray-600 dark:text-gray-400">Active Runways:</span>
                                        <span class="font-medium text-green-600 dark:text-green-400">{{ $airport->runways->where('is_active', true)->count() }}</span>
                                    </div>
                                @endif
                                @if($airport->runways->where('length_ft', '>', 0)->count() > 0)
                                    <div class="flex items-center justify-between text-sm mt-2">
                                        <span class="text-gray-600 dark:text-gray-400">Longest Runway:</span>
                                        <span class="font-medium">{{ number_format($airport->runways->max('length_ft')) }} ft ({{ number_format($airport->runways->max('length_ft') * 0.3048, 0) }} m)</span>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
                </div>
                @endif

                <!-- Fees Tab -->
                <div id="fees-content" class="tab-panel hidden">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-medium mb-6">Airport Fees & Charges</h3>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Landing & Take-off Fees -->
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-4">
                                Landing & Take-off Fees
                            </h4>
                            <div class="space-y-3">
                                <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                    <span class="text-gray-600 dark:text-gray-400">Per tonne MTOW:</span>
                                    <span class="font-medium">${{ number_format($fees->landing_fee_per_tonne, 2) }}</span>
                                </div>
                                @if($fees->landing_fee_cap)
                                    <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                        <span class="text-gray-600 dark:text-gray-400">Maximum fee:</span>
                                        <span class="font-medium">${{ number_format($fees->landing_fee_cap, 2) }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Passenger Charges -->
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-4">
                                Passenger Charges
                            </h4>
                            <div class="space-y-3">
                                <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                    <span class="text-gray-600 dark:text-gray-400">Terminal use fee:</span>
                                    <span class="font-medium">${{ number_format($fees->passenger_facilities_charge, 2) }}</span>
                                </div>
                                <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                    <span class="text-gray-600 dark:text-gray-400">Security charge:</span>
                                    <span class="font-medium">${{ number_format($fees->passenger_security_charge, 2) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Parking Fees -->
                    <div class="mt-6">
                        <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-4">
                            Aircraft Parking Fees (per hour)
                        </h4>
                        <div class="mb-4 p-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-blue-600 dark:text-blue-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="text-sm text-blue-700 dark:text-blue-300">
                                    First {{ $fees->free_parking_hours }} hours are free of charge
                                </span>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                            <div class="text-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <div class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Category A</div>
                                <div class="text-sm text-gray-600 dark:text-gray-400 mb-2">Small Aircraft</div>
                                <div class="font-medium text-lg">${{ number_format($fees->parking_fee_cat_a, 2) }}</div>
                            </div>
                            <div class="text-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <div class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Category B</div>
                                <div class="text-sm text-gray-600 dark:text-gray-400 mb-2">Light Jets</div>
                                <div class="font-medium text-lg">${{ number_format($fees->parking_fee_cat_b, 2) }}</div>
                            </div>
                            <div class="text-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <div class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Category C</div>
                                <div class="text-sm text-gray-600 dark:text-gray-400 mb-2">Medium Jets</div>
                                <div class="font-medium text-lg">${{ number_format($fees->parking_fee_cat_c, 2) }}</div>
                            </div>
                            <div class="text-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <div class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Category D</div>
                                <div class="text-sm text-gray-600 dark:text-gray-400 mb-2">Heavy Aircraft</div>
                                <div class="font-medium text-lg">${{ number_format($fees->parking_fee_cat_d, 2) }}</div>
                            </div>
                            <div class="text-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <div class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Category E</div>
                                <div class="text-sm text-gray-600 dark:text-gray-400 mb-2">Super Heavy</div>
                                <div class="font-medium text-lg">${{ number_format($fees->parking_fee_cat_e, 2) }}</div>
                            </div>
                            <div class="text-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <div class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Category F</div>
                                <div class="text-sm text-gray-600 dark:text-gray-400 mb-2">Cargo/Freight</div>
                                <div class="font-medium text-lg">${{ number_format($fees->parking_fee_cat_f, 2) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
                </div>

                <!-- Flights Tab -->
                <div id="flights-content" class="tab-panel hidden">
                    <!-- Flight Information -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Departures -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-medium">Departures</h3>
                            <div class="flex items-center text-blue-600 dark:text-blue-400">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                                </svg>
                                <span class="text-sm font-medium">{{ $departures->count() }} today</span>
                            </div>
                        </div>

                        @if($departures->count() > 0)
                            <div class="space-y-3">
                                @foreach($departures as $departure)
                                    <div class="flex items-center justify-between p-3 border border-gray-200 dark:border-gray-700 rounded-lg">
                                        <div class="flex-1">
                                            <div class="flex items-center space-x-2">
                                                <span class="font-medium text-blue-600 dark:text-blue-400">
                                                    {{ $departure->company->name }} {{ $departure->flight_number }}
                                                </span>
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                                    @if($departure->status === 'scheduled')
                                                        bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                                    @elseif($departure->status === 'delayed')
                                                        bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                                    @elseif($departure->status === 'cancelled')
                                                        bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                                                    @else
                                                        bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200
                                                    @endif">
                                                    {{ ucfirst($departure->status) }}
                                                </span>
                                            </div>
                                            <div class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                                @if($departure->destinationAirport)
                                                    To {{ $departure->destinationAirport->iata_code }} • {{ $departure->destinationAirport->city }}
                                                @elseif($departure->route && $departure->route->destinationAirport)
                                                    To {{ $departure->route->destinationAirport->iata_code }} • {{ $departure->route->destinationAirport->city }}
                                                @endif
                                            </div>
                                            @if($departure->aircraft)
                                                <div class="text-xs text-gray-500 dark:text-gray-500 mt-1">
                                                    {{ $departure->aircraft->registration }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="text-right">
                                            @if($departure->status === 'cancelled')
                                                <div class="font-medium text-red-600 dark:text-red-400">
                                                    Cancelled
                                                </div>
                                            @else
                                                <div class="font-medium">
                                                    {{ $departure->effective_departure->format('H:i') }}
                                                </div>
                                                @if($departure->status === 'delayed' && $departure->delay_minutes > 0)
                                                    <div class="text-xs text-yellow-600 dark:text-yellow-400">
                                                        +{{ $departure->delay_minutes }}min
                                                    </div>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                                </svg>
                                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">No departures scheduled for today</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Arrivals -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-medium">Arrivals</h3>
                            <div class="flex items-center text-green-600 dark:text-green-400">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                                </svg>
                                <span class="text-sm font-medium">{{ $arrivals->count() }} today</span>
                            </div>
                        </div>

                        @if($arrivals->count() > 0)
                            <div class="space-y-3">
                                @foreach($arrivals as $arrival)
                                    <div class="flex items-center justify-between p-3 border border-gray-200 dark:border-gray-700 rounded-lg">
                                        <div class="flex-1">
                                            <div class="flex items-center space-x-2">
                                                <span class="font-medium text-green-600 dark:text-green-400">
                                                    {{ $arrival->company->name }} {{ $arrival->flight_number }}
                                                </span>
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                                    @if($arrival->status === 'scheduled')
                                                        bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                                    @elseif($arrival->status === 'delayed')
                                                        bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                                    @elseif($arrival->status === 'cancelled')
                                                        bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                                                    @else
                                                        bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200
                                                    @endif">
                                                    {{ ucfirst($arrival->status) }}
                                                </span>
                                            </div>
                                            <div class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                                @if($arrival->originAirport)
                                                    From {{ $arrival->originAirport->iata_code }} • {{ $arrival->originAirport->city }}
                                                @elseif($arrival->route && $arrival->route->originAirport)
                                                    From {{ $arrival->route->originAirport->iata_code }} • {{ $arrival->route->originAirport->city }}
                                                @endif
                                            </div>
                                            @if($arrival->aircraft)
                                                <div class="text-xs text-gray-500 dark:text-gray-500 mt-1">
                                                    {{ $arrival->aircraft->registration }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="text-right">
                                            @if($arrival->status === 'cancelled')
                                                <div class="font-medium text-red-600 dark:text-red-400">
                                                    Cancelled
                                                </div>
                                            @else
                                                <div class="font-medium">
                                                    {{ $arrival->effective_arrival->format('H:i') }}
                                                </div>
                                                @if($arrival->status === 'delayed' && $arrival->delay_minutes > 0)
                                                    <div class="text-xs text-yellow-600 dark:text-yellow-400">
                                                        +{{ $arrival->delay_minutes }}min
                                                    </div>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                                </svg>
                                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">No arrivals scheduled for today</p>
                            </div>
                        @endif
                    </div>
                </div>
                    </div>
                </div>
                </div>

                <!-- Slot Management Tab -->
                <div id="slots-content" class="tab-panel hidden">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-lg font-medium">Airport Slot Management</h3>
                                <div class="flex items-center space-x-2">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">5-minute intervals based on</span>
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                        {{ $airport->runways->where('is_active', true)->count() }} active runway{{ $airport->runways->where('is_active', true)->count() !== 1 ? 's' : '' }}
                                    </span>
                                </div>
                            </div>

                            <!-- Slot Capacity Info -->
                            <div class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                                    <div class="text-sm text-blue-700 dark:text-blue-300 font-medium">Slot Capacity</div>
                                    <div class="text-2xl font-bold text-blue-900 dark:text-blue-100">{{ max(1, $airport->runways->where('is_active', true)->count()) }}</div>
                                    <div class="text-xs text-blue-600 dark:text-blue-400">movements per 5-min slot</div>
                                </div>
                                <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
                                    <div class="text-sm text-green-700 dark:text-green-300 font-medium">Daily Capacity</div>
                                    <div class="text-2xl font-bold text-green-900 dark:text-green-100">{{ max(1, $airport->runways->where('is_active', true)->count()) * 288 }}</div>
                                    <div class="text-xs text-green-600 dark:text-green-400">movements per day (288 slots)</div>
                                </div>
                                <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg p-4">
                                    <div class="text-sm text-amber-700 dark:text-amber-300 font-medium">Slot System</div>
                                    <div class="text-lg font-bold text-amber-900 dark:text-amber-100">Active</div>
                                    <div class="text-xs text-amber-600 dark:text-amber-400">managing flight capacity</div>
                                </div>
                            </div>

                            <!-- Date Selector for Slot View -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Select Date to View Slot Utilization</label>
                                <div class="flex items-center space-x-4">
                                    <input type="date" 
                                           id="slot-date" 
                                           value="{{ now()->format('Y-m-d') }}" 
                                           min="{{ now()->format('Y-m-d') }}"
                                           max="{{ now()->addDays(30)->format('Y-m-d') }}"
                                           class="border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                                    <button id="load-slots" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                        </svg>
                                        Load Slot Data
                                    </button>
                                </div>
                            </div>

                            <!-- Slot Utilization Display -->
                            <div id="slot-data-container" class="hidden">
                                <div class="border border-gray-200 dark:border-gray-700 rounded-lg">
                                    <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 border-b border-gray-200 dark:border-gray-600">
                                        <h4 class="text-md font-medium">Hourly Slot Utilization</h4>
                                    </div>
                                    <div class="p-4">
                                        <div id="hourly-chart" class="mb-6">
                                            <!-- Hourly utilization chart will be loaded here -->
                                        </div>
                                        <div id="detailed-slots" class="space-y-2">
                                            <!-- Detailed slot information will be loaded here -->
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Loading State -->
                            <div id="slot-loading" class="hidden text-center py-8">
                                <div class="inline-flex items-center">
                                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Loading slot data...
                                </div>
                            </div>

                            <!-- Instructions -->
                            <div class="mt-6 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <h5 class="text-sm font-medium text-gray-900 dark:text-gray-100 mb-2">How Airport Slots Work</h5>
                                <ul class="text-sm text-gray-600 dark:text-gray-400 space-y-1 list-disc list-inside">
                                    <li>Each 5-minute time slot can accommodate up to {{ max(1, $airport->runways->where('is_active', true)->count()) }} flight movements (based on active runways)</li>
                                    <li>Both departures and arrivals count toward the slot capacity</li>
                                    <li>Flights are automatically assigned to slots during scheduling</li>
                                    <li>Slot conflicts prevent flights from being scheduled at over-capacity times</li>
                                    <li>Runway status changes automatically update slot capacity for future dates</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Location Tab -->
                @if($airport->latitude && $airport->longitude)
                <div id="location-content" class="tab-panel hidden">
                    <!-- Interactive Satellite Map -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-medium mb-4">Satellite View</h3>
                        <div class="relative">
                            <div id="airport-map" class="w-full h-96 rounded-lg border border-gray-200 dark:border-gray-700"></div>
                            <div class="absolute top-2 right-2 bg-white dark:bg-gray-800 px-2 py-1 rounded shadow text-xs text-gray-600 dark:text-gray-400">
                                {{ number_format($airport->latitude, 4) }}°, {{ number_format($airport->longitude, 4) }}°
                            </div>
                        </div>
                    </div>
                </div>

                    <!-- Nearby Airports -->
                    @if($nearbyAirports->count() > 0)
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mt-6">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-medium mb-4">Nearby Airports (within ~200km)</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($nearbyAirports as $nearbyAirport)
                                <a href="{{ route('airports.show', $nearbyAirport) }}"
                                   class="block p-4 border border-gray-200 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h4 class="font-medium text-gray-900 dark:text-gray-100">
                                                {{ $nearbyAirport->iata_code }}
                                            </h4>
                                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                                {{ $nearbyAirport->name }}
                                            </p>
                                            <p class="text-xs text-gray-500 dark:text-gray-500">
                                                {{ $nearbyAirport->city }}, {{ $nearbyAirport->country->name }}
                                            </p>
                                        </div>
                                        @if($nearbyAirport->latitude && $nearbyAirport->longitude && $airport->latitude && $airport->longitude)
                                            <div class="text-right">
                                                @php
                                                    $distance = sqrt(pow($nearbyAirport->latitude - $airport->latitude, 2) + pow($nearbyAirport->longitude - $airport->longitude, 2)) * 111; // rough km conversion
                                                @endphp
                                                <span class="text-xs text-gray-500 dark:text-gray-400">
                                                    ~{{ number_format($distance, 0) }}km
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                </a>
                            @endforeach
                        </div>
                        </div>
                    </div>
                    @endif
                </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    @if($airport->latitude && $airport->longitude)
        <!-- Leaflet CSS -->
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
              integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
              crossorigin="" />

        <!-- Leaflet JS -->
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
                integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
                crossorigin=""></script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Tab functionality
                function initializeTabs() {
                    const tabs = document.querySelectorAll('.airport-tab');
                    const tabPanels = document.querySelectorAll('.tab-panel');

                    function switchTab(targetTab) {
                        // Remove active state from all tabs
                        tabs.forEach(tab => {
                            tab.classList.remove('active');
                        });

                        // Hide all panels
                        tabPanels.forEach(panel => {
                            panel.classList.add('hidden');
                        });

                        // Activate clicked tab
                        const clickedTab = document.querySelector(`[data-tab="${targetTab}"]`);
                        if (clickedTab) {
                            clickedTab.classList.add('active');
                        }

                        // Show corresponding panel
                        const targetPanel = document.getElementById(`${targetTab}-content`);
                        if (targetPanel) {
                            targetPanel.classList.remove('hidden');
                        }

                        // Initialize map if location tab is activated
                        if (targetTab === 'location') {
                            setTimeout(initializeMap, 100);
                        }
                    }

                    // Add click listeners to tabs
                    tabs.forEach(tab => {
                        tab.addEventListener('click', (e) => {
                            e.preventDefault();
                            const targetTab = tab.getAttribute('data-tab');
                            switchTab(targetTab);
                        });
                    });

                    // Show overview tab by default
                    switchTab('overview');
                }

                // Map initialization function
                function initializeMap() {
                    const mapContainer = document.getElementById('airport-map');
                    if (!mapContainer || mapContainer.hasChildNodes()) return;

                    // Airport coordinates
                    const airportLat = {{ $airport->latitude }};
                    const airportLng = {{ $airport->longitude }};

                    // Initialize map with high zoom level to show airport details
                    const map = L.map('airport-map', {
                        center: [airportLat, airportLng],
                        zoom: 14, // High zoom level to see runways and structures
                        zoomControl: true,
                        scrollWheelZoom: true
                    });

                // Add satellite tile layer (using Esri World Imagery)
                L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                    attribution: '&copy; <a href="https://www.esri.com/">Esri</a>, Maxar, Earthstar Geographics',
                    maxZoom: 19,
                    tileSize: 256
                }).addTo(map);

                // Add hybrid overlay with labels (optional - can be toggled)
                const hybridOverlay = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', {
                    attribution: '',
                    maxZoom: 19,
                    opacity: 0.8
                });

                // Add layer control
                const baseLayers = {
                    'Satellite': L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                        attribution: '&copy; <a href="https://www.esri.com/">Esri</a>, Maxar, Earthstar Geographics'
                    })
                };

                const overlayLayers = {
                    'Labels': hybridOverlay
                };

                L.control.layers(baseLayers, overlayLayers, {
                    position: 'topright',
                    collapsed: true
                }).addTo(map);

                // Add zoom control styling for dark mode compatibility
                const style = document.createElement('style');
                style.textContent = `
                    .leaflet-popup-content-wrapper {
                        border-radius: 8px;
                    }
                    .leaflet-popup-content {
                        margin: 12px 14px;
                        line-height: 1.4;
                    }
                    .leaflet-control-layers {
                        background: white;
                        border-radius: 6px;
                        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
                    }
                    @media (prefers-color-scheme: dark) {
                        .leaflet-control-layers {
                            background: #374151;
                            color: #f3f4f6;
                        }
                        .leaflet-control-zoom a {
                            background-color: #374151;
                            color: #f3f4f6;
                        }
                        .leaflet-control-zoom a:hover {
                            background-color: #4b5563;
                        }
                    }
                `;
                document.head.appendChild(style);
                }

                // Initialize tabs
                initializeTabs();

                // Initialize slot management functionality
                initializeSlotManagement();
            });

            // Slot Management Functions
            function initializeSlotManagement() {
                const loadSlotsBtn = document.getElementById('load-slots');
                const slotDateInput = document.getElementById('slot-date');
                
                if (!loadSlotsBtn || !slotDateInput) {
                    return; // Elements not found, likely not on slots tab
                }
                
                loadSlotsBtn.addEventListener('click', function() {
                    const selectedDate = slotDateInput.value;
                    if (selectedDate) {
                        loadSlotUtilization(selectedDate);
                    }
                });
                
                // Auto-load current date on first visit
                setTimeout(() => {
                    const currentDate = slotDateInput.value;
                    if (currentDate) {
                        loadSlotUtilization(currentDate);
                    }
                }, 1000);
            }
            
            function loadSlotUtilization(date) {
                const loadingEl = document.getElementById('slot-loading');
                const containerEl = document.getElementById('slot-data-container');
                const hourlyChartEl = document.getElementById('hourly-chart');
                const detailedSlotsEl = document.getElementById('detailed-slots');
                
                // Show loading state
                loadingEl.classList.remove('hidden');
                containerEl.classList.add('hidden');
                
                const airportId = {{ $airport->id }};
                const url = `/api/airports/${airportId}/slot-utilization?date=${date}`;
                
                fetch(url)
                    .then(response => response.json())
                    .then(data => {
                        displaySlotUtilization(data, hourlyChartEl, detailedSlotsEl);
                        
                        // Hide loading, show container
                        loadingEl.classList.add('hidden');
                        containerEl.classList.remove('hidden');
                    })
                    .catch(error => {
                        console.error('Error loading slot data:', error);
                        
                        // Hide loading state
                        loadingEl.classList.add('hidden');
                        
                        // Show error message
                        hourlyChartEl.innerHTML = '<div class="text-red-600 text-center p-4">Failed to load slot data. Please try again.</div>';
                        containerEl.classList.remove('hidden');
                    });
            }
            
            function displaySlotUtilization(data, hourlyChartEl, detailedSlotsEl) {
                // Display hourly chart
                let hourlyHtml = '<div class="grid grid-cols-6 md:grid-cols-12 gap-2">';
                
                for (let hour = 0; hour < 24; hour++) {
                    const hourStr = hour.toString().padStart(2, '0');
                    const hourData = data.hourly_stats.find(h => h.hour === hourStr);
                    
                    const capacity = hourData ? hourData.capacity : 0;
                    const used = hourData ? hourData.used : 0;
                    const utilization = capacity > 0 ? Math.round((used / capacity) * 100) : 0;
                    
                    let colorClass = 'bg-green-100 border-green-300 text-green-800';
                    if (utilization >= 80) {
                        colorClass = 'bg-red-100 border-red-300 text-red-800';
                    } else if (utilization >= 60) {
                        colorClass = 'bg-amber-100 border-amber-300 text-amber-800';
                    }
                    
                    hourlyHtml += `
                        <div class="border rounded-lg p-2 text-center ${colorClass}">
                            <div class="text-xs font-medium">${hourStr}:00</div>
                            <div class="text-xs">${used}/${capacity}</div>
                            <div class="text-xs">${utilization}%</div>
                        </div>
                    `;
                }
                
                hourlyHtml += '</div>';
                hourlyChartEl.innerHTML = hourlyHtml;
                
                // Display summary
                const summaryHtml = `
                    <div class="mb-4 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                            <div>
                                <span class="font-medium">Date:</span> ${data.date}
                            </div>
                            <div>
                                <span class="font-medium">Total Capacity:</span> ${data.total_capacity} movements
                            </div>
                            <div>
                                <span class="font-medium">Overall Utilization:</span> 
                                <span class="font-bold ${data.overall_utilization >= 80 ? 'text-red-600' : data.overall_utilization >= 60 ? 'text-amber-600' : 'text-green-600'}">
                                    ${data.overall_utilization.toFixed(1)}%
                                </span>
                            </div>
                        </div>
                    </div>
                `;
                
                detailedSlotsEl.innerHTML = summaryHtml;
                
                // Add legend
                const legendHtml = `
                    <div class="mt-4 flex flex-wrap items-center justify-center gap-4 text-xs">
                        <div class="flex items-center">
                            <div class="w-4 h-4 bg-green-100 border border-green-300 rounded mr-1"></div>
                            <span>Low (&lt;60%)</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-4 h-4 bg-amber-100 border border-amber-300 rounded mr-1"></div>
                            <span>Medium (60-79%)</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-4 h-4 bg-red-100 border border-red-300 rounded mr-1"></div>
                            <span>High (≥80%)</span>
                        </div>
                    </div>
                `;
                
                detailedSlotsEl.innerHTML += legendHtml;
            }
        </script>
    @endif

    <style>
        /* Tab styling */
        .airport-tab {
            border-color: transparent;
            color: #6b7280;
            transition: all 0.15s ease-in-out;
        }
        
        .airport-tab:hover {
            color: #374151;
            border-color: #d1d5db;
            cursor: pointer;
        }
        
        .dark .airport-tab {
            color: #9ca3af;
        }
        
        .dark .airport-tab:hover {
            color: #d1d5db;
        }
        
        .airport-tab.active {
            border-color: #3b82f6;
            color: #2563eb;
        }
        
        .dark .airport-tab.active {
            border-color: #60a5fa;
            color: #60a5fa;
        }
        
        /* Responsive tab navigation */
        @media (max-width: 768px) {
            .airport-tab {
                padding: 0.75rem 0.5rem;
                font-size: 0.75rem;
            }
            
            .airport-tab svg {
                width: 1rem;
                height: 1rem;
            }
        }
        
        /* Tab panels */
        .tab-panel {
            transition: opacity 0.2s ease-in-out;
            opacity: 1;
            display: block;
        }
        
        .tab-panel.hidden {
            display: none;
        }
    </style>
</x-app-layout>
