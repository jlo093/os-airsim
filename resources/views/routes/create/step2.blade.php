<x-app-layout>
    <x-company-nav :company="$company" />

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Create Route - Step 2 of 3
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Define flight number for {{ $originAirport->iata_code }} → {{ $destinationAirport->iata_code }}
                </p>
            </div>
            <a href="{{ route('companies.routes.create.step1', $company) }}" 
               class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                ← Previous Step
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <!-- Progress Bar -->
            <div class="mb-8">
                <div class="flex items-center">
                    <div class="flex items-center text-green-600 dark:text-green-400">
                        <span class="flex items-center justify-center w-8 h-8 border-2 border-green-600 dark:border-green-400 rounded-full bg-green-600 dark:bg-green-400 text-white text-sm font-medium">
                            ✓
                        </span>
                        <span class="ml-2 text-sm font-medium">Airports</span>
                    </div>
                    <div class="flex-1 mx-4 h-0.5 bg-blue-600 dark:bg-blue-400"></div>
                    <div class="flex items-center text-blue-600 dark:text-blue-400">
                        <span class="flex items-center justify-center w-8 h-8 border-2 border-blue-600 dark:border-blue-400 rounded-full bg-blue-600 dark:bg-blue-400 text-white text-sm font-medium">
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

            <!-- Route Summary -->
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4 mb-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-blue-800 dark:text-blue-200">Route Selected</h3>
                        <div class="mt-1 text-sm text-blue-700 dark:text-blue-300">
                            <strong>{{ $originAirport->name }}</strong> ({{ $originAirport->iata_code }}) 
                            → 
                            <strong>{{ $destinationAirport->name }}</strong> ({{ $destinationAirport->iata_code }})
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('companies.routes.store.step2', $company) }}">
                        @csrf

                        <div class="max-w-md">
                            <div>
                                <x-input-label for="flight_number" :value="__('Flight Number')" />
                                <div class="mt-1 relative">
                                    <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500 dark:text-gray-400 text-sm font-medium">
                                        {{ $company->iata_code ?? substr($company->name, 0, 2) }}
                                    </span>
                                    <x-text-input 
                                        id="flight_number" 
                                        name="flight_number" 
                                        type="number" 
                                        min="1" 
                                        max="9999"
                                        :value="old('flight_number', $routeData['flight_number'] ?? '')" 
                                        required 
                                        class="pl-12"
                                        placeholder="e.g., 123" />
                                </div>
                                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                                    Enter a number between 1 and 9999. Must be unique within your company.
                                </p>
                                <x-input-error :messages="$errors->get('flight_number')" class="mt-2" />
                            </div>

                            @if(count($existingFlightNumbers) > 0)
                                <div class="mt-4 p-3 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-md">
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm text-yellow-800 dark:text-yellow-200">
                                                <strong>Existing flight numbers:</strong> {{ implode(', ', $existingFlightNumbers) }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="flex items-center justify-between mt-6">
                            <a href="{{ route('companies.routes.create.step1', $company) }}" 
                               class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                ← Previous
                            </a>
                            <x-primary-button>
                                {{ __('Next: Aircraft & Schedule') }} →
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Live validation for flight number
        document.getElementById('flight_number').addEventListener('input', function() {
            const value = parseInt(this.value);
            const existingNumbers = @json($existingFlightNumbers);
            
            // Remove any previous validation styling
            this.classList.remove('border-red-300', 'border-green-300');
            
            if (value && value >= 1 && value <= 9999) {
                if (existingNumbers.includes(value)) {
                    this.classList.add('border-red-300');
                } else {
                    this.classList.add('border-green-300');
                }
            }
        });
    </script>
</x-app-layout>