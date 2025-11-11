<x-app-layout>
    <x-company-nav :company="$company" />

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Fleet Management - {{ $company->name }} ({{ $company->iata_code }})
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Manage your aircraft fleet ({{ $aircraft->count() }} aircraft)
                </p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('aircraft-market.factory', $company) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                    + Add Aircraft
                </a>
                <a href="{{ route('companies.show', $company) }}" class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                    ← Dashboard
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Success/Error Messages -->
            @if (session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative dark:bg-green-800 dark:border-green-600 dark:text-green-200" role="alert">
                    <strong class="font-bold">Success!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative dark:bg-red-800 dark:border-red-600 dark:text-red-200" role="alert">
                    <strong class="font-bold">Error!</strong>
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative dark:bg-red-800 dark:border-red-600 dark:text-red-200" role="alert">
                    <strong class="font-bold">Validation Errors:</strong>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Fleet Statistics -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-medium mb-4">Fleet Overview</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="bg-blue-50 dark:bg-blue-900 p-4 rounded-lg">
                            <p class="text-sm text-blue-600 dark:text-blue-300">Total Aircraft</p>
                            <p class="text-2xl font-bold text-blue-800 dark:text-blue-200">{{ $aircraft->count() }}</p>
                        </div>
                        <div class="bg-green-50 dark:bg-green-900 p-4 rounded-lg">
                            <p class="text-sm text-green-600 dark:text-green-300">Owned</p>
                            <p class="text-2xl font-bold text-green-800 dark:text-green-200">{{ $aircraft->where('ownership_type', 'purchased')->count() }}</p>
                        </div>
                        <div class="bg-purple-50 dark:bg-purple-900 p-4 rounded-lg">
                            <p class="text-sm text-purple-600 dark:text-purple-300">Leased</p>
                            <p class="text-2xl font-bold text-purple-800 dark:text-purple-200">{{ $aircraft->where('ownership_type', 'leased')->count() }}</p>
                        </div>
                        <div class="bg-yellow-50 dark:bg-yellow-900 p-4 rounded-lg">
                            <p class="text-sm text-yellow-600 dark:text-yellow-300">Fleet Value</p>
                            <p class="text-2xl font-bold text-yellow-800 dark:text-yellow-200">
                                ${{ number_format($aircraft->where('ownership_type', 'purchased')->sum('purchase_price'), 0) }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fleet Filters -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium">Filter Aircraft</h3>
                        <button id="clearFilters" class="text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                            Clear all filters
                        </button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                        <!-- Search Filter -->
                        <div>
                            <label for="searchFilter" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Search</label>
                            <input type="text" id="searchFilter" placeholder="Registration, aircraft type..." class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <!-- Aircraft Type Filter -->
                        <div>
                            <label for="aircraftTypeFilter" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Aircraft Type</label>
                            <select id="aircraftTypeFilter" class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="">All Types</option>
                                @foreach($aircraft->unique('baseType.iata_code')->pluck('baseType.iata_code', 'baseType.full_name') as $fullName => $iataCode)
                                    <option value="{{ $iataCode }}">{{ $iataCode }} - {{ $fullName }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Status Filter -->
                        <div>
                            <label for="statusFilter" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                            <select id="statusFilter" class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="">All Statuses</option>
                                <option value="on_ground">On Ground</option>
                                <option value="in_air">In Air</option>
                                <option value="on_flight">On Flight</option>
                                <option value="for_sale">For Sale</option>
                            </select>
                        </div>

                        <!-- Ownership Filter -->
                        <div>
                            <label for="ownershipFilter" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Ownership</label>
                            <select id="ownershipFilter" class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="">All</option>
                                <option value="purchased">Owned</option>
                                <option value="leased">Leased</option>
                            </select>
                        </div>

                        <!-- Location Filter -->
                        <div>
                            <label for="locationFilter" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Location</label>
                            <select id="locationFilter" class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="">All Locations</option>
                                @foreach($aircraft->unique('currentAirport.iata_code')->pluck('currentAirport.iata_code', 'currentAirport.name') as $name => $iataCode)
                                    <option value="{{ $iataCode }}">{{ $iataCode }} - {{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Results Summary -->
                    <div class="mt-4 text-sm text-gray-600 dark:text-gray-400">
                        Showing <span id="filteredCount">{{ $aircraft->count() }}</span> of {{ $aircraft->count() }} aircraft
                    </div>
                </div>
            </div>

            <!-- Aircraft Table -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if($aircraft->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                            Aircraft
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                            Location
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                            Status
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                            Ownership
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                            Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach($aircraft as $plane)
                                        <tr class="aircraft-row hover:bg-gray-50 dark:hover:bg-gray-700"
                                            data-aircraft-type="{{ $plane->baseType->iata_code }}"
                                            data-status="{{ $plane->activeFlight ? 'on_flight' : $plane->status }}{{ $plane->for_sale && $plane->isPurchased() ? ' for_sale' : '' }}"
                                            data-ownership="{{ $plane->ownership_type }}"
                                            data-location="{{ $plane->currentAirport->iata_code }}"
                                            data-registration="{{ $plane->registration }}"
                                            data-aircraft-name="{{ $plane->baseType->full_name }}">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="flex-shrink-0 h-10 w-10">
                                                        <div class="h-10 w-10 rounded-full bg-gray-200 dark:bg-gray-600 flex items-center justify-center">
                                                            <svg class="h-6 w-6 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                    <div class="ml-4">
                                                        <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                                            {{ $plane->baseType->full_name }}
                                                        </div>
                                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                                            {{ $plane->registration }} • {{ $plane->baseType->iata_code }}
                                                        </div>
                                                        <div class="text-xs text-gray-400 dark:text-gray-500">
                                                            @if($plane->seatMap)
                                                                {{ number_format($plane->passenger_capacity) }} pax ({{ $plane->seatMap->name }})
                                                                <div class="text-xs mt-1">
                                                                    @foreach($plane->seats_by_class as $class => $count)
                                                                        @if($count > 0)
                                                                            <span class="inline-block mr-2">
                                                                                @switch($class)
                                                                                    @case('economy')
                                                                                        <span class="text-green-600">E: {{ $count }}</span>
                                                                                        @break
                                                                                    @case('premium_economy')
                                                                                        <span class="text-blue-600">PE: {{ $count }}</span>
                                                                                        @break
                                                                                    @case('business')
                                                                                        <span class="text-purple-600">B: {{ $count }}</span>
                                                                                        @break
                                                                                    @case('first')
                                                                                        <span class="text-yellow-600">F: {{ $count }}</span>
                                                                                        @break
                                                                                @endswitch
                                                                            </span>
                                                                        @endif
                                                                    @endforeach
                                                                </div>
                                                            @else
                                                                {{ number_format($plane->baseType->passenger_capacity) }} pax (default)
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($plane->activeFlight)
                                                    <div class="text-sm text-gray-900 dark:text-gray-100">
                                                        {{ $plane->activeFlight->originAirport->iata_code }} → {{ $plane->activeFlight->destinationAirport->iata_code }}
                                                    </div>
                                                    <div class="text-xs text-gray-500 dark:text-gray-400">
                                                        {{ App\Models\ScheduledFlight::STATUSES[$plane->activeFlight->status] }}
                                                        @php
                                                            $dep = $plane->activeFlight->actual_departure ?? $plane->activeFlight->scheduled_departure;
                                                            $arr = $plane->activeFlight->actual_arrival ?? $plane->activeFlight->scheduled_arrival;
                                                            $remaining = $arr?->diffInMinutes(now(), false) ?? 0;
                                                        @endphp
                                                        @if($dep && $arr && $remaining < 0)
                                                            • {{ abs(round($remaining)) }} min remaining
                                                        @endif
                                                    </div>
                                                    <div class="w-full bg-gray-200 rounded-full h-1 mt-1">
                                                        @php
                                                            $dep = $plane->activeFlight->actual_departure ?? $plane->activeFlight->scheduled_departure;
                                                            $arr = $plane->activeFlight->actual_arrival ?? $plane->activeFlight->scheduled_arrival;
                                                            $progress = ($dep && $arr) ? min(100, max(0, ($dep->diffInMinutes(now(), false) / max(1, $dep->diffInMinutes($arr))) * 100)) : 0;
                                                        @endphp
                                                        <div class="bg-blue-600 h-1 rounded-full" style="width: {{ $progress }}%"></div>
                                                    </div>
                                                @else
                                                    <div class="text-sm text-gray-900 dark:text-gray-100">
                                                        {{ $plane->currentAirport->name }}
                                                    </div>
                                                    <div class="text-sm text-gray-500 dark:text-gray-400">
                                                        {{ $plane->currentAirport->iata_code }} • {{ $plane->currentAirport->city }}, {{ $plane->currentAirport->country->name }}
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex flex-col space-y-1">
                                                    @if($plane->activeFlight)
                                                        @switch($plane->activeFlight->status)
                                                            @case('scheduled')
                                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-800 dark:text-yellow-200">
                                                                    Flight Scheduled
                                                                </span>
                                                                @break
                                                            @case('taxiing_departure')
                                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800 dark:bg-orange-800 dark:text-orange-200">
                                                                    Taxiing Out
                                                                </span>
                                                                @break
                                                            @case('in_flight')
                                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-200">
                                                                    In Flight
                                                                </span>
                                                                @break
                                                            @case('taxiing_arrival')
                                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800 dark:bg-purple-800 dark:text-purple-200">
                                                                    Taxiing In
                                                                </span>
                                                                @break
                                                        @endswitch
                                                    @else
                                                        @if($plane->status === 'on_ground')
                                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-200">
                                                                On Ground
                                                            </span>
                                                        @elseif($plane->status === 'in_air')
                                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-200">
                                                                In Air
                                                            </span>
                                                        @else
                                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-800 dark:text-yellow-200">
                                                                Taxiing
                                                            </span>
                                                        @endif
                                                    @endif

                                                    @if($plane->for_sale && $plane->isPurchased())
                                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800 dark:bg-orange-800 dark:text-orange-200">
                                                            For Sale
                                                        </span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($plane->isPurchased())
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-200">
                                                        Owned
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800 dark:bg-purple-800 dark:text-purple-200">
                                                        Leased
                                                    </span>
                                                    @if($plane->lease_end_date)
                                                        <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                                            Until {{ $plane->lease_end_date->format('M j, Y') }}
                                                        </div>
                                                    @endif
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <div class="flex items-center justify-end space-x-2">
                                                    <!-- Primary Action: Schedule -->
                                                    <a href="{{ route('companies.scheduled-flights.aircraft', [$company, $plane]) }}"
                                                       class="inline-flex items-center px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-md transition-colors duration-200">
                                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                        </svg>
                                                        Schedule
                                                    </a>

                                                    @if($plane->canBeRelocated())
                                                        <!-- Actions Dropdown -->
                                                        <div class="relative inline-block text-left" x-data="{ open: false }">
                                                            <button @click="open = !open" @click.away="open = false"
                                                                    class="inline-flex items-center px-3 py-1.5 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 text-xs font-medium rounded-md transition-colors duration-200">
                                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                                                                </svg>
                                                                Actions
                                                                <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                                </svg>
                                                            </button>

                                                            <div x-show="open"
                                                                 x-transition:enter="transition ease-out duration-100"
                                                                 x-transition:enter-start="transform opacity-0 scale-95"
                                                                 x-transition:enter-end="transform opacity-100 scale-100"
                                                                 x-transition:leave="transition ease-in duration-75"
                                                                 x-transition:leave-start="transform opacity-100 scale-100"
                                                                 x-transition:leave-end="transform opacity-0 scale-95"
                                                                 class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white dark:bg-gray-800 ring-1 ring-black ring-opacity-5 z-10">
                                                                <div class="py-1">
                                                                    <!-- Seat Map Action -->
                                                                    <button onclick="showSeatMapModal('{{ $plane->id }}', '{{ $plane->base_type_id }}', '{{ $plane->full_name }}', {{ $plane->seatMap ? $plane->seatMap->id : 'null' }})"
                                                                            class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-blue-900 hover:text-blue-700 dark:hover:text-blue-300">
                                                                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                                        </svg>
                                                                        Configure Seats
                                                                    </button>

                                                                    <!-- Relocate Action -->
                                                                    <button onclick="showRelocateModal('{{ $plane->id }}', '{{ $plane->full_name }}', '{{ $plane->currentAirport->iata_code }}', '{{ $plane->current_airport_id }}')"
                                                                            class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-green-50 dark:hover:bg-green-900 hover:text-green-700 dark:hover:text-green-300">
                                                                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                                                        </svg>
                                                                        Relocate Aircraft
                                                                    </button>

                                                                    @if($plane->isPurchased())
                                                                        <div class="border-t border-gray-100 dark:border-gray-700"></div>
                                                                        @if(!$plane->for_sale)
                                                                            <!-- Sell Action -->
                                                                            <button onclick="showSellModal('{{ $plane->id }}', '{{ $plane->full_name }}', '{{ number_format($plane->purchase_price, 2) }}')"
                                                                                    class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-orange-50 dark:hover:bg-orange-900 hover:text-orange-700 dark:hover:text-orange-300">
                                                                                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                                                                </svg>
                                                                                List for Sale
                                                                            </button>
                                                                        @else
                                                                            <!-- Remove from Sale Action -->
                                                                            <form method="POST" action="{{ route('aircraft.remove-from-sale', [$company, $plane]) }}" class="w-full">
                                                                                @csrf
                                                                                <button type="submit"
                                                                                        class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                                                                                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                                                    </svg>
                                                                                    Remove from Sale
                                                                                </button>
                                                                            </form>
                                                                        @endif
                                                                    @else
                                                                        @if($plane->canBeTerminated())
                                                                            <div class="border-t border-gray-100 dark:border-gray-700"></div>
                                                                            <!-- Terminate Lease Action -->
                                                                            <form method="POST" action="{{ route('aircraft.terminate-lease', [$company, $plane]) }}" class="w-full">
                                                                                @csrf
                                                                                <button type="submit"
                                                                                        onclick="return confirm('Are you sure you want to terminate this lease? The aircraft will be returned to the market.')"
                                                                                        class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-red-50 dark:hover:bg-red-900 hover:text-red-700 dark:hover:text-red-300">
                                                                                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                                                    </svg>
                                                                                    Terminate Lease
                                                                                </button>
                                                                            </form>
                                                                        @endif
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <!-- Disabled state -->
                                                        <span class="inline-flex items-center px-3 py-1.5 bg-gray-100 dark:bg-gray-700 text-gray-400 dark:text-gray-500 text-xs font-medium rounded-md">
                                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                                                            </svg>
                                                            {{ $plane->activeFlight ? 'On Flight' : 'In Use' }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">No aircraft in fleet</h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Start building your fleet by purchasing or leasing aircraft from the market.</p>
                            <div class="mt-6">
                                <a href="{{ route('aircraft-market.factory', $company) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                    Browse Aircraft Market
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Sell Aircraft Modal -->
    <div id="sellModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
            <div class="mt-3 text-center">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100" id="sellModalTitle">List Aircraft for Sale</h3>
                <div class="mt-2 px-7 py-3">
                    <p class="text-sm text-gray-500 dark:text-gray-400" id="sellModalDescription">
                        Set a price for your aircraft.
                    </p>
                </div>
                <form id="sellForm" method="POST">
                    @csrf
                    <div class="mt-4">
                        <label for="sale_price" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Sale Price ($)</label>
                        <input type="number" name="sale_price" id="sale_price" required min="1000000" max="1000000000" step="1000"
                               class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-orange-500 focus:border-orange-500">
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Minimum: $1,000,000</p>
                    </div>
                    <div class="items-center px-4 py-3">
                        <button type="submit" class="px-4 py-2 bg-orange-500 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-300">
                            List for Sale
                        </button>
                        <button type="button" onclick="closeSellModal()" class="mt-3 px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300 text-base font-medium rounded-md w-full shadow-sm hover:bg-gray-400 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-300">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Seat Map Modal -->
    <div id="seatMapModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
            <div class="mt-3 text-center">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100" id="seatMapModalTitle">Configure Seat Map</h3>
                <div class="mt-2 px-7 py-3">
                    <p class="text-sm text-gray-500 dark:text-gray-400" id="seatMapModalDescription">
                        Choose a seat configuration for this aircraft.
                    </p>
                </div>
                <form id="seatMapForm" method="POST" action="#">
                    @csrf
                    @method('PATCH')
                    <div class="mt-4">
                        <label for="seat_map_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Seat Map</label>
                        <select name="seat_map_id" id="seat_map_id"
                               class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Default Configuration</option>
                            <!-- Options will be populated by JavaScript -->
                        </select>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            <a href="#" id="manageSeatMapsLink" class="text-blue-600 hover:text-blue-800">Manage seat maps for this aircraft type</a>
                        </p>
                    </div>
                    <div class="items-center px-4 py-3">
                        <button type="submit" class="px-4 py-2 bg-blue-500 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-300">
                            Update Seat Map
                        </button>
                        <button type="button" onclick="closeSeatMapModal()" class="mt-3 px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300 text-base font-medium rounded-md w-full shadow-sm hover:bg-gray-400 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-300">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Aircraft Relocation Modal -->
    <div id="relocateModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
            <div class="mt-3 text-center">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100" id="relocateModalTitle">Relocate Aircraft</h3>
                <div class="mt-2 px-7 py-3">
                    <p class="text-sm text-gray-500 dark:text-gray-400" id="relocateModalDescription">
                        Schedule a ferry flight to move this aircraft to another airport.
                    </p>
                </div>
                <form id="relocateForm" method="POST">
                    @csrf
                    <div class="mt-4 space-y-4">
                        <div>
                            <x-airport-select
                                name="destination_airport_id"
                                id="destination_airport_id"
                                label="Destination Airport"
                                placeholder="Search destination airport..."
                                :airports="$airports"
                                :hubAirportId="$company->home_airport_id"
                                showLabel="true"
                                required="true"
                            />
                        </div>

                        <div>
                            <label for="departure_time" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Departure Time</label>
                            <input type="datetime-local" name="departure_time" id="departure_time" required
                                   class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500">
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Must be in the future</p>
                        </div>

                        <div id="flightInfoDisplay" class="hidden mt-4 p-3 bg-blue-50 dark:bg-blue-900 rounded-lg">
                            <div class="text-sm">
                                <div class="font-medium text-blue-800 dark:text-blue-200">Flight Information</div>
                                <div class="text-blue-600 dark:text-blue-300 mt-1">
                                    <span id="flightDistance">-</span> nautical miles •
                                    <span id="flightDuration">-</span> minutes total flight time
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="items-center px-4 py-3">
                        <button type="submit" class="px-4 py-2 bg-green-500 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-300">
                            Schedule Relocation
                        </button>
                        <button type="button" onclick="closeRelocateModal()" class="mt-3 px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300 text-base font-medium rounded-md w-full shadow-sm hover:bg-gray-400 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-300">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Fleet page JavaScript
        console.log('Fleet page JavaScript loaded');

        function showSellModal(aircraftId, aircraftName, purchasePrice) {
            document.getElementById('sellModalTitle').textContent = `Sell ${aircraftName}`;
            document.getElementById('sellModalDescription').textContent = `Purchase price: $${purchasePrice} - Set a sale price for this aircraft.`;
            document.getElementById('sellForm').action = `/companies/{{ $company->id }}/aircraft/${aircraftId}/list-for-sale`;
            document.getElementById('sale_price').value = purchasePrice.replace(/,/g, '');
            document.getElementById('sellModal').classList.remove('hidden');
            document.getElementById('sale_price').focus();
        }

        function closeSellModal() {
            document.getElementById('sellModal').classList.add('hidden');
            document.getElementById('sale_price').value = '';
        }

        // Close modal when clicking outside
        document.getElementById('sellModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeSellModal();
            }
        });

        async function showSeatMapModal(aircraftId, baseTypeId, aircraftName, currentSeatMapId) {
            console.log('showSeatMapModal called with:', { aircraftId, baseTypeId, aircraftName, currentSeatMapId });
            document.getElementById('seatMapModalTitle').textContent = `Configure Seat Map - ${aircraftName}`;

            // Set the correct form action for updating aircraft seat map
            const formAction = `/companies/{{ $company->id }}/aircraft/${aircraftId}/seat-map`;
            const form = document.getElementById('seatMapForm');
            form.action = formAction;
            form.setAttribute('data-aircraft-id', aircraftId);
            console.log('Setting form action to:', formAction);

            // Set the link for managing seat maps (separate from form action)
            const managementLink = `/companies/{{ $company->id }}/aircraft-base-types/${baseTypeId}/seat-maps`;
            document.getElementById('manageSeatMapsLink').href = managementLink;
            console.log('Management link set to:', managementLink);

            // Fetch available seat maps for this aircraft type
            try {
                const response = await fetch(`/api/aircraft-base-types/${baseTypeId}/seat-maps`);
                const seatMaps = await response.json();

                const select = document.getElementById('seat_map_id');
                select.innerHTML = '<option value="">Default Configuration</option>';

                seatMaps.forEach(seatMap => {
                    const option = document.createElement('option');
                    option.value = seatMap.id;
                    option.textContent = `${seatMap.name} (${seatMap.total_seats} seats)`;
                    if (currentSeatMapId && currentSeatMapId == seatMap.id) {
                        option.selected = true;
                    }
                    select.appendChild(option);
                });
            } catch (error) {
                console.error('Failed to load seat maps:', error);
            }

            document.getElementById('seatMapModal').classList.remove('hidden');

            // Double-check the form action after modal is shown
            setTimeout(() => {
                const form = document.getElementById('seatMapForm');
                console.log('Final form action after modal shown:', form.action);
                console.log('Expected form action should be:', formAction);
            }, 100);
        }

        function closeSeatMapModal() {
            document.getElementById('seatMapModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('seatMapModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeSeatMapModal();
            }
        });

        // Debug form submission
        document.getElementById('seatMapForm').addEventListener('submit', function(e) {
            console.log('Form submitting to:', this.action);
            console.log('Form method:', this.method);
            console.log('Seat map ID:', document.getElementById('seat_map_id').value);
            console.log('Current URL:', window.location.href);

            // Last-ditch attempt to fix the action if it's wrong
            if (!this.action || this.action.includes('aircraft-base-types') || this.action.endsWith('#')) {
                console.error('Form action is wrong, attempting to fix it...');
                // This should not happen, but let's try to fix it
                const aircraftId = this.getAttribute('data-aircraft-id');
                if (aircraftId) {
                    this.action = `/companies/{{ $company->id }}/aircraft/${aircraftId}/seat-map`;
                    console.log('Fixed form action to:', this.action);
                } else {
                    console.error('Cannot fix form action - no aircraft ID available');
                    e.preventDefault(); // Prevent submission
                    return false;
                }
            }
        });

        async function showRelocateModal(aircraftId, aircraftName, currentAirport, currentAirportId) {
            document.getElementById('relocateModalTitle').textContent = `Relocate ${aircraftName}`;
            document.getElementById('relocateModalDescription').textContent = `Currently at ${currentAirport}. Select destination and departure time.`;
            document.getElementById('relocateForm').action = `/companies/{{ $company->id }}/aircraft/${aircraftId}/relocate`;

            // Store current aircraft and airport IDs for flight calculation
            document.getElementById('relocateForm').setAttribute('data-aircraft-id', aircraftId);
            document.getElementById('relocateForm').setAttribute('data-current-airport-id', currentAirportId);

            // Set minimum departure time to current time + 30 minutes
            const now = new Date();
            now.setMinutes(now.getMinutes() + 30);
            document.getElementById('departure_time').min = now.toISOString().slice(0, 16);
            document.getElementById('departure_time').value = now.toISOString().slice(0, 16);

            // Filter out current airport from the component
            const airportComponent = document.querySelector('[x-data*="airportSelect"]');
            if (airportComponent && airportComponent.__x) {
                const componentData = airportComponent.__x.$data;
                // Filter out the current airport
                const filteredAirports = componentData.airports.filter(airport => airport.id != currentAirportId);
                componentData.filteredAirports = filteredAirports;
                componentData.airports = filteredAirports; // Also update the main airports array
            }

            document.getElementById('flightInfoDisplay').classList.add('hidden');
            document.getElementById('relocateModal').classList.remove('hidden');
        }

        function closeRelocateModal() {
            document.getElementById('relocateModal').classList.add('hidden');
            document.getElementById('flightInfoDisplay').classList.add('hidden');

            // Clear data attributes
            const form = document.getElementById('relocateForm');
            form.removeAttribute('data-aircraft-id');
            form.removeAttribute('data-current-airport-id');

            // Reset airport selection
            const airportComponent = document.querySelector('[x-data*="airportSelect"]');
            if (airportComponent && airportComponent.__x) {
                const componentData = airportComponent.__x.$data;
                // Reset to full airport list
                componentData.airports = @json($airports);
                componentData.filteredAirports = @json($airports);
                componentData.selectedAirport = null;
                componentData.searchTerm = '';
            }
        }

        // Close modal when clicking outside
        document.getElementById('relocateModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeRelocateModal();
            }
        });

        // Show flight info when destination is selected
        document.getElementById('destination_airport_id').addEventListener('change', function() {
            if (this.value) {
                document.getElementById('flightInfoDisplay').classList.remove('hidden');
                document.getElementById('flightDistance').textContent = 'Calculating...';
                document.getElementById('flightDuration').textContent = 'Calculating...';

                // Get current aircraft and airport IDs from the modal form data attributes
                const form = document.getElementById('relocateForm');
                const aircraftId = form.getAttribute('data-aircraft-id');
                const currentAirportId = form.getAttribute('data-current-airport-id');

                // Calculate actual flight distance and time
                fetch(`/api/flight-calculation?departure_airport_id=${currentAirportId}&arrival_airport_id=${this.value}&aircraft_id=${aircraftId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.error) {
                            console.error('Flight calculation error:', data.error);
                            document.getElementById('flightDistance').textContent = 'Error';
                            document.getElementById('flightDuration').textContent = 'Error';
                            return;
                        }

                        document.getElementById('flightDistance').textContent = data.formatted_distance;
                        document.getElementById('flightDuration').textContent = data.formatted_duration;
                    })
                    .catch(error => {
                        console.error('Failed to calculate flight:', error);
                        document.getElementById('flightDistance').textContent = 'Error';
                        document.getElementById('flightDuration').textContent = 'Error';
                    });
            } else {
                document.getElementById('flightInfoDisplay').classList.add('hidden');
            }
        });

        // Fleet filtering functionality
        function initializeFleetFilters() {
            const filters = {
                search: document.getElementById('searchFilter'),
                aircraftType: document.getElementById('aircraftTypeFilter'),
                status: document.getElementById('statusFilter'),
                ownership: document.getElementById('ownershipFilter'),
                location: document.getElementById('locationFilter')
            };

            const clearButton = document.getElementById('clearFilters');
            const filteredCountElement = document.getElementById('filteredCount');
            const aircraftRows = document.querySelectorAll('.aircraft-row');
            const totalCount = aircraftRows.length;

            function applyFilters() {
                let visibleCount = 0;

                aircraftRows.forEach(row => {
                    let isVisible = true;

                    // Check search filter
                    if (filters.search.value) {
                        const searchTerm = filters.search.value.toLowerCase();
                        const searchText = (
                            row.dataset.registration + ' ' +
                            row.dataset.aircraftName + ' ' +
                            row.dataset.aircraftType + ' ' +
                            row.dataset.location
                        ).toLowerCase();

                        if (!searchText.includes(searchTerm)) {
                            isVisible = false;
                        }
                    }

                    // Check aircraft type filter
                    if (filters.aircraftType.value && !row.dataset.aircraftType.includes(filters.aircraftType.value)) {
                        isVisible = false;
                    }

                    // Check status filter
                    if (filters.status.value) {
                        const rowStatus = row.dataset.status;
                        if (filters.status.value === 'for_sale') {
                            if (!rowStatus.includes('for_sale')) {
                                isVisible = false;
                            }
                        } else if (!rowStatus.includes(filters.status.value)) {
                            isVisible = false;
                        }
                    }

                    // Check ownership filter
                    if (filters.ownership.value && row.dataset.ownership !== filters.ownership.value) {
                        isVisible = false;
                    }

                    // Check location filter
                    if (filters.location.value && row.dataset.location !== filters.location.value) {
                        isVisible = false;
                    }

                    // Show/hide row
                    if (isVisible) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                // Update count
                filteredCountElement.textContent = visibleCount;

                // Show/hide empty state
                const tbody = aircraftRows[0]?.closest('tbody');
                const table = tbody?.closest('table');
                const emptyState = table?.nextElementSibling;

                if (visibleCount === 0 && tbody) {
                    // Create filtered empty state if it doesn't exist
                    let filteredEmptyState = document.getElementById('filtered-empty-state');
                    if (!filteredEmptyState) {
                        filteredEmptyState = document.createElement('div');
                        filteredEmptyState.id = 'filtered-empty-state';
                        filteredEmptyState.className = 'text-center py-12';
                        filteredEmptyState.innerHTML = `
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">No aircraft match your filters</h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Try adjusting your filter criteria to see more results.</p>
                        `;
                        table?.parentNode.insertBefore(filteredEmptyState, table.nextSibling);
                    }
                    table.style.display = 'none';
                    filteredEmptyState.style.display = 'block';
                } else {
                    table.style.display = '';
                    const filteredEmptyState = document.getElementById('filtered-empty-state');
                    if (filteredEmptyState) {
                        filteredEmptyState.style.display = 'none';
                    }
                }
            }

            function clearAllFilters() {
                Object.values(filters).forEach(filter => {
                    filter.value = '';
                });
                applyFilters();
            }

            // Add event listeners
            Object.entries(filters).forEach(([key, filter]) => {
                if (key === 'search') {
                    // Add debounced input listener for search
                    let searchTimeout;
                    filter.addEventListener('input', () => {
                        clearTimeout(searchTimeout);
                        searchTimeout = setTimeout(applyFilters, 300);
                    });
                } else {
                    filter.addEventListener('change', applyFilters);
                }
            });

            clearButton.addEventListener('click', clearAllFilters);

            // Initialize with current state
            applyFilters();
        }

        // Initialize filters when page loads
        document.addEventListener('DOMContentLoaded', initializeFleetFilters);
    </script>
</x-app-layout>
