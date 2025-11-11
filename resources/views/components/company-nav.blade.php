@props(['company'])

<nav class="bg-gray-100 dark:bg-gray-900 border-b border-gray-200 dark:border-gray-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-12">
            <div class="flex items-center space-x-8">
                <!-- Company Info -->
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="h-8 w-8 rounded-full bg-blue-600 flex items-center justify-center">
                            <span class="text-white font-medium text-sm">{{ substr($company->name, 0, 1) }}</span>
                        </div>
                    </div>
                    <div class="ml-3">
                        <div class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $company->name }}</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ $company->homeAirport->iata_code }} • ${{ number_format($company->balance, 0) }}</div>
                    </div>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('companies.show', $company) }}"
                       class="inline-flex items-center px-1 pt-1 text-sm font-medium {{ request()->routeIs('companies.show') ? 'text-blue-600 dark:text-blue-400 border-b-2 border-blue-600 dark:border-blue-400' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' }}">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6H8V5z"></path>
                        </svg>
                        Dashboard
                    </a>

                    <!-- Fleet Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button type="button"
                                class="inline-flex items-center px-1 pt-1 text-sm font-medium {{ (request()->routeIs('companies.fleet.*') || request()->routeIs('aircraft-market.*')) ? 'text-blue-600 dark:text-blue-400 border-b-2 border-blue-600 dark:border-blue-400' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' }}"
                                @click="open = !open" @keydown.escape.window="open = false">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                            Fleet
                            <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.187l3.71-3.955a.75.75 0 111.08 1.04l-4.24 4.52a.75.75 0 01-1.08 0l-4.24-4.52a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        <div x-show="open" @click.away="open = false" x-transition
                             class="absolute z-40 mt-2 w-56 rounded-md shadow-lg bg-white dark:bg-gray-800 ring-1 ring-black ring-opacity-5">
                            <div class="py-1">
                                <a href="{{ route('companies.fleet.index', $company) }}" class="flex items-center justify-between px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <span>Aircraft</span>
                                    <span class="ml-2 text-xs bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-400 px-2 py-0.5 rounded-full">{{ $company->aircraft->count() }}</span>
                                </a>
                                <a href="{{ route('aircraft-market.factory', $company) }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    Aircraft Market
                                </a>
                                <a href="{{ route('companies.seat-maps.index', $company) }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    Seat Maps
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Financials Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button type="button"
                                class="inline-flex items-center px-1 pt-1 text-sm font-medium {{ request()->routeIs('companies.financials.*') ? 'text-blue-600 dark:text-blue-400 border-b-2 border-blue-600 dark:border-blue-400' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' }}"
                                @click="open = !open" @keydown.escape.window="open = false">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Financials
                            <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.187l3.71-3.955a.75.75 0 111.08 1.04l-4.24 4.52a.75.75 0 01-1.08 0l-4.24-4.52a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        <div x-show="open" @click.away="open = false" x-transition
                             class="absolute z-40 mt-2 w-56 rounded-md shadow-lg bg-white dark:bg-gray-800 ring-1 ring-black ring-opacity-5">
                            <div class="py-1">
                                <a href="{{ route('companies.financials.weekly-summary', $company) }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    Weekly Summary
                                </a>
                                <a href="{{ route('companies.financials.bank-statement', $company) }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    Transactions
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Operations Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button type="button"
                                class="inline-flex items-center px-1 pt-1 text-sm font-medium {{ (request()->routeIs('companies.fuel.*') || request()->routeIs('companies.maintenance.*') || request()->routeIs('companies.crew.*')) ? 'text-blue-600 dark:text-blue-400 border-b-2 border-blue-600 dark:border-blue-400' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' }}"
                                @click="open = !open" @keydown.escape.window="open = false">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                            </svg>
                            Operations
                            <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.187l3.71-3.955a.75.75 0 111.08 1.04l-4.24 4.52a.75.75 0 01-1.08 0l-4.24-4.52a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        <div x-show="open" @click.away="open = false" x-transition
                             class="absolute z-40 mt-2 w-56 rounded-md shadow-lg bg-white dark:bg-gray-800 ring-1 ring-black ring-opacity-5">
                            <div class="py-1">
                                <a href="{{ route('companies.crew.index', $company) }}" class="flex items-center justify-between px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <span>Crew Management</span>
                                    <span class="ml-2 text-xs bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-400 px-2 py-0.5 rounded-full">{{ $company->crewMembers()->active()->count() }}</span>
                                </a>
                                <a href="{{ route('companies.fuel.index', $company) }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    Fuel Management
                                </a>
                                <a href="{{ route('companies.maintenance.index', $company) }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    Maintenance
                                </a>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('companies.fare-structures.index', $company) }}"
                       class="inline-flex items-center px-1 pt-1 text-sm font-medium {{ request()->routeIs('companies.fare-structures.*') ? 'text-blue-600 dark:text-blue-400 border-b-2 border-blue-600 dark:border-blue-400' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' }}">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6M7 7h10a2 2 0 012 2v9a2 2 0 01-2 2H7a2 2 0 01-2-2V9a2 2 0 012-2zm3-4h4a1 1 0 011 1v1H9V4a1 1 0 011-1z"></path>
                        </svg>
                        Fare Structures
                    </a>

                    <a href="{{ route('companies.alliances.index', $company) }}"
                       class="inline-flex items-center px-1 pt-1 text-sm font-medium {{ request()->routeIs('companies.alliances.*') ? 'text-blue-600 dark:text-blue-400 border-b-2 border-blue-600 dark:border-blue-400' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' }}">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        Alliances
                    </a>

                    <!-- Network Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button type="button"
                                class="inline-flex items-center px-1 pt-1 text-sm font-medium {{ (request()->routeIs('companies.routes.*') || request()->routeIs('companies.scheduled-flights.*') || request()->routeIs('companies.market-analysis.*')) ? 'text-blue-600 dark:text-blue-400 border-b-2 border-blue-600 dark:border-blue-400' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' }}"
                                @click="open = !open" @keydown.escape.window="open = false">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-1.447-.894L15 4m0 13V4m0 0L9 7"></path>
                            </svg>
                            Network
                            <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.187l3.71-3.955a.75.75 0 111.08 1.04l-4.24 4.52a.75.75 0 01-1.08 0l-4.24-4.52a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        <div x-show="open" @click.away="open = false" x-transition
                             class="absolute z-40 mt-2 w-56 rounded-md shadow-lg bg-white dark:bg-gray-800 ring-1 ring-black ring-opacity-5">
                            <div class="py-1">
                                <a href="{{ route('companies.routes.index', $company) }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    Routes
                                </a>
                                <a href="{{ route('companies.scheduled-flights.index', $company) }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    Scheduled Flights
                                </a>
                                <a href="{{ route('companies.market-analysis.index', $company) }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    Market Analysis
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div class="md:hidden" x-data="{ open: false }">
        <div class="px-4 pt-2 pb-3 space-y-1 sm:px-3">
            <a href="{{ route('companies.show', $company) }}"
               class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('companies.show') ? 'text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' }}">
                Dashboard
            </a>
            <a href="{{ route('companies.fleet.index', $company) }}"
               class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('companies.fleet.*') ? 'text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' }}">
                Fleet ({{ $company->aircraft->count() }})
            </a>
            <a href="{{ route('aircraft-market.factory', $company) }}"
               class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('aircraft-market.*') ? 'text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' }}">
                Aircraft Market
            </a>
            <a href="{{ route('companies.seat-maps.index', $company) }}"
               class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('companies.seat-maps.*') ? 'text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' }}">
                Seat Maps
            </a>
            <!-- Financials mobile dropdown: show as two separate links -->
            <a href="{{ route('companies.financials.weekly-summary', $company) }}"
               class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('companies.financials.weekly-summary') ? 'text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' }}">
                Financials: Weekly Summary
            </a>
            <a href="{{ route('companies.financials.bank-statement', $company) }}"
               class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('companies.financials.bank-statement') ? 'text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' }}">
                Financials: Transactions
            </a>
            <!-- Operations mobile dropdown: show as separate links -->
            <a href="{{ route('companies.crew.index', $company) }}"
               class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('companies.crew.*') ? 'text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' }}">
                Operations: Crew ({{ $company->crewMembers()->active()->count() }})
            </a>
            <a href="{{ route('companies.fuel.index', $company) }}"
               class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('companies.fuel.*') ? 'text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' }}">
                Operations: Fuel
            </a>
            <a href="{{ route('companies.maintenance.index', $company) }}"
               class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('companies.maintenance.*') ? 'text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' }}">
                Operations: Maintenance
            </a>
            <a href="{{ route('companies.fare-structures.index', $company) }}"
               class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('companies.fare-structures.*') ? 'text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' }}">
                Fare Structures
            </a>
            <a href="{{ route('companies.alliances.index', $company) }}"
               class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('companies.alliances.*') ? 'text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' }}">
                Alliances
            </a>
            <a href="{{ route('airports.index') }}"
               class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('airports.*') ? 'text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' }}">
                Airports
            </a>
            <a href="{{ route('companies.routes.index', $company) }}"
               class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('companies.routes.*') ? 'text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' }}">
                Routes ({{ $company->routes->count() }})
            </a>
            <a href="{{ route('companies.market-analysis.index', $company) }}"
               class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('companies.market-analysis.*') ? 'text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' }}">
                Market Analysis
            </a>
        </div>
    </div>
</nav>
