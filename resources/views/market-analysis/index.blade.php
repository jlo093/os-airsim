<x-app-layout>
    <x-company-nav :company="$company" />

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Market Analysis - {{ $company->name }}
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Analyze route-pairs for viable aircraft, competitors, and market opportunities
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('companies.market-analysis.analyze', $company) }}" class="space-y-6">
                        @csrf
                        
                        <!-- Route Selection -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-airport-select 
                                    name="origin_airport_id"
                                    id="origin_airport_id"
                                    label="Origin Airport"
                                    placeholder="Type at least 3 characters to search..."
                                    :airports="$airports"
                                    :value="old('origin_airport_id', $origin?->id)"
                                    :hubAirportId="$company->home_airport_id"
                                    required="true"
                                />
                                @error('origin_airport_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <x-airport-select 
                                    name="destination_airport_id"
                                    id="destination_airport_id"
                                    label="Destination Airport"
                                    placeholder="Type at least 3 characters to search..."
                                    :airports="$airports"
                                    :value="old('destination_airport_id', $destination?->id)"
                                    :hubAirportId="$company->home_airport_id"
                                    required="true"
                                />
                                @error('destination_airport_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Route Preview -->
                        <div id="routePreview" class="hidden p-4 bg-blue-50 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-lg">
                            <div class="flex items-center justify-center">
                                <span id="originCode" class="font-mono text-lg font-semibold text-blue-800 dark:text-blue-200"></span>
                                <svg class="mx-4 w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                                <span id="destCode" class="font-mono text-lg font-semibold text-blue-800 dark:text-blue-200"></span>
                            </div>
                            <div class="text-center text-sm text-blue-600 dark:text-blue-400 mt-2">
                                <span id="originName"></span> → <span id="destName"></span>
                            </div>
                        </div>

                        <!-- Analyze Button -->
                        <div class="flex justify-center">
                            <button type="submit" 
                                    class="px-8 py-3 bg-blue-600 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                <svg class="inline w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                                Analyze Route
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function updateRoutePreview() {
            const originInput = document.getElementById('origin_airport_id');
            const destInput = document.getElementById('destination_airport_id');
            const preview = document.getElementById('routePreview');
            
            if (originInput && destInput && originInput.value && destInput.value) {
                // Get the Alpine.js data from the airport select components
                // We'll use a simpler approach - watch for the search input changes
                const originSearchInput = document.getElementById('origin_airport_id_search');
                const destSearchInput = document.getElementById('destination_airport_id_search');
                
                if (originSearchInput && destSearchInput && originSearchInput.value && destSearchInput.value) {
                    // Extract airport codes from the search input values (format: "IATA - Name")
                    const originParts = originSearchInput.value.split(' - ');
                    const destParts = destSearchInput.value.split(' - ');
                    
                    if (originParts.length >= 2 && destParts.length >= 2) {
                        const originCode = originParts[0];
                        const destCode = destParts[0];
                        const originName = originParts[1].split(' (')[0];
                        const destName = destParts[1].split(' (')[0];
                        
                        document.getElementById('originCode').textContent = originCode;
                        document.getElementById('destCode').textContent = destCode;
                        document.getElementById('originName').textContent = originName;
                        document.getElementById('destName').textContent = destName;
                        
                        preview.classList.remove('hidden');
                        return;
                    }
                }
            }
            
            preview.classList.add('hidden');
        }

        // Event listeners - listen for changes on the hidden inputs
        document.addEventListener('DOMContentLoaded', function() {
            const originInput = document.getElementById('origin_airport_id');
            const destInput = document.getElementById('destination_airport_id');
            
            if (originInput) {
                originInput.addEventListener('change', updateRoutePreview);
            }
            
            if (destInput) {
                destInput.addEventListener('change', updateRoutePreview);
            }
            
            // Also watch for changes in the search inputs (Alpine.js updates these)
            const originSearchInput = document.getElementById('origin_airport_id_search');
            const destSearchInput = document.getElementById('destination_airport_id_search');
            
            if (originSearchInput) {
                originSearchInput.addEventListener('input', function() {
                    setTimeout(updateRoutePreview, 100);
                });
            }
            
            if (destSearchInput) {
                destSearchInput.addEventListener('input', function() {
                    setTimeout(updateRoutePreview, 100);
                });
            }
            
            // Initial preview update after a delay to allow Alpine.js to initialize
            setTimeout(updateRoutePreview, 1000);
        });
    </script>
</x-app-layout>

