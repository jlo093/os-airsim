<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ __('Airlines Directory') }}
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Explore airlines currently operating in the simulation
                </p>
            </div>
            <div class="text-sm text-gray-500 dark:text-gray-400">
                {{ $airlines->count() }} {{ Str::plural('airline', $airlines->count()) }} operating
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if($airlines->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($airlines as $airline)
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition-shadow duration-200">
                            <div class="p-6">
                                <!-- Airline Header -->
                                <div class="flex justify-between items-start mb-4">
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                            {{ $airline->name }}
                                        </h3>
                                        <div class="flex items-center text-sm text-gray-600 dark:text-gray-400 mt-1">
                                            <span class="font-mono bg-gray-100 dark:bg-gray-700 px-2 py-0.5 rounded text-xs mr-2">
                                                {{ $airline->iata_code }}
                                            </span>
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                            {{ $airline->homeAirport->city }}, {{ $airline->homeAirport->country->name ?? 'Unknown' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Key Statistics -->
                                <div class="grid grid-cols-3 gap-4 mb-4">
                                    <div class="text-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                        <div class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                            {{ $airline->aircraft_count }}
                                        </div>
                                        <div class="text-xs text-gray-600 dark:text-gray-400">Aircraft</div>
                                    </div>
                                    <div class="text-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                        <div class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                            {{ $airline->routes_count }}
                                        </div>
                                        <div class="text-xs text-gray-600 dark:text-gray-400">Routes</div>
                                    </div>
                                    <div class="text-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                        <div class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                            {{ $airline->crew_members_count }}
                                        </div>
                                        <div class="text-xs text-gray-600 dark:text-gray-400">Employees</div>
                                    </div>
                                </div>

                                <!-- View Details Button -->
                                <div class="flex justify-center">
                                    <a href="{{ route('airlines.show', $airline) }}" 
                                       class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition-colors">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">No Airlines Operating</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            There are currently no airlines operating in the simulation.
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>