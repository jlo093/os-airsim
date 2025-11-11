<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Flight Search Results
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    {{ $originAirport->iata_code }} → {{ $destinationAirport->iata_code }} • {{ $flightDate->format('l, M j, Y') }} • {{ ucfirst(str_replace('_', ' ', $seatClass)) }} • {{ $passengers }} {{ $passengers == 1 ? 'passenger' : 'passengers' }}
                </p>
            </div>
            <a href="{{ route('flight-search.index') }}" 
               class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                ← New Search
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <!-- Search Summary -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-6">
                            <div class="text-center">
                                <div class="font-mono text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $originAirport->iata_code }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $originAirport->city }}</div>
                            </div>
                            <div class="flex flex-col items-center">
                                <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $flightDate->format('M j') }}</div>
                            </div>
                            <div class="text-center">
                                <div class="font-mono text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $destinationAirport->iata_code }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $destinationAirport->city }}</div>
                            </div>
                        </div>
                        
                        <div class="text-right">
                            <div class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ count($searchResults) }} {{ count($searchResults) == 1 ? 'flight' : 'flights' }} found</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">{{ ucfirst(str_replace('_', ' ', $seatClass)) }} class</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modify Search -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-4">
                    <form method="POST" action="{{ route('flight-search.search') }}" class="flex flex-wrap items-end gap-4">
                        @csrf
                        <input type="hidden" name="origin_airport_id" value="{{ $originAirport->id }}">
                        <input type="hidden" name="destination_airport_id" value="{{ $destinationAirport->id }}">
                        
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Date</label>
                            <input type="date" name="flight_date" value="{{ $flightDate->format('Y-m-d') }}" min="{{ date('Y-m-d') }}"
                                   class="text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Class</label>
                            <select name="seat_class" class="text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="economy" {{ $seatClass == 'economy' ? 'selected' : '' }}>Economy</option>
                                <option value="premium_economy" {{ $seatClass == 'premium_economy' ? 'selected' : '' }}>Premium Economy</option>
                                <option value="business" {{ $seatClass == 'business' ? 'selected' : '' }}>Business</option>
                                <option value="first" {{ $seatClass == 'first' ? 'selected' : '' }}>First</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Passengers</label>
                            <select name="passengers" class="text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                @for($i = 1; $i <= 9; $i++)
                                    <option value="{{ $i }}" {{ $passengers == $i ? 'selected' : '' }}>{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700">
                            Update Search
                        </button>
                    </form>
                </div>
            </div>

            <!-- Results -->
            @if(count($searchResults) > 0)
                <div class="space-y-4">
                    @foreach($searchResults as $index => $result)
                        @php
                            $flights = $result['flights'];
                            $fareBucket = $result['fare_bucket'];
                            $fareStructure = $result['fare_structure'];
                            $isConnecting = $result['type'] === 'connecting';
                            $mainFlight = $flights[0]; // For single flights or first leg
                            $company = $mainFlight->route->company;
                        @endphp
                        
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition-shadow duration-200">
                            <div class="p-6">
                                <div class="flex items-center justify-between">
                                    <!-- Flight Info -->
                                    <div class="flex-1">
                                        @if(!$isConnecting)
                                            <!-- Direct Flight Layout -->
                                            <div class="flex items-center space-x-4">
                                                <!-- Airline -->
                                                <div class="text-center min-w-0">
                                                    <div class="font-semibold text-gray-900 dark:text-gray-100">{{ $company->name }}</div>
                                                    <div class="text-sm text-gray-500 dark:text-gray-400">
                                                        {{ $company->iata_code ?? substr($company->name, 0, 2) }}{{ $mainFlight->flight_number }}
                                                    </div>
                                                </div>
                                                
                                                <!-- Departure -->
                                                <div class="text-center min-w-0">
                                                    <div class="text-2xl font-mono font-bold text-gray-900 dark:text-gray-100">
                                                        {{ $mainFlight->scheduled_departure->format('H:i') }}
                                                    </div>
                                                    <div class="text-sm text-gray-500 dark:text-gray-400">{{ $originAirport->iata_code }}</div>
                                                </div>
                                                
                                                <!-- Flight Path -->
                                                <div class="flex-1 flex flex-col items-center min-w-0">
                                                    <div class="text-xs text-gray-500 dark:text-gray-400 mb-1">
                                                        {{ floor($result['total_duration'] / 60) }}h {{ $result['total_duration'] % 60 }}m • {{ $mainFlight->aircraft->baseType->full_name }}
                                                    </div>
                                                    <div class="w-full flex items-center">
                                                        <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
                                                        <div class="flex-1 h-0.5 bg-blue-600 mx-2"></div>
                                                        <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                            <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"></path>
                                                        </svg>
                                                        <div class="flex-1 h-0.5 bg-blue-600 mx-2"></div>
                                                        <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
                                                    </div>
                                                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">Direct flight</div>
                                                </div>
                                                
                                                <!-- Arrival -->
                                                <div class="text-center min-w-0">
                                                    <div class="text-2xl font-mono font-bold text-gray-900 dark:text-gray-100">
                                                        {{ $mainFlight->scheduled_arrival->format('H:i') }}
                                                    </div>
                                                    <div class="text-sm text-gray-500 dark:text-gray-400">{{ $destinationAirport->iata_code }}</div>
                                                </div>
                                            </div>
                                        @else
                                            <!-- Connecting Flight Layout -->
                                            <div class="space-y-3">
                                                <!-- Header with total duration and stops -->
                                                <div class="flex items-center justify-between">
                                                    <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                                        {{ floor($result['total_duration'] / 60) }}h {{ $result['total_duration'] % 60 }}m total
                                                        • {{ count($flights) - 1 }} {{ count($flights) - 1 == 1 ? 'stop' : 'stops' }}
                                                    </div>
                                                    <div class="text-sm text-gray-500 dark:text-gray-400">
                                                        Layover: {{ floor($result['layover_duration'] / 60) }}h {{ $result['layover_duration'] % 60 }}m
                                                    </div>
                                                </div>
                                                
                                                <!-- Flight segments -->
                                                <div class="flex items-center space-x-2 overflow-x-auto">
                                                    @foreach($flights as $segIndex => $segment)
                                                        @if($segIndex > 0)
                                                            <!-- Connection indicator -->
                                                            <div class="flex flex-col items-center px-2 min-w-0">
                                                                <div class="text-xs font-mono text-gray-600 dark:text-gray-400 mb-1">
                                                                    {{ $segment->route->originAirport->iata_code }}
                                                                </div>
                                                                <div class="w-3 h-3 bg-orange-500 rounded-full flex-shrink-0"></div>
                                                                <div class="text-xs text-orange-600 dark:text-orange-400 mt-1">
                                                                    {{ floor($result['layover_duration'] / 60) }}h{{ $result['layover_duration'] % 60 }}m
                                                                </div>
                                                            </div>
                                                        @endif
                                                        
                                                        <!-- Flight segment -->
                                                        <div class="flex items-center space-x-3 bg-gray-50 dark:bg-gray-700 rounded-lg p-3 min-w-0">
                                                            <!-- Departure -->
                                                            <div class="text-center min-w-0">
                                                                <div class="font-mono font-bold text-gray-900 dark:text-gray-100">
                                                                    {{ $segment->scheduled_departure->format('H:i') }}
                                                                </div>
                                                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                                                    {{ $segment->route->originAirport->iata_code }}
                                                                </div>
                                                            </div>
                                                            
                                                            <!-- Flight info -->
                                                            <div class="flex flex-col items-center min-w-0">
                                                                <div class="text-xs text-gray-600 dark:text-gray-400 mb-1">
                                                                    {{ $segment->route->company->iata_code ?? substr($segment->route->company->name, 0, 2) }}{{ $segment->flight_number }}
                                                                </div>
                                                                <div class="w-full flex items-center">
                                                                    <div class="w-1.5 h-1.5 bg-blue-600 rounded-full"></div>
                                                                    <div class="flex-1 h-0.5 bg-blue-600 mx-1"></div>
                                                                    <svg class="w-3 h-3 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                                        <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"></path>
                                                                    </svg>
                                                                    <div class="flex-1 h-0.5 bg-blue-600 mx-1"></div>
                                                                    <div class="w-1.5 h-1.5 bg-blue-600 rounded-full"></div>
                                                                </div>
                                                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                                                    {{ floor($segment->scheduled_departure->diffInMinutes($segment->scheduled_arrival) / 60) }}h{{ $segment->scheduled_departure->diffInMinutes($segment->scheduled_arrival) % 60 }}m
                                                                </div>
                                                            </div>
                                                            
                                                            <!-- Arrival -->
                                                            <div class="text-center min-w-0">
                                                                <div class="font-mono font-bold text-gray-900 dark:text-gray-100">
                                                                    {{ $segment->scheduled_arrival->format('H:i') }}
                                                                </div>
                                                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                                                    {{ $segment->route->destinationAirport->iata_code }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <!-- Price and Booking -->
                                    <div class="ml-6 text-right">
                                        <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                                            ${{ number_format($result['total_price'], 0) }}
                                        </div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                            ${{ number_format($result['price_per_person'], 0) }} per person
                                        </div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400 mb-3">
                                            @if($isConnecting && isset($result['pricing_method']) && $result['pricing_method'] === 'by_segments')
                                                Segment pricing • {{ $result['available_seats'] }} seats left
                                            @elseif(is_array($fareBucket))
                                                Multiple fares • {{ $result['available_seats'] }} seats left
                                            @else
                                                Fare {{ $fareBucket->bucket_code }} • {{ $result['available_seats'] }} seats left
                                            @endif
                                        </div>
                                        
                                        <div class="space-y-2">
                                            @if(!$isConnecting)
                                                <!-- Direct flight booking -->
                                                <a href="{{ route('flight-booking.select-company', [$mainFlight, $fareBucket]) }}?passengers={{ $passengers }}"
                                                   class="w-full inline-flex items-center justify-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                                    Book Now
                                                </a>
                                                <a href="{{ route('flight-search.details', $mainFlight) }}?seat_class={{ $seatClass }}&passengers={{ $passengers }}"
                                                   class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                                    View Details
                                                </a>
                                            @else
                                                <!-- Connecting flight - disabled booking for now -->
                                                <button disabled
                                                        class="w-full inline-flex items-center justify-center px-4 py-2 bg-gray-400 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest opacity-50 cursor-not-allowed">
                                                    Multi-Segment Booking
                                                </button>
                                                <div class="text-xs text-gray-500 dark:text-gray-400 text-center">
                                                    Connecting flights require special booking
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Additional Details Toggle -->
                                <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                                    <button type="button" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-200" 
                                            onclick="toggleDetails('flight-{{ $index }}')">
                                        View flight details
                                    </button>
                                    
                                    <div id="flight-{{ $index }}" class="hidden mt-4">
                                        @if(!$isConnecting)
                                            <!-- Direct Flight Details -->
                                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                                <div>
                                                    <div class="font-medium text-gray-900 dark:text-gray-100">Aircraft</div>
                                                    <div class="text-gray-600 dark:text-gray-400">{{ $mainFlight->aircraft->baseType->manufacturer }} {{ $mainFlight->aircraft->baseType->model }}</div>
                                                    <div class="text-gray-500 dark:text-gray-500">Registration: {{ $mainFlight->aircraft->registration }}</div>
                                                </div>
                                                <div>
                                                    <div class="font-medium text-gray-900 dark:text-gray-100">Seat Configuration</div>
                                                    <div class="text-gray-600 dark:text-gray-400">
                                                        @if($mainFlight->economy_capacity > 0)
                                                            Economy: {{ $mainFlight->economy_capacity - $mainFlight->economy_booked }}/{{ $mainFlight->economy_capacity }} available<br>
                                                        @endif
                                                        @if($mainFlight->premium_economy_capacity > 0)
                                                            Premium Economy: {{ $mainFlight->premium_economy_capacity - $mainFlight->premium_economy_booked }}/{{ $mainFlight->premium_economy_capacity }} available<br>
                                                        @endif
                                                        @if($mainFlight->business_capacity > 0)
                                                            Business: {{ $mainFlight->business_capacity - $mainFlight->business_booked }}/{{ $mainFlight->business_capacity }} available<br>
                                                        @endif
                                                        @if($mainFlight->first_capacity > 0)
                                                            First: {{ $mainFlight->first_capacity - $mainFlight->first_booked }}/{{ $mainFlight->first_capacity }} available
                                                        @endif
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="font-medium text-gray-900 dark:text-gray-100">Fare Options</div>
                                                    <div class="text-gray-600 dark:text-gray-400">
                                                        @foreach($result['all_buckets'] as $bucket)
                                                            <div class="flex justify-between">
                                                                <span>{{ $bucket->bucket_code }} ({{ $bucket->fare_type_label }}):</span>
                                                                <span>${{ number_format($bucket->price_usd * $passengers, 0) }}</span>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <!-- Connecting Flight Details -->
                                            <div class="space-y-6">
                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                                    <div>
                                                        <div class="font-medium text-gray-900 dark:text-gray-100 mb-2">Journey Summary</div>
                                                        <div class="text-gray-600 dark:text-gray-400">
                                                            <div>Total Duration: {{ floor($result['total_duration'] / 60) }}h {{ $result['total_duration'] % 60 }}m</div>
                                                            <div>Layover Time: {{ floor($result['layover_duration'] / 60) }}h {{ $result['layover_duration'] % 60 }}m</div>
                                                            <div>Total Distance: Multiple segments</div>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <div class="font-medium text-gray-900 dark:text-gray-100 mb-2">Pricing Method</div>
                                                        <div class="text-gray-600 dark:text-gray-400">
                                                            @if(isset($result['pricing_method']) && $result['pricing_method'] === 'by_segments')
                                                                <div class="text-orange-600 dark:text-orange-400">Segment-based pricing</div>
                                                                <div class="text-xs mt-1">Each flight segment is priced individually</div>
                                                            @else
                                                                <div class="text-green-600 dark:text-green-400">Through fare available</div>
                                                                <div class="text-xs mt-1">Single fare covering the entire journey</div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <!-- Individual Flight Segments -->
                                                @foreach($flights as $segIndex => $segment)
                                                    <div class="border border-gray-200 dark:border-gray-600 rounded-lg p-4">
                                                        <div class="font-medium text-gray-900 dark:text-gray-100 mb-3">
                                                            Segment {{ $segIndex + 1 }}: {{ $segment->route->originAirport->iata_code }} → {{ $segment->route->destinationAirport->iata_code }}
                                                        </div>
                                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                                            <div>
                                                                <div class="font-medium text-gray-700 dark:text-gray-300">Flight Info</div>
                                                                <div class="text-gray-600 dark:text-gray-400">
                                                                    <div>{{ $segment->route->company->name }}</div>
                                                                    <div>Flight {{ $segment->flight_number }}</div>
                                                                    <div>{{ $segment->scheduled_departure->format('M j, H:i') }} - {{ $segment->scheduled_arrival->format('H:i') }}</div>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <div class="font-medium text-gray-700 dark:text-gray-300">Aircraft</div>
                                                                <div class="text-gray-600 dark:text-gray-400">
                                                                    <div>{{ $segment->aircraft->baseType->manufacturer }} {{ $segment->aircraft->baseType->model }}</div>
                                                                    <div>{{ $segment->aircraft->registration }}</div>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <div class="font-medium text-gray-700 dark:text-gray-300">Seat Availability</div>
                                                                <div class="text-gray-600 dark:text-gray-400">
                                                                    @php
                                                                        $segmentSeats = $segment->{$seatClass . '_capacity'} - $segment->{$seatClass . '_booked'};
                                                                    @endphp
                                                                    <div>{{ ucfirst(str_replace('_', ' ', $seatClass)) }}: {{ $segmentSeats }} available</div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">No flights found</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            No flights available for this route on {{ $flightDate->format('M j, Y') }} in {{ ucfirst(str_replace('_', ' ', $seatClass)) }} class.
                        </p>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Try adjusting your search criteria or choosing a different date.
                        </p>
                        <div class="mt-6">
                            <a href="{{ route('flight-search.index') }}" 
                               class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                Try New Search
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
        function toggleDetails(elementId) {
            const element = document.getElementById(elementId);
            const button = event.target;
            
            if (element.classList.contains('hidden')) {
                element.classList.remove('hidden');
                button.textContent = 'Hide flight details';
            } else {
                element.classList.add('hidden');
                button.textContent = 'View flight details';
            }
        }
    </script>
</x-app-layout>