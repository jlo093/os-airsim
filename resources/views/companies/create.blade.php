<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Incorporate New Airline Company') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="mb-6">
                        <div class="bg-blue-50 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-lg p-4">
                            <p class="text-sm text-blue-800 dark:text-blue-200">
                                <strong>Your Current Balance:</strong> ${{ number_format(auth()->user()->balance, 2) }}
                            </p>
                            <p class="text-xs text-blue-600 dark:text-blue-300 mt-1">
                                Minimum capital requirement: $5,000,000.00
                            </p>
                        </div>
                    </div>

                    <div class="mb-6">
                        <div class="bg-amber-50 dark:bg-amber-900 border border-amber-200 dark:border-amber-700 rounded-lg p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-amber-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-amber-800 dark:text-amber-200">
                                        Important: IATA Code is Permanent
                                    </h3>
                                    <div class="mt-2 text-sm text-amber-700 dark:text-amber-300">
                                        <p>Once you set your airline's IATA code during registration, it <strong>cannot be changed</strong>. Choose carefully as this will be your airline's permanent identifier in the game.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('companies.store') }}" class="space-y-6">
                        @csrf

                        <!-- Company Name -->
                        <div>
                            <x-input-label for="name" :value="__('Airline/Company Name')" />
                            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="organization" />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- IATA Code -->
                        <div>
                            <x-input-label for="iata_code" :value="__('IATA Code')" />
                            <x-text-input id="iata_code" class="block mt-1 w-full uppercase" type="text" name="iata_code" :value="old('iata_code')" required maxlength="2" pattern="[A-Za-z]{2}" placeholder="AA" />
                            <div class="mt-1 text-sm text-gray-500 dark:text-gray-400 space-y-1">
                                <p>Two-letter airline code (e.g., DL, UA, BA). Must be unique and cannot be changed later.</p>
                                <p class="text-xs">• Must be exactly 2 uppercase letters (A-Z)</p>
                                <p class="text-xs">• Cannot be XX, YY, ZZ, or other reserved codes</p>
                                <p class="text-xs">• Must be unique across all airlines in the game</p>
                            </div>
                            @if(count($suggestedIataCodes) > 0)
                                <div class="mt-2">
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Suggested codes:</p>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($suggestedIataCodes as $code)
                                            <button type="button" class="suggested-code text-xs bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-2 py-1 rounded hover:bg-blue-200 dark:hover:bg-blue-800 transition-colors" data-code="{{ $code }}">
                                                {{ $code }}
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                            <x-input-error :messages="$errors->get('iata_code')" class="mt-2" />
                        </div>

                        <!-- Home Airport -->
                        <div>
                            <x-airport-select 
                                name="home_airport_id"
                                id="home_airport_id"
                                label="Home Airport"
                                placeholder="Search for home airport..."
                                :airports="$airports"
                                :value="old('home_airport_id')"
                                required="true"
                            />
                            <x-input-error :messages="$errors->get('home_airport_id')" class="mt-2" />
                        </div>

                        <!-- Starting Capital -->
                        <div>
                            <x-input-label for="capital" :value="__('Starting Capital')" />
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">$</span>
                                </div>
                                <x-text-input id="capital" class="block w-full pl-7" type="number" name="capital" :value="old('capital', 5000000)" required min="5000000" :max="auth()->user()->balance" step="1000" />
                            </div>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                Minimum: $5,000,000 | Maximum: ${{ number_format(auth()->user()->balance, 2) }}
                            </p>
                            <x-input-error :messages="$errors->get('capital')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 dark:bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-400 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 mr-4">
                                {{ __('Cancel') }}
                            </a>
                            
                            <x-primary-button>
                                {{ __('Incorporate Company') }}
                            </x-primary-button>
                        </div>
                    </form>

                    <script>
                        document.getElementById('iata_code').addEventListener('input', function(e) {
                            // Convert to uppercase and remove non-letters
                            let value = e.target.value.replace(/[^A-Za-z]/g, '').toUpperCase();
                            e.target.value = value;
                            
                            // Limit to 2 characters
                            if (value.length > 2) {
                                e.target.value = value.substring(0, 2);
                            }
                        });

                        document.getElementById('iata_code').addEventListener('keypress', function(e) {
                            // Only allow letters
                            if (!/[A-Za-z]/.test(e.key)) {
                                e.preventDefault();
                            }
                        });

                        // Handle suggested code clicks
                        document.querySelectorAll('.suggested-code').forEach(button => {
                            button.addEventListener('click', function() {
                                document.getElementById('iata_code').value = this.dataset.code;
                                document.getElementById('iata_code').focus();
                            });
                        });

                        // Real-time IATA code suggestions based on company name
                        document.getElementById('name').addEventListener('input', function(e) {
                            const companyName = e.target.value.trim();
                            if (companyName.length >= 2) {
                                // Generate simple suggestions based on company name
                                const suggestions = generateSuggestions(companyName);
                                updateSuggestions(suggestions);
                            }
                        });

                        function generateSuggestions(companyName) {
                            const words = companyName.toUpperCase().split(' ');
                            const suggestions = [];
                            
                            // First letter of each word
                            if (words.length >= 2) {
                                suggestions.push(words[0].charAt(0) + words[1].charAt(0));
                            }
                            
                            // First two letters of first word
                            if (words[0].length >= 2) {
                                suggestions.push(words[0].substring(0, 2));
                            }
                            
                            // First letter of first word + first letter of last word
                            if (words.length >= 2) {
                                suggestions.push(words[0].charAt(0) + words[words.length - 1].charAt(0));
                            }
                            
                            // Filter out invalid patterns
                            return suggestions.filter(code => {
                                if (!/^[A-Z]{2}$/.test(code)) return false;
                                const invalidCodes = ['XX', 'YY', 'ZZ', 'AA', 'BB', 'CC', 'DD', 'EE', 'FF', 'GG', 'HH', 'II', 'JJ', 'KK', 'LL', 'MM', 'NN', 'OO', 'PP', 'QQ', 'RR', 'SS', 'TT', 'UU', 'VV', 'WW'];
                                return !invalidCodes.includes(code);
                            }).slice(0, 3);
                        }

                        function updateSuggestions(suggestions) {
                            const container = document.querySelector('.suggested-code').parentNode;
                            if (suggestions.length > 0) {
                                container.innerHTML = suggestions.map(code => 
                                    `<button type="button" class="suggested-code text-xs bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-2 py-1 rounded hover:bg-blue-200 dark:hover:bg-blue-800 transition-colors" data-code="${code}">${code}</button>`
                                ).join('');
                                
                                // Reattach event listeners
                                document.querySelectorAll('.suggested-code').forEach(button => {
                                    button.addEventListener('click', function() {
                                        document.getElementById('iata_code').value = this.dataset.code;
                                        document.getElementById('iata_code').focus();
                                    });
                                });
                            }
                        }
                    </script>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>