<x-app-layout>
    <x-company-nav :company="$company" />

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Aircraft Factory Market - {{ $company->name }} ({{ $company->iata_code }})
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Purchase new aircraft directly from manufacturers
                </p>
            </div>
            <div class="flex space-x-4">
                <a href="{{ route('aircraft-market.second-hand', $company) }}" class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                    Second-Hand Market
                </a>
                <a href="{{ route('companies.show', $company) }}" class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                    ← Back to {{ $company->name }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Company Balance -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-medium">Available Budget</h3>
                        <p class="text-2xl font-bold text-green-600 dark:text-green-400">
                            ${{ number_format($company->balance, 2) }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Aircraft Manufacturers -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-medium mb-6">Aircraft Manufacturers</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">Select a manufacturer to view their available aircraft</p>
                    
                    @if($manufacturers->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($manufacturers as $manufacturer)
                                <a href="{{ route('aircraft-market.factory.manufacturer', [$company, $manufacturer]) }}" 
                                   class="block bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg p-6 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors">
                                    <div class="flex items-center justify-between mb-4">
                                        <h4 class="text-xl font-semibold">{{ $manufacturer->name }}</h4>
                                        <div class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 text-xs font-medium px-2.5 py-0.5 rounded">
                                            {{ $manufacturer->aircraft_base_types_count }} {{ Str::plural('model', $manufacturer->aircraft_base_types_count) }}
                                        </div>
                                    </div>
                                    
                                    <div class="text-sm text-gray-600 dark:text-gray-400 mb-2">
                                        <p class="font-medium">{{ $manufacturer->headquartersAirport->name }}</p>
                                        <p>{{ $manufacturer->headquartersAirport->city }}, {{ $manufacturer->headquartersAirport->country->name }}</p>
                                    </div>
                                    
                                    <div class="flex items-center text-blue-600 dark:text-blue-400 text-sm font-medium">
                                        View Aircraft Models
                                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                            <h4 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">No manufacturers available</h4>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">All manufacturers have discontinued production.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

</x-app-layout>