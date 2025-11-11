<x-app-layout>
    <x-company-nav :company="$company" />

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Create Route - Step 1 of 3
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Select origin and destination airports
                </p>
            </div>
            <a href="{{ route('companies.routes.index', $company) }}" 
               class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                ← Back to Routes
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <!-- Progress Bar -->
            <div class="mb-8">
                <div class="flex items-center">
                    <div class="flex items-center text-blue-600 dark:text-blue-400">
                        <span class="flex items-center justify-center w-8 h-8 border-2 border-blue-600 dark:border-blue-400 rounded-full bg-blue-600 dark:bg-blue-400 text-white text-sm font-medium">
                            1
                        </span>
                        <span class="ml-2 text-sm font-medium">Airports</span>
                    </div>
                    <div class="flex-1 mx-4 h-0.5 bg-gray-200 dark:bg-gray-700"></div>
                    <div class="flex items-center text-gray-400 dark:text-gray-600">
                        <span class="flex items-center justify-center w-8 h-8 border-2 border-gray-300 dark:border-gray-600 rounded-full text-sm font-medium">
                            2
                        </span>
                        <span class="ml-2 text-sm font-medium">Flight Details</span>
                    </div>
                    <div class="flex-1 mx-4 h-0.5 bg-gray-200 dark:bg-gray-700"></div>
                    <div class="flex items-center text-gray-400 dark:text-gray-600">
                        <span class="flex items-center justify-center w-8 h-8 border-2 border-gray-300 dark:border-gray-600 rounded-full text-sm font-medium">
                            3
                        </span>
                        <span class="ml-2 text-sm font-medium">Aircraft & Schedule</span>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('companies.routes.store.step1', $company) }}">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Origin Airport -->
                            <div>
                                <x-airport-select
                                    name="origin_airport_id"
                                    id="origin_airport_id"
                                    label="Origin Airport"
                                    placeholder="Search origin airport..."
                                    :airports="$airports"
                                    :value="old('origin_airport_id', $routeData['origin_airport_id'] ?? '')"
                                    :hubAirportId="$company->home_airport_id"
                                    required="true"
                                />
                                <x-input-error :messages="$errors->get('origin_airport_id')" class="mt-2" />
                            </div>

                            <!-- Destination Airport -->
                            <div>
                                <x-airport-select
                                    name="destination_airport_id"
                                    id="destination_airport_id"
                                    label="Destination Airport"
                                    placeholder="Search destination airport..."
                                    :airports="$airports"
                                    :value="old('destination_airport_id', $routeData['destination_airport_id'] ?? '')"
                                    :hubAirportId="$company->home_airport_id"
                                    required="true"
                                />
                                <x-input-error :messages="$errors->get('destination_airport_id')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <x-primary-button>
                                {{ __('Next: Flight Details') }} →
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Prevent selecting same airport for origin and destination
        document.getElementById('origin_airport_id').addEventListener('change', function() {
            updateAvailableOptions();
        });
        
        document.getElementById('destination_airport_id').addEventListener('change', function() {
            updateAvailableOptions();
        });
        
        function updateAvailableOptions() {
            const originSelect = document.getElementById('origin_airport_id');
            const destinationSelect = document.getElementById('destination_airport_id');
            const originValue = originSelect.value;
            const destinationValue = destinationSelect.value;
            
            // Reset all options to enabled
            Array.from(originSelect.options).forEach(option => {
                option.disabled = false;
                option.style.color = '';
            });
            Array.from(destinationSelect.options).forEach(option => {
                option.disabled = false;
                option.style.color = '';
            });
            
            // Disable matching options
            if (originValue) {
                Array.from(destinationSelect.options).forEach(option => {
                    if (option.value === originValue && option.value !== '') {
                        option.disabled = true;
                        option.style.color = '#9CA3AF';
                    }
                });
            }
            
            if (destinationValue) {
                Array.from(originSelect.options).forEach(option => {
                    if (option.value === destinationValue && option.value !== '') {
                        option.disabled = true;
                        option.style.color = '#9CA3AF';
                    }
                });
            }
        }
        
        // Initialize on page load
        updateAvailableOptions();
    </script>
</x-app-layout>