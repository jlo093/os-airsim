<x-app-layout>
    <x-company-nav :company="$company" />

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ $company->name }} ({{ $company->iata_code }}) - Dashboard
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Based at {{ $company->homeAirport->name }} ({{ $company->homeAirport->iata_code }}) - {{ $company->homeAirport->city }}, {{ $company->homeAirport->country->name }}
                </p>
            </div>
            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                ← Back to Holding
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Company Information -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-medium mb-4">Company Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Company Name:</span>
                                    <span class="font-medium">{{ $company->name }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">IATA Code:</span>
                                    <span class="font-medium font-mono bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded">{{ $company->iata_code }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Home Airport:</span>
                                    <span class="font-medium">{{ $company->homeAirport->name }} ({{ $company->homeAirport->iata_code }})</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Location:</span>
                                    <span class="font-medium">{{ $company->homeAirport->city }}, {{ $company->homeAirport->country->name }}</span>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Incorporated:</span>
                                    <span class="font-medium">{{ $company->created_at->format('M j, Y') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Fleet Size:</span>
                                    <span class="font-medium">{{ $company->aircraft->count() }} aircraft</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Active Routes:</span>
                                    <span class="font-medium">{{ $company->routes->count() }} routes</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Today's Operations Summary -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-medium mb-4">Today's Operations - {{ now()->format('M j, Y') }}</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="bg-blue-50 dark:bg-blue-900 p-4 rounded-lg">
                            <p class="text-sm text-blue-600 dark:text-blue-300">Total Flights</p>
                            <p class="text-2xl font-bold text-blue-800 dark:text-blue-200">{{ $todayStats['total_flights'] }}</p>
                            <div class="text-xs text-blue-500 dark:text-blue-400 mt-1">
                                <span class="text-green-600 dark:text-green-400">{{ $todayStats['completed_flights'] }} completed</span>
                                @if($todayStats['cancelled_flights'] > 0)
                                    • <span class="text-red-600 dark:text-red-400">{{ $todayStats['cancelled_flights'] }} cancelled</span>
                                @endif
                            </div>
                        </div>
                        <div class="bg-green-50 dark:bg-green-900 p-4 rounded-lg">
                            <p class="text-sm text-green-600 dark:text-green-300">Load Factor</p>
                            <p class="text-2xl font-bold text-green-800 dark:text-green-200">{{ $todayStats['load_factor'] }}%</p>
                            <p class="text-xs text-green-500 dark:text-green-400">{{ number_format($todayStats['total_booked']) }} / {{ number_format($todayStats['total_capacity']) }} seats</p>
                        </div>
                        <div class="bg-yellow-50 dark:bg-yellow-900 p-4 rounded-lg">
                            <p class="text-sm text-yellow-600 dark:text-yellow-300">Available Seats</p>
                            <p class="text-2xl font-bold text-yellow-800 dark:text-yellow-200">{{ number_format($todayStats['available_seats']) }}</p>
                            <p class="text-xs text-yellow-500 dark:text-yellow-400">Remaining capacity</p>
                        </div>
                        <div class="bg-purple-50 dark:bg-purple-900 p-4 rounded-lg">
                            <p class="text-sm text-purple-600 dark:text-purple-300">Total Capacity</p>
                            <p class="text-2xl font-bold text-purple-800 dark:text-purple-200">{{ number_format($todayStats['total_capacity']) }}</p>
                            <p class="text-xs text-purple-500 dark:text-purple-400">Seats offered today</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Flight Operations: Tabs for Next Departing and Active Flights -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100" x-data="{ tab: 'departures' }">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex space-x-2">
                            <button @click="tab = 'departures'" type="button" class="px-3 py-1.5 rounded-md text-sm font-medium"
                                :class="tab === 'departures' ? 'bg-blue-600 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300'">
                                Next Departing Flights
                            </button>
                            <button @click="tab = 'active'" type="button" class="px-3 py-1.5 rounded-md text-sm font-medium"
                                :class="tab === 'active' ? 'bg-blue-600 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300'">
                                Active Flights
                            </button>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500 dark:text-gray-400" x-show="tab === 'departures'">Next 12 hours</span>
                            <span class="text-sm text-gray-500 dark:text-gray-400" x-show="tab === 'active'">In progress</span>
                        </div>
                    </div>

                    <!-- Departures Tab -->
                    <div x-show="tab === 'departures'">
                        @if($nextDepartingFlights->count() > 0)
                            <div class="space-y-3">
                                @foreach($nextDepartingFlights as $flight)
                                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-3 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <div class="flex items-center space-x-2">
                                                    <span class="font-mono text-sm bg-blue-100 dark:bg-blue-800 text-blue-800 dark:text-blue-200 px-2 py-1 rounded">
                                                        @if ($flight->route?->flight_number)
                                                            {{ $company->iata_code }}{{ $flight->route->flight_number }}
                                                        @else
                                                            FERRY
                                                        @endif
                                                    </span>
                                                    <span class="text-sm font-medium">
                                                        {{ $flight->originAirport->iata_code }} → {{ $flight->destinationAirport->iata_code }}
                                                    </span>
                                                </div>
                                                <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">
                                                    {{ $flight->originAirport->city }} to {{ $flight->destinationAirport->city }}
                                                </p>
                                                <p class="text-xs text-gray-500 dark:text-gray-500">
                                                    Aircraft: {{ $flight->aircraft->registration }} ({{ $flight->aircraft->baseType->model_name }})
                                                </p>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-sm font-medium">{{ $flight->scheduled_departure->format('H:i') }}</p>
                                                <p class="text-xs text-gray-500 dark:text-gray-500">
                                                    {{ $flight->scheduled_departure->diffForHumans() }}
                                                </p>
                                                <span class="inline-block px-2 py-1 text-xs rounded-full
                                                    @if($flight->status === 'scheduled') bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-200
                                                    @elseif($flight->status === 'delayed') bg-yellow-100 text-yellow-800 dark:bg-yellow-800 dark:text-yellow-200
                                                    @else bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 @endif">
                                                    {{ ucfirst($flight->status) }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex justify-between text-xs text-gray-500 dark:text-gray-500 mt-2">
                                            <span>{{ $flight->total_booked }}/{{ $flight->total_capacity }} seats</span>
                                            <span>{{ number_format($flight->load_factor, 1) }}% full</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                </svg>
                                <h4 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">No upcoming departures</h4>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">No flights scheduled in the next 12 hours.</p>
                            </div>
                        @endif
                    </div>

                    <!-- Active Tab -->
                    <div x-show="tab === 'active'">
                        @if($activeFlights->count() > 0)
                            <div class="space-y-3">
                                @foreach($activeFlights as $flight)
                                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-3 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <div class="flex items-center space-x-2">
                                                    <span class="font-mono text-sm bg-green-100 dark:bg-green-800 text-green-800 dark:text-green-200 px-2 py-1 rounded">
                                                        @if ($flight->route?->flight_number)
                                                            {{ $company->iata_code }}{{ $flight->route->flight_number }}
                                                        @elseif ($flight->flight_number)
                                                            {{ $company->iata_code }}{{ $flight->flight_number }}
                                                        @else
                                                            FERRY
                                                        @endif
                                                    </span>
                                                    <span class="text-sm font-medium">
                                                        {{ $flight->originAirport->iata_code }} → {{ $flight->destinationAirport->iata_code }}
                                                    </span>
                                                </div>
                                                <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">
                                                    {{ $flight->originAirport->city }} to {{ $flight->destinationAirport->city }}
                                                </p>
                                                <p class="text-xs text-gray-500 dark:text-gray-500">
                                                    Aircraft: {{ $flight->aircraft->registration }}
                                                </p>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-sm font-medium">
                                                    {{ $flight->scheduled_departure->format('H:i') }} - {{ $flight->scheduled_arrival->format('H:i') }}
                                                </p>
                                                <span class="inline-block px-2 py-1 text-xs rounded-full
                                                    @if($flight->status === 'scheduled') bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-200
                                                    @elseif($flight->status === 'delayed') bg-yellow-100 text-yellow-800 dark:bg-yellow-800 dark:text-yellow-200
                                                    @elseif($flight->status === 'in_flight') bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-200
                                                    @else bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 @endif">
                                                    {{ $flight->status === 'in_flight' ? 'In Flight' : ucfirst($flight->status) }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex justify-between text-xs text-gray-500 dark:text-gray-500 mt-2">
                                            <span>{{ $flight->total_booked }}/{{ $flight->total_capacity }} passengers</span>
                                            <span>ETA: {{ $flight->scheduled_arrival->format('H:i') }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3l14 9-14 9V3z"></path>
                                </svg>
                                <h4 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">No active flights</h4>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">No flights currently in progress.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>

</x-app-layout>
