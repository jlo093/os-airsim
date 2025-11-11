<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Flight Search
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Search for flights across all airlines
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('flight-search.search') }}" class="space-y-6">
                        @csrf
                        
                        <!-- Route Selection -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-airport-select 
                                    name="origin_airport_id"
                                    id="origin_airport_id"
                                    label="From"
                                    placeholder="Search departure airport..."
                                    :airports="$airports"
                                    :value="old('origin_airport_id')"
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
                                    label="To"
                                    placeholder="Search destination airport..."
                                    :airports="$airports"
                                    :value="old('destination_airport_id')"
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

                        <!-- Flight Details -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label for="flight_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Departure Date
                                </label>
                                <input type="date" name="flight_date" id="flight_date" required
                                       value="{{ old('flight_date', date('Y-m-d')) }}"
                                       min="{{ date('Y-m-d') }}"
                                       class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                @error('flight_date')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="seat_class" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Class of Service
                                </label>
                                <select name="seat_class" id="seat_class" required
                                        class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                    <option value="economy" {{ old('seat_class', 'economy') == 'economy' ? 'selected' : '' }}>Economy</option>
                                    <option value="premium_economy" {{ old('seat_class') == 'premium_economy' ? 'selected' : '' }}>Premium Economy</option>
                                    <option value="business" {{ old('seat_class') == 'business' ? 'selected' : '' }}>Business</option>
                                    <option value="first" {{ old('seat_class') == 'first' ? 'selected' : '' }}>First</option>
                                </select>
                                @error('seat_class')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="passengers" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Passengers
                                </label>
                                <select name="passengers" id="passengers" required
                                        class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                    @for($i = 1; $i <= 9; $i++)
                                        <option value="{{ $i }}" {{ old('passengers', 1) == $i ? 'selected' : '' }}>
                                            {{ $i }} {{ $i == 1 ? 'passenger' : 'passengers' }}
                                        </option>
                                    @endfor
                                </select>
                                @error('passengers')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Search Button -->
                        <div class="flex justify-center">
                            <button type="submit" 
                                    class="px-8 py-3 bg-blue-600 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                <svg class="inline w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                Search Flights
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Popular Routes -->
            <div class="mt-8 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Popular Routes</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div class="p-4 border border-gray-200 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer" onclick="setRoute('AMS', 'LHR')">
                            <div class="font-medium text-gray-900 dark:text-gray-100">Amsterdam → London</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">AMS - LHR</div>
                        </div>
                        <div class="p-4 border border-gray-200 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer" onclick="setRoute('JFK', 'LAX')">
                            <div class="font-medium text-gray-900 dark:text-gray-100">New York → Los Angeles</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">JFK - LAX</div>
                        </div>
                        <div class="p-4 border border-gray-200 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer" onclick="setRoute('CDG', 'FRA')">
                            <div class="font-medium text-gray-900 dark:text-gray-100">Paris → Frankfurt</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">CDG - FRA</div>
                        </div>
                        <div class="p-4 border border-gray-200 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer" onclick="setRoute('LHR', 'DXB')">
                            <div class="font-medium text-gray-900 dark:text-gray-100">London → Dubai</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">LHR - DXB</div>
                        </div>
                        <div class="p-4 border border-gray-200 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer" onclick="setRoute('NRT', 'SIN')">
                            <div class="font-medium text-gray-900 dark:text-gray-100">Tokyo → Singapore</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">NRT - SIN</div>
                        </div>
                        <div class="p-4 border border-gray-200 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer" onclick="setRoute('SYD', 'MEL')">
                            <div class="font-medium text-gray-900 dark:text-gray-100">Sydney → Melbourne</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">SYD - MEL</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function updateRoutePreview() {
            const originSelect = document.getElementById('origin_airport_id');
            const destSelect = document.getElementById('destination_airport_id');
            const preview = document.getElementById('routePreview');
            
            if (originSelect.value && destSelect.value) {
                const originOption = originSelect.options[originSelect.selectedIndex];
                const destOption = destSelect.options[destSelect.selectedIndex];
                
                const originText = originOption.text;
                const destText = destOption.text;
                
                const originCode = originText.split(' - ')[0];
                const destCode = destText.split(' - ')[0];
                
                const originName = originText.split(' - ')[1].split(' (')[0];
                const destName = destText.split(' - ')[1].split(' (')[0];
                
                document.getElementById('originCode').textContent = originCode;
                document.getElementById('destCode').textContent = destCode;
                document.getElementById('originName').textContent = originName;
                document.getElementById('destName').textContent = destName;
                
                preview.classList.remove('hidden');
            } else {
                preview.classList.add('hidden');
            }
        }

        function setRoute(originCode, destCode) {
            const originSelect = document.getElementById('origin_airport_id');
            const destSelect = document.getElementById('destination_airport_id');
            
            // Find and select airports by IATA code
            for (let option of originSelect.options) {
                if (option.text.startsWith(originCode + ' -')) {
                    originSelect.value = option.value;
                    break;
                }
            }
            
            for (let option of destSelect.options) {
                if (option.text.startsWith(destCode + ' -')) {
                    destSelect.value = option.value;
                    break;
                }
            }
            
            updateRoutePreview();
        }

        // Event listeners
        document.getElementById('origin_airport_id').addEventListener('change', updateRoutePreview);
        document.getElementById('destination_airport_id').addEventListener('change', updateRoutePreview);

        // Initial preview update
        updateRoutePreview();
    </script>
</x-app-layout>