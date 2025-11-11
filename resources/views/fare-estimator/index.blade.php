<x-app-layout>
    <x-company-nav :company="$company" />

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Fare Estimator - {{ $company->name }}
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Calculate recommended fares for your routes based on actual costs
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-md p-4">
                    <p class="text-sm font-medium text-green-800 dark:text-green-200">
                        {{ session('success') }}
                    </p>
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-md p-4">
                    <p class="text-sm font-medium text-red-800 dark:text-red-200">
                        {{ session('error') }}
                    </p>
                </div>
            @endif

            <!-- Info Banner -->
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-md p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-blue-800 dark:text-blue-200">
                            How the Fare Estimator Works
                        </h3>
                        <div class="mt-2 text-sm text-blue-700 dark:text-blue-300">
                            <p>Select a route to calculate recommended fares based on:</p>
                            <ul class="list-disc list-inside mt-1 space-y-1">
                                <li>Fuel costs based on aircraft consumption and current fuel prices</li>
                                <li>Crew costs distributed across weekly flights</li>
                                <li>Maintenance costs from your selected provider</li>
                                <li>Airport fees for departure and arrival</li>
                                <li>Lease payments (if applicable) assuming 70% utilization</li>
                            </ul>
                            <p class="mt-2">You'll see break-even fares at different load factors and suggested prices with profit margins.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Route Selection -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-medium mb-6">Select a Route to Estimate Fares</h3>

                    @if($routes->count() > 0)
                        <div class="grid grid-cols-1 gap-4">
                            @foreach($routes as $route)
                                <a href="{{ route('fare-estimator.calculate', [$company, $route]) }}"
                                   class="block border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <div class="flex items-center space-x-3">
                                                <h4 class="text-lg font-semibold">{{ $route->full_flight_number }}</h4>
                                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-200">
                                                    {{ $route->originAirport->iata_code }} → {{ $route->destinationAirport->iata_code }}
                                                </span>
                                            </div>

                                            <div class="mt-2 grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                                                <div>
                                                    <p class="text-gray-600 dark:text-gray-400">Aircraft</p>
                                                    <p class="font-medium">{{ $route->aircraft->baseType->model_name }}</p>
                                                </div>
                                                <div>
                                                    <p class="text-gray-600 dark:text-gray-400">Distance</p>
                                                    <p class="font-medium">{{ number_format($route->distance_nm) }} nm</p>
                                                </div>
                                                <div>
                                                    <p class="text-gray-600 dark:text-gray-400">Duration</p>
                                                    <p class="font-medium">{{ $route->formatted_duration }}</p>
                                                </div>
                                                <div>
                                                    <p class="text-gray-600 dark:text-gray-400">Seats</p>
                                                    <p class="font-medium">{{ $route->aircraft->seatMap->total_seats ?? 'N/A' }}</p>
                                                </div>
                                            </div>

                                            <div class="mt-2 flex items-center space-x-4 text-xs text-gray-600 dark:text-gray-400">
                                                <span>{{ $route->operating_days_text }}</span>
                                                <span>•</span>
                                                <span>{{ $route->departure_time->format('H:i') }} - {{ $route->arrival_time->format('H:i') }}</span>
                                            </div>
                                        </div>

                                        <div class="ml-4">
                                            <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            <h4 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">No routes available</h4>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                You need active routes with aircraft that have seat maps assigned.
                            </p>
                            <div class="mt-6">
                                <a href="{{ route('routes.create.step1', $company) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                                    Create Route
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
