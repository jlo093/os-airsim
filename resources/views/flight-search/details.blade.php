<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Flight Details
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    {{ $flight->route->company->iata_code ?? substr($flight->route->company->name, 0, 2) }}{{ $flight->flight_number }} • 
                    {{ $flight->route->originAirport->iata_code }} → {{ $flight->route->destinationAirport->iata_code }} • 
                    {{ $flight->flight_date->format('l, M j, Y') }}
                </p>
            </div>
            <a href="javascript:history.back()" 
               class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                ← Back to Results
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Flight Overview -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100">{{ $flight->route->company->name }}</h3>
                            <p class="text-gray-600 dark:text-gray-400">
                                Flight {{ $flight->route->company->iata_code ?? substr($flight->route->company->name, 0, 2) }}{{ $flight->flight_number }}
                            </p>
                        </div>
                        <div class="text-right">
                            <div class="text-sm text-gray-500 dark:text-gray-400">{{ ucfirst(str_replace('_', ' ', $seatClass)) }} Class</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">{{ $passengers }} {{ $passengers == 1 ? 'passenger' : 'passengers' }}</div>
                        </div>
                    </div>

                    <div class="flex items-center space-x-8">
                        <!-- Departure -->
                        <div class="text-center">
                            <div class="text-3xl font-mono font-bold text-gray-900 dark:text-gray-100">
                                {{ $flight->scheduled_departure->format('H:i') }}
                            </div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">{{ $flight->flight_date->format('M j, Y') }}</div>
                            <div class="font-medium text-gray-900 dark:text-gray-100">{{ $flight->route->originAirport->iata_code }}</div>
                            <div class="text-sm text-gray-600 dark:text-gray-400">{{ $flight->route->originAirport->name }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-500">{{ $flight->route->originAirport->city }}</div>
                        </div>

                        <!-- Flight Path -->
                        <div class="flex-1 flex flex-col items-center">
                            <div class="text-sm text-gray-500 dark:text-gray-400 mb-2">{{ $flight->duration }}</div>
                            <div class="w-full flex items-center">
                                <div class="w-3 h-3 bg-blue-600 rounded-full"></div>
                                <div class="flex-1 h-1 bg-blue-600 mx-4"></div>
                                <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"></path>
                                </svg>
                                <div class="flex-1 h-1 bg-blue-600 mx-4"></div>
                                <div class="w-3 h-3 bg-blue-600 rounded-full"></div>
                            </div>
                            <div class="text-sm text-gray-500 dark:text-gray-400 mt-2">Direct flight</div>
                        </div>

                        <!-- Arrival -->
                        <div class="text-center">
                            <div class="text-3xl font-mono font-bold text-gray-900 dark:text-gray-100">
                                {{ $flight->scheduled_arrival->format('H:i') }}
                            </div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                {{ $flight->scheduled_arrival->format('M j, Y') }}
                                @if($flight->scheduled_arrival->format('Y-m-d') !== $flight->flight_date->format('Y-m-d'))
                                    <span class="text-orange-600 dark:text-orange-400">(+1 day)</span>
                                @endif
                            </div>
                            <div class="font-medium text-gray-900 dark:text-gray-100">{{ $flight->route->destinationAirport->iata_code }}</div>
                            <div class="text-sm text-gray-600 dark:text-gray-400">{{ $flight->route->destinationAirport->name }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-500">{{ $flight->route->destinationAirport->city }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Aircraft Details -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Aircraft Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <div class="text-sm font-medium text-gray-700 dark:text-gray-300">Aircraft Type</div>
                            <div class="text-gray-900 dark:text-gray-100">{{ $flight->aircraft->baseType->manufacturer }} {{ $flight->aircraft->baseType->model }}</div>
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-700 dark:text-gray-300">Registration</div>
                            <div class="text-gray-900 dark:text-gray-100 font-mono">{{ $flight->aircraft->registration }}</div>
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-700 dark:text-gray-300">Total Capacity</div>
                            <div class="text-gray-900 dark:text-gray-100">{{ $flight->total_capacity }} passengers</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Seat Availability -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Seat Availability</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        @if($flight->economy_capacity > 0)
                            <div class="p-4 border border-gray-200 dark:border-gray-700 rounded-lg {{ $seatClass == 'economy' ? 'bg-blue-50 dark:bg-blue-900 border-blue-300 dark:border-blue-600' : '' }}">
                                <div class="font-medium text-gray-900 dark:text-gray-100">Economy</div>
                                <div class="text-2xl font-bold {{ $seatClass == 'economy' ? 'text-blue-600 dark:text-blue-400' : 'text-gray-900 dark:text-gray-100' }}">
                                    {{ $flight->economy_capacity - $flight->economy_booked }}
                                </div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">of {{ $flight->economy_capacity }} available</div>
                            </div>
                        @endif
                        @if($flight->premium_economy_capacity > 0)
                            <div class="p-4 border border-gray-200 dark:border-gray-700 rounded-lg {{ $seatClass == 'premium_economy' ? 'bg-blue-50 dark:bg-blue-900 border-blue-300 dark:border-blue-600' : '' }}">
                                <div class="font-medium text-gray-900 dark:text-gray-100">Premium Economy</div>
                                <div class="text-2xl font-bold {{ $seatClass == 'premium_economy' ? 'text-blue-600 dark:text-blue-400' : 'text-gray-900 dark:text-gray-100' }}">
                                    {{ $flight->premium_economy_capacity - $flight->premium_economy_booked }}
                                </div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">of {{ $flight->premium_economy_capacity }} available</div>
                            </div>
                        @endif
                        @if($flight->business_capacity > 0)
                            <div class="p-4 border border-gray-200 dark:border-gray-700 rounded-lg {{ $seatClass == 'business' ? 'bg-blue-50 dark:bg-blue-900 border-blue-300 dark:border-blue-600' : '' }}">
                                <div class="font-medium text-gray-900 dark:text-gray-100">Business</div>
                                <div class="text-2xl font-bold {{ $seatClass == 'business' ? 'text-blue-600 dark:text-blue-400' : 'text-gray-900 dark:text-gray-100' }}">
                                    {{ $flight->business_capacity - $flight->business_booked }}
                                </div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">of {{ $flight->business_capacity }} available</div>
                            </div>
                        @endif
                        @if($flight->first_capacity > 0)
                            <div class="p-4 border border-gray-200 dark:border-gray-700 rounded-lg {{ $seatClass == 'first' ? 'bg-blue-50 dark:bg-blue-900 border-blue-300 dark:border-blue-600' : '' }}">
                                <div class="font-medium text-gray-900 dark:text-gray-100">First</div>
                                <div class="text-2xl font-bold {{ $seatClass == 'first' ? 'text-blue-600 dark:text-blue-400' : 'text-gray-900 dark:text-gray-100' }}">
                                    {{ $flight->first_capacity - $flight->first_booked }}
                                </div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">of {{ $flight->first_capacity }} available</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Fare Options -->
            @if($availableBuckets->count() > 0)
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
                            Available Fares - {{ ucfirst(str_replace('_', ' ', $seatClass)) }} Class
                        </h3>
                        
                        @if($availableSeats < $passengers)
                            <div class="bg-red-50 dark:bg-red-900 border border-red-200 dark:border-red-700 rounded-lg p-4 mb-4">
                                <div class="flex">
                                    <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                    </svg>
                                    <div class="ml-3">
                                        <h3 class="text-sm font-medium text-red-800 dark:text-red-200">Insufficient Seats</h3>
                                        <div class="mt-2 text-sm text-red-700 dark:text-red-300">
                                            <p>Only {{ $availableSeats }} seats available in {{ ucfirst(str_replace('_', ' ', $seatClass)) }} class, but you need {{ $passengers }}.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="space-y-4">
                                @foreach($availableBuckets as $bucket)
                                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <div class="flex items-center justify-between">
                                            <div class="flex-1">
                                                <div class="flex items-center space-x-4">
                                                    <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center">
                                                        <span class="text-xl font-bold text-blue-600 dark:text-blue-400">{{ $bucket->bucket_code }}</span>
                                                    </div>
                                                    <div>
                                                        <div class="font-medium text-gray-900 dark:text-gray-100">{{ $bucket->fare_type_label }}</div>
                                                        <div class="text-sm text-gray-600 dark:text-gray-400">{{ $bucket->bucket_description }}</div>
                                                        <div class="text-xs text-gray-500 dark:text-gray-500">{{ $bucket->availability }} seats available at this fare</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                                                    ${{ number_format($bucket->price_usd * $passengers, 0) }}
                                                </div>
                                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                                    ${{ number_format($bucket->price_usd, 0) }} per person
                                                </div>
                                                <a href="{{ route('flight-booking.select-company', [$flight, $bucket]) }}?passengers={{ $passengers }}" 
                                                   class="mt-2 inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                                    Book Now
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">No fares available</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            No fare buckets available for {{ $passengers }} {{ $passengers == 1 ? 'passenger' : 'passengers' }} in {{ ucfirst(str_replace('_', ' ', $seatClass)) }} class.
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>