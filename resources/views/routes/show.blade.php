<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Route Details: {{ $route->full_flight_number }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('companies.routes.index', $company) }}" class="btn-airline-secondary">
                    ← Back to Routes
                </a>
                <form method="POST" action="{{ route('companies.routes.destroy', [$company, $route]) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this route? This action cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200">
                        Delete Route
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Route Overview Card -->
            <div class="card-airline p-6">
                <div class="grid md:grid-cols-2 gap-6">
                    <!-- Flight Information -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Flight Information</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Flight Number:</span>
                                <span class="font-mono font-semibold">{{ $route->full_flight_number }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Route:</span>
                                <span class="font-semibold">{{ $route->route_code }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Distance:</span>
                                <span>{{ number_format($route->distance_nm, 0) }} NM</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Duration:</span>
                                <span>{{ $route->formatted_duration }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Status:</span>
                                <span class="px-2 py-1 rounded-full text-xs font-medium {{ $route->is_active ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' }}">
                                    {{ $route->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Schedule Information -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Schedule</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Departure:</span>
                                <span class="font-mono">{{ $route->departure_time->format('H:i') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Arrival:</span>
                                <span class="font-mono">{{ $route->arrival_time->format('H:i') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Operating Days:</span>
                                <span>{{ $route->operating_days_text }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Effective From:</span>
                                <span>{{ $route->effective_from->format('M d, Y') }}</span>
                            </div>
                            @if($route->effective_until)
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Effective Until:</span>
                                    <span>{{ $route->effective_until->format('M d, Y') }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Airport Details -->
            <div class="grid md:grid-cols-2 gap-6">
                <!-- Origin Airport -->
                <div class="card-airline p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        Origin Airport
                    </h3>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Code:</span>
                            <span class="font-mono font-semibold">{{ $route->originAirport->iata_code }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Name:</span>
                            <span class="text-right">{{ $route->originAirport->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">City:</span>
                            <span>{{ $route->originAirport->city }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Country:</span>
                            <span>{{ $route->originAirport->country->name }}</span>
                        </div>
                    </div>
                </div>

                <!-- Destination Airport -->
                <div class="card-airline p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Destination Airport
                    </h3>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Code:</span>
                            <span class="font-mono font-semibold">{{ $route->destinationAirport->iata_code }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Name:</span>
                            <span class="text-right">{{ $route->destinationAirport->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">City:</span>
                            <span>{{ $route->destinationAirport->city }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Country:</span>
                            <span>{{ $route->destinationAirport->country->name }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Aircraft Details -->
            <div class="card-airline p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                    Assigned Aircraft
                </h3>
                <div class="grid md:grid-cols-3 gap-6">
                    <div>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Registration:</span>
                                <span class="font-mono font-semibold">{{ $route->aircraft->registration }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Status:</span>
                                <span class="px-2 py-1 rounded-full text-xs font-medium {{ $route->aircraft->status === 'active' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200' }}">
                                    {{ ucfirst($route->aircraft->status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Type:</span>
                                <span>{{ $route->aircraft->baseType->name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Manufacturer:</span>
                                <span>{{ $route->aircraft->baseType->manufacturer->name }}</span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Current Location:</span>
                                <span class="font-mono">{{ $route->aircraft->current_airport_id ? $route->aircraft->currentAirport->iata_code : 'Unknown' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Range:</span>
                                <span>{{ number_format($route->aircraft->baseType->range, 0) }} NM</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notes -->
            @if($route->notes)
                <div class="card-airline p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Notes</h3>
                    <p class="text-gray-700 dark:text-gray-300">{{ $route->notes }}</p>
                </div>
            @endif

            <!-- Weekly Schedule Visualization -->
            <div class="card-airline p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Weekly Schedule</h3>
                <div class="grid grid-cols-7 gap-2">
                    @foreach(['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'] as $day)
                        @php
                            $isOperating = $route->operatesOnDay($day);
                            $dayName = ucfirst(substr($day, 0, 3));
                        @endphp
                        <div class="text-center p-3 rounded-lg {{ $isOperating ? 'bg-blue-100 dark:bg-blue-900 text-blue-900 dark:text-blue-100' : 'bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400' }}">
                            <div class="font-semibold text-sm">{{ $dayName }}</div>
                            @if($isOperating)
                                <div class="text-xs mt-1">
                                    {{ $route->departure_time->format('H:i') }}
                                </div>
                            @else
                                <div class="text-xs mt-1">—</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>