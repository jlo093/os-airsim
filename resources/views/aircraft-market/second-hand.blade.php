<x-app-layout>
    <x-company-nav :company="$company" />

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Second-Hand Aircraft Market - {{ $company->name }} ({{ $company->iata_code }})
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Purchase used aircraft from other airlines
                </p>
            </div>
            <div class="flex space-x-4">
                <a href="{{ route('aircraft-market.factory', $company) }}" class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                    Factory Market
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

            <!-- Available Aircraft -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-medium mb-6">Used Aircraft for Sale</h3>
                    
                    @if($availableAircraft->count() > 0)
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            @foreach($availableAircraft as $aircraft)
                                <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-6">
                                    <div class="flex justify-between items-start mb-4">
                                        <div>
                                            <h4 class="text-xl font-semibold">{{ $aircraft->baseType->full_name }}</h4>
                                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $aircraft->registration }}</p>
                                            <p class="text-xs text-gray-500">{{ $aircraft->baseType->iata_code }} / {{ $aircraft->baseType->icao_code }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-2xl font-bold text-green-600 dark:text-green-400">
                                                ${{ number_format($aircraft->sale_price, 0) }}
                                            </p>
                                            <p class="text-xs text-gray-500">Sale Price</p>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-4 mb-4">
                                        <div>
                                            <p class="text-sm text-gray-600 dark:text-gray-400">Passengers</p>
                                            <p class="font-medium">{{ number_format($aircraft->baseType->passenger_capacity) }}</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600 dark:text-gray-400">Cruise Speed</p>
                                            <p class="font-medium">{{ number_format($aircraft->baseType->cruise_speed_kts) }} kts</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600 dark:text-gray-400">Range</p>
                                            <p class="font-medium">{{ number_format($aircraft->baseType->range_nm) }} nm</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600 dark:text-gray-400">Fuel/Hour</p>
                                            <p class="font-medium">{{ number_format($aircraft->baseType->fuel_consumption_per_hour) }}L</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600 dark:text-gray-400">MTOW</p>
                                            <p class="font-medium">{{ number_format($aircraft->baseType->mtow_tonnes, 1) }}t</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600 dark:text-gray-400">Min Runway</p>
                                            <p class="font-medium">
                                                @if($aircraft->baseType->minimum_runway_length_ft)
                                                    {{ number_format($aircraft->baseType->minimum_runway_length_ft) }} ft
                                                @else
                                                    <span class="text-gray-400">Not specified</span>
                                                @endif
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Current Location</p>
                                        <p class="font-medium">{{ $aircraft->currentAirport->name }} ({{ $aircraft->currentAirport->iata_code }})</p>
                                        <p class="text-xs text-gray-500">{{ $aircraft->currentAirport->city }}, {{ $aircraft->currentAirport->country->name }}</p>
                                    </div>

                                    <div class="mb-4">
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Seller</p>
                                        <p class="font-medium">{{ $aircraft->company->name }}</p>
                                    </div>

                                    @if($aircraft->baseType->crewRequirement)
                                    <div class="mb-4 p-3 bg-blue-50 dark:bg-blue-900 rounded-lg">
                                        <p class="text-sm font-medium text-blue-800 dark:text-blue-200 mb-2">Crew Requirements</p>
                                        <div class="grid grid-cols-3 gap-2 text-xs">
                                            <div class="text-center">
                                                <div class="font-medium text-blue-700 dark:text-blue-300">{{ $aircraft->baseType->crewRequirement->captains_required }}</div>
                                                <div class="text-blue-600 dark:text-blue-400">Captain{{ $aircraft->baseType->crewRequirement->captains_required != 1 ? 's' : '' }}</div>
                                            </div>
                                            <div class="text-center">
                                                <div class="font-medium text-blue-700 dark:text-blue-300">{{ $aircraft->baseType->crewRequirement->first_officers_required }}</div>
                                                <div class="text-blue-600 dark:text-blue-400">First Officer{{ $aircraft->baseType->crewRequirement->first_officers_required != 1 ? 's' : '' }}</div>
                                            </div>
                                            <div class="text-center">
                                                <div class="font-medium text-blue-700 dark:text-blue-300">{{ $aircraft->baseType->crewRequirement->flight_attendants_required }}</div>
                                                <div class="text-blue-600 dark:text-blue-400">Flight Attendant{{ $aircraft->baseType->crewRequirement->flight_attendants_required != 1 ? 's' : '' }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    <div class="mb-4 p-3 bg-gray-50 dark:bg-gray-700 rounded">
                                        <div class="flex justify-between text-sm">
                                            <span class="text-gray-600 dark:text-gray-400">Original Price:</span>
                                            <span>${{ number_format($aircraft->purchase_price, 0) }}</span>
                                        </div>
                                        <div class="flex justify-between text-sm">
                                            <span class="text-gray-600 dark:text-gray-400">List Price:</span>
                                            <span>${{ number_format($aircraft->baseType->list_price, 0) }}</span>
                                        </div>
                                        @php
                                            $savings = $aircraft->baseType->list_price - $aircraft->sale_price;
                                            $savingsPercent = ($savings / $aircraft->baseType->list_price) * 100;
                                        @endphp
                                        @if($savings > 0)
                                            <div class="flex justify-between text-sm font-medium text-green-600 dark:text-green-400">
                                                <span>Savings:</span>
                                                <span>${{ number_format($savings, 0) }} ({{ number_format($savingsPercent, 1) }}%)</span>
                                            </div>
                                        @endif
                                    </div>

                                    @if($company->balance >= $aircraft->sale_price)
                                        <form method="POST" action="{{ route('aircraft-market.second-hand.purchase', [$company, $aircraft]) }}" class="inline">
                                            @csrf
                                            <button 
                                                type="submit"
                                                onclick="return confirm('Are you sure you want to purchase {{ $aircraft->baseType->full_name }} ({{ $aircraft->registration }}) for ${{ number_format($aircraft->sale_price, 2) }}?')"
                                                class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition-colors"
                                            >
                                                Purchase Aircraft
                                            </button>
                                        </form>
                                    @else
                                        <div class="w-full bg-gray-300 dark:bg-gray-600 text-gray-500 dark:text-gray-400 font-bold py-2 px-4 rounded text-center">
                                            Insufficient Funds
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                            <h4 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">No aircraft for sale</h4>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">No other airlines are currently selling aircraft.</p>
                            <div class="mt-6">
                                <a href="{{ route('aircraft-market.factory', $company) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                                    Browse Factory Market
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>