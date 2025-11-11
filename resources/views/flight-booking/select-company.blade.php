<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Book Flight
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    {{ $flight->route->company->name }} {{ $flight->flight_number }} • 
                    {{ $flight->route->originAirport->iata_code }} → {{ $flight->route->destinationAirport->iata_code }} • 
                    {{ $flight->flight_date->format('M j, Y') }}
                </p>
            </div>
            <a href="javascript:history.back()" 
               class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                ← Back
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Booking Summary -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Booking Summary</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Flight Details -->
                        <div>
                            <div class="flex items-center space-x-4">
                                <div class="text-center">
                                    <div class="text-2xl font-mono font-bold text-gray-900 dark:text-gray-100">
                                        {{ $flight->scheduled_departure->format('H:i') }}
                                    </div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400">{{ $flight->route->originAirport->iata_code }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-500">{{ $flight->route->originAirport->city }}</div>
                                </div>
                                
                                <div class="flex-1 flex items-center">
                                    <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
                                    <div class="flex-1 h-0.5 bg-blue-600 mx-2"></div>
                                    <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"></path>
                                    </svg>
                                    <div class="flex-1 h-0.5 bg-blue-600 mx-2"></div>
                                    <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
                                </div>
                                
                                <div class="text-center">
                                    <div class="text-2xl font-mono font-bold text-gray-900 dark:text-gray-100">
                                        {{ $flight->scheduled_arrival->format('H:i') }}
                                    </div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400">{{ $flight->route->destinationAirport->iata_code }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-500">{{ $flight->route->destinationAirport->city }}</div>
                                </div>
                            </div>
                            
                            <div class="mt-4 text-sm text-gray-600 dark:text-gray-400">
                                <div><strong>Operating Airline:</strong> {{ $flight->route->company->name }}</div>
                                <div><strong>Aircraft:</strong> {{ $flight->aircraft->baseType->full_name }}</div>
                                <div><strong>Date:</strong> {{ $flight->flight_date->format('l, M j, Y') }}</div>
                            </div>
                        </div>
                        
                        <!-- Fare Details -->
                        <div>
                            <div class="bg-blue-50 dark:bg-blue-900 rounded-lg p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <div>
                                        <div class="font-semibold text-gray-900 dark:text-gray-100">{{ $fareBucket->fare_type_label }}</div>
                                        <div class="text-sm text-gray-600 dark:text-gray-400">Fare {{ $fareBucket->bucket_code }}</div>
                                    </div>
                                    <div class="w-12 h-12 bg-blue-100 dark:bg-blue-800 rounded-full flex items-center justify-center">
                                        <span class="text-xl font-bold text-blue-600 dark:text-blue-400">{{ $fareBucket->bucket_code }}</span>
                                    </div>
                                </div>
                                <div class="text-sm text-gray-600 dark:text-gray-400 mb-3">{{ $fareBucket->bucket_description }}</div>
                                
                                <div class="border-t border-blue-200 dark:border-blue-700 pt-3">
                                    <div class="flex justify-between items-center text-sm">
                                        <span>{{ $passengers }} {{ $passengers == 1 ? 'passenger' : 'passengers' }} × ${{ number_format($fareBucket->price_usd, 0) }}</span>
                                        <span class="font-semibold">${{ number_format($totalCost, 0) }}</span>
                                    </div>
                                    <div class="text-2xl font-bold text-gray-900 dark:text-gray-100 mt-2">
                                        Total: ${{ number_format($totalCost, 2) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Company Selection -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Select Company to Book With</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">Choose which of your companies will pay for these tickets.</p>
                    
                    <form method="POST" action="{{ route('flight-booking.book', [$flight, $fareBucket]) }}">
                        @csrf
                        <input type="hidden" name="passengers" value="{{ $passengers }}">
                        
                        <div class="space-y-4">
                            @foreach($userCompanies as $company)
                                <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <label class="flex items-center cursor-pointer">
                                        <input type="radio" name="company_id" value="{{ $company->id }}" class="mr-4" required>
                                        <div class="flex-1">
                                            <div class="flex justify-between items-start">
                                                <div>
                                                    <div class="font-semibold text-gray-900 dark:text-gray-100">{{ $company->name }}</div>
                                                    <div class="text-sm text-gray-600 dark:text-gray-400">
                                                        Based in {{ $company->homeAirport->city }}, {{ $company->homeAirport->country->name }}
                                                    </div>
                                                </div>
                                                <div class="text-right">
                                                    <div class="text-lg font-semibold {{ $company->balance >= $totalCost ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                                        ${{ number_format($company->balance, 2) }}
                                                    </div>
                                                    <div class="text-xs text-gray-500 dark:text-gray-500">Available Balance</div>
                                                    @if($company->balance < $totalCost)
                                                        <div class="text-xs text-red-600 dark:text-red-400">
                                                            Insufficient funds
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            @endforeach
                        </div>

                        @error('company_id')
                            <div class="mt-4 text-red-600 dark:text-red-400 text-sm">{{ $message }}</div>
                        @enderror

                        @error('passengers')
                            <div class="mt-4 text-red-600 dark:text-red-400 text-sm">{{ $message }}</div>
                        @enderror

                        <div class="mt-6 flex justify-between">
                            <a href="javascript:history.back()" 
                               class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="px-6 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                Confirm Booking - ${{ number_format($totalCost, 2) }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>