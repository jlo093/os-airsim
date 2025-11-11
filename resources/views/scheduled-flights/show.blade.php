<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Flight {{ $scheduledFlight->flight_number }}
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    {{ $scheduledFlight->route->originAirport->iata_code }} → {{ $scheduledFlight->route->destinationAirport->iata_code }} • 
                    {{ $scheduledFlight->flight_date->format('M d, Y') }}
                </p>
            </div>
            <div class="flex space-x-3">
                <span class="inline-flex items-center px-3 py-2 rounded-full text-sm font-medium
                    @if($scheduledFlight->status === 'scheduled')
                        bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                    @elseif($scheduledFlight->status === 'delayed')
                        bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                    @elseif($scheduledFlight->status === 'cancelled')
                        bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                    @elseif($scheduledFlight->status === 'completed')
                        bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                    @else
                        bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200
                    @endif">
                    {{ ucfirst($scheduledFlight->status) }}
                </span>
                
                @if(in_array($scheduledFlight->status, ['scheduled', 'delayed']))
                    <form id="cancelFlightForm" action="{{ route('companies.scheduled-flights.cancel', [$company, $scheduledFlight]) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="button" onclick="confirmCancelFlight()" class="inline-flex items-center px-3 py-2 border border-red-300 dark:border-red-600 rounded-md text-sm font-medium text-red-700 dark:text-red-300 bg-white dark:bg-gray-800 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors duration-200">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            Cancel Flight
                        </button>
                    </form>
                @endif
                
                <a href="{{ route('companies.scheduled-flights.index', $company) }}" class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                    ← Back to Flights
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Flash Messages -->
            @if (session('success'))
                <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-md p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-green-800 dark:text-green-200">
                                {{ session('success') }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-md p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-red-800 dark:text-red-200">
                                {{ session('error') }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Runway Compatibility Warning -->
            @if(!$runwayCompatible)
                <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-md p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3 flex-1">
                            <h3 class="text-sm font-medium text-red-800 dark:text-red-200">
                                Runway Restriction Warning
                            </h3>
                            <div class="mt-2 text-sm text-red-700 dark:text-red-300">
                                <p>The assigned aircraft cannot operate at one or both airports on this route due to runway length restrictions:</p>
                                <ul class="list-disc list-inside mt-2 space-y-1">
                                    @if(!$originRunwayCompatible)
                                        <li>
                                            <strong>{{ $scheduledFlight->originAirport->iata_code }}</strong>:
                                            Maximum runway {{ $scheduledFlight->originAirport->getMaxRunwayLength() ? number_format($scheduledFlight->originAirport->getMaxRunwayLength()) . ' ft' : 'No active runways' }}
                                            (Aircraft requires {{ $scheduledFlight->aircraft->baseType->minimum_runway_length_ft ? number_format($scheduledFlight->aircraft->baseType->minimum_runway_length_ft) . ' ft' : 'N/A' }})
                                        </li>
                                    @endif
                                    @if(!$destinationRunwayCompatible)
                                        <li>
                                            <strong>{{ $scheduledFlight->destinationAirport->iata_code }}</strong>:
                                            Maximum runway {{ $scheduledFlight->destinationAirport->getMaxRunwayLength() ? number_format($scheduledFlight->destinationAirport->getMaxRunwayLength()) . ' ft' : 'No active runways' }}
                                            (Aircraft requires {{ $scheduledFlight->aircraft->baseType->minimum_runway_length_ft ? number_format($scheduledFlight->aircraft->baseType->minimum_runway_length_ft) . ' ft' : 'N/A' }})
                                        </li>
                                    @endif
                                </ul>
                                <p class="mt-2 font-medium">This flight may be automatically cancelled if runway restrictions are not resolved before departure.</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            <!-- Flight Overview -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Flight Details -->
                <div class="lg:col-span-2 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-medium mb-6">Flight Details</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Route Information -->
                            <div>
                                <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-4">
                                    Route Information
                                </h4>
                                <div class="space-y-3">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600 dark:text-gray-400">Origin:</span>
                                        <span class="font-medium">{{ $scheduledFlight->route->originAirport->iata_code }} - {{ $scheduledFlight->route->originAirport->name }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600 dark:text-gray-400">Destination:</span>
                                        <span class="font-medium">{{ $scheduledFlight->route->destinationAirport->iata_code }} - {{ $scheduledFlight->route->destinationAirport->name }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600 dark:text-gray-400">Distance:</span>
                                        <span class="font-medium">{{ number_format($scheduledFlight->route->distance_nm) }} nm</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600 dark:text-gray-400">Duration:</span>
                                        <span class="font-medium">{{ $scheduledFlight->formatted_duration }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Aircraft Information -->
                            <div>
                                <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-4">
                                    Aircraft Information
                                </h4>
                                <div class="space-y-3">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600 dark:text-gray-400">Registration:</span>
                                        <span class="font-medium">{{ $scheduledFlight->aircraft->registration }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600 dark:text-gray-400">Aircraft Type:</span>
                                        <span class="font-medium">{{ $scheduledFlight->aircraft->baseType->full_name }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600 dark:text-gray-400">MTOW:</span>
                                        <span class="font-medium">{{ number_format($scheduledFlight->aircraft->baseType->mtow_tonnes, 1) }}t</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600 dark:text-gray-400">Total Capacity:</span>
                                        <span class="font-medium">{{ $scheduledFlight->total_capacity }} seats</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Financial Summary -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-medium mb-6">Financial Summary</h3>
                        
                        <div class="space-y-4">
                            <div class="p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
                                <div class="flex justify-between items-center">
                                    <span class="text-green-700 dark:text-green-300 font-medium">Total Revenue</span>
                                    <span class="text-xl font-bold text-green-800 dark:text-green-200">${{ number_format($profitLoss['income'], 2) }}</span>
                                </div>
                            </div>
                            
                            <div class="p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                                <div class="flex justify-between items-center">
                                    <span class="text-red-700 dark:text-red-300 font-medium">Total Costs</span>
                                    <span class="text-xl font-bold text-red-800 dark:text-red-200">${{ number_format($profitLoss['costs']['total'], 2) }}</span>
                                </div>
                            </div>
                            
                            <div class="p-4 {{ $profitLoss['profit'] >= 0 ? 'bg-blue-50 dark:bg-blue-900/20 border-blue-200 dark:border-blue-800' : 'bg-orange-50 dark:bg-orange-900/20 border-orange-200 dark:border-orange-800' }} border rounded-lg">
                                <div class="flex justify-between items-center">
                                    <span class="{{ $profitLoss['profit'] >= 0 ? 'text-blue-700 dark:text-blue-300' : 'text-orange-700 dark:text-orange-300' }} font-medium">
                                        {{ $profitLoss['profit'] >= 0 ? 'Profit' : 'Loss' }}
                                    </span>
                                    <span class="text-xl font-bold {{ $profitLoss['profit'] >= 0 ? 'text-blue-800 dark:text-blue-200' : 'text-orange-800 dark:text-orange-200' }}">
                                        ${{ number_format(abs($profitLoss['profit']), 2) }}
                                    </span>
                                </div>
                                <div class="text-sm {{ $profitLoss['profit'] >= 0 ? 'text-blue-600 dark:text-blue-400' : 'text-orange-600 dark:text-orange-400' }} mt-1">
                                    Margin: {{ $profitLoss['margin'] }}%
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Schedule & Times -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-medium mb-6">Schedule & Times</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Departure -->
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-4">
                                Departure ({{ $scheduledFlight->route->originAirport->iata_code }})
                            </h4>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Scheduled:</span>
                                    <span class="font-medium">{{ $scheduledFlight->scheduled_departure->format('H:i') }}</span>
                                </div>
                                @if($scheduledFlight->actual_departure)
                                    <div class="flex justify-between">
                                        <span class="text-gray-600 dark:text-gray-400">Actual:</span>
                                        <span class="font-medium">{{ $scheduledFlight->actual_departure->format('H:i') }}</span>
                                    </div>
                                @endif
                                @if($scheduledFlight->delay_minutes > 0)
                                    <div class="flex justify-between">
                                        <span class="text-gray-600 dark:text-gray-400">Delay:</span>
                                        <span class="font-medium text-yellow-600 dark:text-yellow-400">{{ $scheduledFlight->delay_minutes }} minutes</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Arrival -->
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-4">
                                Arrival ({{ $scheduledFlight->route->destinationAirport->iata_code }})
                            </h4>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Scheduled:</span>
                                    <span class="font-medium">{{ $scheduledFlight->scheduled_arrival->format('H:i') }}</span>
                                </div>
                                @if($scheduledFlight->actual_arrival)
                                    <div class="flex justify-between">
                                        <span class="text-gray-600 dark:text-gray-400">Actual:</span>
                                        <span class="font-medium">{{ $scheduledFlight->actual_arrival->format('H:i') }}</span>
                                    </div>
                                @endif
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Effective:</span>
                                    <span class="font-medium">{{ $scheduledFlight->effective_arrival->format('H:i') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Load Factor & Seating -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-medium mb-6">Load Factor & Seating</h3>
                    
                    <!-- Overall Load Factor -->
                    <div class="mb-6 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <div class="flex justify-between items-center mb-2">
                            <span class="font-medium">Overall Load Factor</span>
                            <span class="text-2xl font-bold">{{ number_format($scheduledFlight->load_factor, 1) }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-3">
                            <div class="bg-blue-600 h-3 rounded-full" style="width: {{ $scheduledFlight->load_factor }}%"></div>
                        </div>
                        <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400 mt-2">
                            <span>{{ $scheduledFlight->total_booked }} / {{ $scheduledFlight->total_capacity }} seats</span>
                            <span>{{ $scheduledFlight->total_available }} available</span>
                        </div>
                    </div>

                    <!-- By Class -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        @foreach($scheduledFlight->seat_capacity as $class => $capacity)
                            @php
                                $booked = $scheduledFlight->seats_booked[$class] ?? 0;
                                $loadFactor = $capacity > 0 ? ($booked / $capacity) * 100 : 0;
                                $className = \App\Models\ScheduledFlight::SEAT_CLASSES[$class];
                            @endphp
                            <div class="p-4 border border-gray-200 dark:border-gray-700 rounded-lg">
                                <div class="text-center">
                                    <h4 class="font-medium text-sm text-gray-800 dark:text-gray-200 mb-2">{{ $className }}</h4>
                                    <div class="text-2xl font-bold mb-2">{{ number_format($loadFactor, 1) }}%</div>
                                    <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-2 mb-2">
                                        <div class="bg-green-500 h-2 rounded-full" style="width: {{ $loadFactor }}%"></div>
                                    </div>
                                    <div class="text-xs text-gray-600 dark:text-gray-400">
                                        {{ $booked }} / {{ $capacity }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Financial Breakdown -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Revenue Breakdown -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-medium mb-6">Revenue Breakdown</h3>
                        
                        @foreach($incomeBreakdown['by_class'] as $class => $classData)
                            <div class="mb-6 p-4 border border-gray-200 dark:border-gray-700 rounded-lg">
                                <div class="flex justify-between items-center mb-3">
                                    <h4 class="font-medium">{{ \App\Models\ScheduledFlight::SEAT_CLASSES[$class] }}</h4>
                                    <span class="text-lg font-bold">${{ number_format($classData['total'], 2) }}</span>
                                </div>
                                <div class="text-sm text-gray-600 dark:text-gray-400 mb-3">
                                    {{ $classData['passengers'] }} passengers × ${{ number_format($classData['average_fare'], 2) }} avg fare
                                </div>
                                
                                <!-- Fare Buckets -->
                                @if(!empty($classData['buckets']))
                                    <div class="space-y-2">
                                        <h5 class="text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wide">Fare Buckets</h5>
                                        @foreach($classData['buckets'] as $bucketCode => $bucket)
                                            <div class="flex justify-between items-center text-sm">
                                                <div class="flex items-center space-x-2">
                                                    <span class="w-6 h-6 bg-blue-100 dark:bg-blue-900 rounded text-xs font-bold text-blue-600 dark:text-blue-400 flex items-center justify-center">
                                                        {{ $bucket['code'] }}
                                                    </span>
                                                    <span class="text-gray-600 dark:text-gray-400">
                                                        {{ $bucket['passengers'] }} pax × ${{ number_format($bucket['average_fare'], 2) }}
                                                    </span>
                                                </div>
                                                <span class="font-medium">${{ number_format($bucket['revenue'], 2) }}</span>
                                            </div>
                                            <div class="text-xs text-gray-500 dark:text-gray-500 ml-8">
                                                {{ $bucket['description'] }} ({{ ucfirst($bucket['fare_type']) }})
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-xs text-gray-500 dark:text-gray-500">
                                        No bookings in this class
                                    </div>
                                @endif
                            </div>
                        @endforeach
                        
                        <div class="border-t border-gray-200 dark:border-gray-700 pt-4">
                            <div class="flex justify-between items-center text-lg font-bold">
                                <span>Total Revenue</span>
                                <span>${{ number_format($incomeBreakdown['total'], 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cost Breakdown -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-medium mb-6">Cost Breakdown</h3>
                        
                        <!-- Airport Fees -->
                        <div class="mb-6 p-4 border border-gray-200 dark:border-gray-700 rounded-lg">
                            <div class="flex justify-between items-center mb-3">
                                <h4 class="font-medium">Airport Fees</h4>
                                <span class="text-lg font-bold">${{ number_format($airportFees['total'], 2) }}</span>
                            </div>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Takeoff Fee:</span>
                                    <span>${{ number_format($airportFees['takeoff_fee'], 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Landing Fee:</span>
                                    <span>${{ number_format($airportFees['landing_fee'], 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Parking Fee:</span>
                                    <span>${{ number_format($airportFees['parking_fee'], 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Passenger Facilities:</span>
                                    <span>${{ number_format($airportFees['passenger_facility_fees'], 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Security Fees:</span>
                                    <span>${{ number_format($airportFees['security_fees'], 2) }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Other Costs -->
                        <div class="space-y-4">
                            <div class="flex justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <span class="font-medium">Fuel Cost</span>
                                <span class="font-bold">${{ number_format($profitLoss['costs']['fuel'], 2) }}</span>
                            </div>
                            <div class="flex justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <span class="font-medium">Crew Cost</span>
                                <span class="font-bold">${{ number_format($profitLoss['costs']['crew'], 2) }}</span>
                            </div>
                            <div class="flex justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <span class="font-medium">Maintenance</span>
                                <span class="font-bold">${{ number_format($profitLoss['costs']['maintenance'], 2) }}</span>
                            </div>
                        </div>
                        
                        <div class="border-t border-gray-200 dark:border-gray-700 pt-4 mt-4">
                            <div class="flex justify-between items-center text-lg font-bold">
                                <span>Total Costs</span>
                                <span>${{ number_format($profitLoss['costs']['total'], 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if($scheduledFlight->notes)
                <!-- Notes -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-medium mb-4">Notes</h3>
                        <p class="text-gray-700 dark:text-gray-300">{{ $scheduledFlight->notes }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Cancel Flight Confirmation Modal -->
    <div id="cancelFlightModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg max-w-md w-full mx-4">
            <div class="p-6">
                <div class="flex items-center justify-center w-12 h-12 mx-auto mb-4 bg-red-100 dark:bg-red-900 rounded-full">
                    <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                </div>
                
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 text-center mb-2">
                    Cancel Flight {{ $scheduledFlight->flight_number }}
                </h3>
                
                <div class="text-sm text-gray-600 dark:text-gray-400 text-center mb-6">
                    <p class="mb-4">Are you sure you want to cancel this flight? This action cannot be undone.</p>
                    
                    @if($scheduledFlight->total_booked > 0)
                        <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4 text-left">
                            <div class="font-medium text-yellow-800 dark:text-yellow-200 mb-3">Financial Impact:</div>
                            
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span>Passenger Refunds ({{ $scheduledFlight->total_booked }} passengers):</span>
                                    <span class="font-medium text-red-600 dark:text-red-400">-${{ number_format($scheduledFlight->income_breakdown['total'], 2) }}</span>
                                </div>
                                
                                <div class="flex justify-between">
                                    <span>EU Compensation ({{ $scheduledFlight->compensation_tier }}):</span>
                                    <span class="font-medium text-red-600 dark:text-red-400">-£{{ number_format($scheduledFlight->total_compensation, 2) }}</span>
                                </div>
                                
                                <div class="text-xs text-yellow-700 dark:text-yellow-300 mt-2 pt-2 border-t border-yellow-200 dark:border-yellow-700">
                                    Distance: {{ number_format($scheduledFlight->getFlightDistanceKm(), 0) }}km • 
                                    Compensation: £{{ number_format($scheduledFlight->compensation_per_passenger, 0) }} per passenger
                                </div>
                                
                                <div class="flex justify-between pt-2 border-t border-yellow-200 dark:border-yellow-700 font-bold">
                                    <span>Total Cost to Airline:</span>
                                    <span class="text-red-600 dark:text-red-400">-${{ number_format($scheduledFlight->income_breakdown['total'] + $scheduledFlight->total_compensation, 2) }}</span>
                                </div>
                            </div>
                        </div>
                    @else
                        <p>The flight status will be updated to cancelled.</p>
                    @endif
                </div>
                
                <div class="flex space-x-3 justify-end">
                    <button type="button" onclick="closeCancelModal()" class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-md hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors duration-200">
                        Keep Flight
                    </button>
                    <button type="button" onclick="submitCancellation()" class="px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 dark:bg-red-500 dark:hover:bg-red-600 rounded-md transition-colors duration-200">
                        Yes, Cancel Flight
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmCancelFlight() {
            document.getElementById('cancelFlightModal').classList.remove('hidden');
            document.getElementById('cancelFlightModal').classList.add('flex');
        }

        function closeCancelModal() {
            document.getElementById('cancelFlightModal').classList.add('hidden');
            document.getElementById('cancelFlightModal').classList.remove('flex');
        }

        function submitCancellation() {
            // Show loading state
            const submitButton = event.target;
            submitButton.disabled = true;
            submitButton.textContent = 'Cancelling...';
            
            // Submit the form
            document.getElementById('cancelFlightForm').submit();
        }

        // Close modal when clicking outside
        document.getElementById('cancelFlightModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeCancelModal();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeCancelModal();
            }
        });
    </script>
</x-app-layout>