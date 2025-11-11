<x-app-layout>
    <x-company-nav :company="$company" />

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Create Fare Structure
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Set up pricing for a new route pair for {{ $company->name }}
                </p>
            </div>
            <a href="{{ route('companies.fare-structures.index', $company) }}" 
               class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                ← Back to Fare Structures
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if($templates->count() > 0)
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Quick Start with Template</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-4">
                        @foreach($templates as $template)
                            <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                                <h4 class="font-medium text-gray-900 dark:text-gray-100">{{ $template->template_name }}</h4>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $template->fareBuckets->count() }} fare buckets</p>
                                <div class="text-xs text-gray-400 dark:text-gray-500 mt-2">
                                    Codes: {{ $template->fareBuckets->pluck('bucket_code')->join(', ') }}
                                </div>
                                <form method="POST" action="{{ route('companies.fare-structures.copy-from-template', $company) }}" class="mt-3">
                                    @csrf
                                    <input type="hidden" name="template_id" value="{{ $template->id }}">
                                    <input type="hidden" name="route_type" value="multi_city">
                                    <div class="grid grid-cols-2 gap-2 mb-2">
                                        <x-airport-select
                                            name="origin_airport_id"
                                            label=""
                                            placeholder="Origin"
                                            :airports="$airports"
                                            :hubAirportId="$company->home_airport_id"
                                            showLabel="false"
                                            class="text-xs"
                                            required="true"
                                        />
                                        <x-airport-select
                                            name="destination_airport_id"
                                            label=""
                                            placeholder="Destination"
                                            :airports="$airports"
                                            :hubAirportId="$company->home_airport_id"
                                            showLabel="false"
                                            class="text-xs"
                                            required="true"
                                        />
                                    </div>
                                    <button type="submit" class="w-full text-xs bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">
                                        Use Template
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                    <div class="border-t border-gray-200 dark:border-gray-700 pt-4">
                        <p class="text-sm text-gray-600 dark:text-gray-400">Or create a new fare structure from scratch below</p>
                    </div>
                </div>
            </div>
            @endif

            <form method="POST" action="{{ route('companies.fare-structures.store', $company) }}" id="fareForm">
                @csrf
                
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-medium mb-4">Route Configuration</h3>
                        
                        <!-- Route Type Selection -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Route Type *</label>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <input type="radio" name="route_type" value="point_to_point" id="point_to_point" 
                                           {{ old('route_type', 'point_to_point') == 'point_to_point' ? 'checked' : '' }}
                                           class="mr-2">
                                    <label for="point_to_point" class="text-sm">Point to Point</label>
                                    <p class="text-xs text-gray-500 mt-1">Multiple origins to multiple destinations</p>
                                </div>
                                <div>
                                    <input type="radio" name="route_type" value="multi_city" id="multi_city"
                                           {{ old('route_type') == 'multi_city' ? 'checked' : '' }}
                                           class="mr-2">
                                    <label for="multi_city" class="text-sm">Multi-City</label>
                                    <p class="text-xs text-gray-500 mt-1">Complex routing with stopovers</p>
                                </div>
                                <div>
                                    <input type="radio" name="route_type" value="circular" id="circular"
                                           {{ old('route_type') == 'circular' ? 'checked' : '' }}
                                           class="mr-2">
                                    <label for="circular" class="text-sm">Circular</label>
                                    <p class="text-xs text-gray-500 mt-1">Round-trip routing</p>
                                </div>
                            </div>
                            @error('route_type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Airport Selection Section -->
                        <div id="airportSelection" class="space-y-6">
                            <div class="border-t pt-6">
                                <h4 class="text-md font-medium mb-4">Origin Airports</h4>
                                <div class="grid grid-cols-1 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Select Origin Airports</label>
                                        <select name="origin_airports[]" id="origin_airports" multiple
                                                class="block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                            @foreach($airports as $airport)
                                                <option value="{{ $airport->id }}"
                                                        {{ in_array($airport->id, old('origin_airports', [])) ? 'selected' : '' }}>
                                                    {{ $airport->iata_code }} - {{ $airport->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Select one or more origin airports for this fare structure.</p>
                                        @error('origin_airports')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="border-t pt-6">
                                <h4 class="text-md font-medium mb-4">Destination Airports</h4>
                                <div class="grid grid-cols-1 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Select Destination Airports</label>
                                        <select name="destination_airports[]" id="destination_airports" multiple
                                                class="block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                            @foreach($airports as $airport)
                                                <option value="{{ $airport->id }}"
                                                        {{ in_array($airport->id, old('destination_airports', [])) ? 'selected' : '' }}>
                                                    {{ $airport->iata_code }} - {{ $airport->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Select one or more destination airports for this fare structure.</p>
                                        @error('destination_airports')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="border-t pt-6">
                                <h4 class="text-md font-medium mb-4">Via Airports (Optional)</h4>
                                <div class="grid grid-cols-1 gap-4">
                                    <div class="flex items-center justify-between mb-2">
                                        <span></span>
                                        <div class="flex items-center">
                                            <input type="checkbox" id="allowsStopover" name="allows_stopovers" value="1"
                                                   {{ old('allows_stopovers') ? 'checked' : '' }}
                                                   class="mr-2 rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                                            <label for="allowsStopover" class="text-sm text-gray-700 dark:text-gray-300">Allow Stopovers</label>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Select Via Airports</label>
                                        <select name="via_airports[]" id="via_airports" multiple
                                                class="block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                            @foreach($airports as $airport)
                                                <option value="{{ $airport->id }}"
                                                        {{ in_array($airport->id, old('via_airports', [])) ? 'selected' : '' }}>
                                                    {{ $airport->iata_code }} - {{ $airport->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Select intermediate airports for connecting flights.</p>
                                        <div class="mt-2">
                                            <label for="max_stopovers" class="block text-xs text-gray-600 dark:text-gray-400">Max Stopovers (Optional)</label>
                                            <input type="number" name="max_stopovers" id="max_stopovers"
                                                   value="{{ old('max_stopovers') }}" min="1" max="5"
                                                   class="mt-1 w-20 border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                        </div>
                                        @error('via_airports')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Legacy Single Airport Configuration (Multi-City/Circular) -->
                        <div id="legacyAirportConfig" class="{{ old('route_type', 'point_to_point') != 'point_to_point' ? '' : 'hidden' }}">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <x-airport-select
                                        name="origin_airport_id"
                                        id="origin_airport_id"
                                        label="Origin Airport *"
                                        placeholder="Search origin airport..."
                                        :airports="$airports"
                                        :value="old('origin_airport_id')"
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
                                        label="Destination Airport *"
                                        placeholder="Search destination airport..."
                                        :airports="$airports"
                                        :value="old('destination_airport_id')"
                                        :hubAirportId="$company->home_airport_id"
                                        required="true"
                                    />
                                    @error('destination_airport_id')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <div id="routePreview" class="hidden p-3 bg-blue-50 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-lg">
                                <div class="text-sm font-medium text-blue-800 dark:text-blue-200">
                                    Route Preview: <span id="routeCode"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-medium mb-4">Basic Information</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Name (Optional)</label>
                                <input type="text" name="name" id="name"
                                       value="{{ old('name') }}"
                                       placeholder="e.g., Summer 2024 Pricing"
                                       class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex items-end">
                                <label class="flex items-center">
                                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Active (available for booking)</span>
                                </label>
                            </div>
                        </div>

                        <div class="mt-4">
                            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description (Optional)</label>
                            <textarea name="description" id="description" rows="2"
                                      placeholder="Brief description of this fare structure"
                                      class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('description') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium">Fare Buckets</h3>
                            <button type="button" id="addBucket" class="px-3 py-1 bg-green-600 text-white text-sm rounded hover:bg-green-700">
                                + Add Bucket
                            </button>
                        </div>

                        <div id="bucketsContainer">
                            @if(old('buckets'))
                                @foreach(old('buckets') as $index => $bucket)
                                    <div class="bucket-row border border-gray-200 dark:border-gray-700 rounded-lg p-4 mb-4">
                                        <div class="grid grid-cols-1 md:grid-cols-7 gap-4">
                                            <div>
                                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Bucket Code</label>
                                                <input type="text" name="buckets[{{ $index }}][bucket_code]" 
                                                       value="{{ $bucket['bucket_code'] }}"
                                                       maxlength="1" placeholder="Y" required
                                                       class="mt-1 block w-full text-center uppercase border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Seat Class</label>
                                                <select name="buckets[{{ $index }}][seat_class]" required
                                                        class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                                    <option value="economy" {{ $bucket['seat_class'] == 'economy' ? 'selected' : '' }}>Economy</option>
                                                    <option value="premium_economy" {{ $bucket['seat_class'] == 'premium_economy' ? 'selected' : '' }}>Premium Economy</option>
                                                    <option value="business" {{ $bucket['seat_class'] == 'business' ? 'selected' : '' }}>Business</option>
                                                    <option value="first" {{ $bucket['seat_class'] == 'first' ? 'selected' : '' }}>First</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Fare Type</label>
                                                <select name="buckets[{{ $index }}][fare_type]" required
                                                        class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                                    <option value="discounted" {{ $bucket['fare_type'] == 'discounted' ? 'selected' : '' }}>Discounted</option>
                                                    <option value="standard" {{ $bucket['fare_type'] == 'standard' ? 'selected' : '' }}>Standard</option>
                                                    <option value="flex" {{ $bucket['fare_type'] == 'flex' ? 'selected' : '' }}>Flexible</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Price (USD)</label>
                                                <input type="number" name="buckets[{{ $index }}][price_usd]" 
                                                       value="{{ $bucket['price_usd'] }}"
                                                       min="0.01" max="99999.99" step="0.01" placeholder="299.00" required
                                                       class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Availability</label>
                                                <input type="number" name="buckets[{{ $index }}][availability]" 
                                                       value="{{ $bucket['availability'] }}"
                                                       min="1" max="999" placeholder="50" required
                                                       class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Priority</label>
                                                <input type="number" name="buckets[{{ $index }}][priority]" 
                                                       value="{{ $bucket['priority'] }}"
                                                       min="1" max="99" placeholder="1" required
                                                       class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                            </div>
                                            <div class="flex items-end">
                                                <button type="button" class="remove-bucket px-2 py-1 bg-red-600 text-white text-xs rounded hover:bg-red-700">
                                                    Remove
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>

                        <div id="noBucketsMessage" class="text-center py-8 text-gray-500 dark:text-gray-400 {{ old('buckets') ? 'hidden' : '' }}">
                            <p>No fare buckets added yet. Click "Add Bucket" to get started.</p>
                        </div>

                        <div class="mt-4 p-4 bg-blue-50 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-lg">
                            <h4 class="text-sm font-medium text-blue-800 dark:text-blue-200 mb-2">Standard Fare Bucket Codes</h4>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-2 text-xs text-blue-700 dark:text-blue-300">
                                <div><strong>F:</strong> First Class Full</div>
                                <div><strong>A:</strong> First Class Disc</div>
                                <div><strong>J:</strong> Business Full</div>
                                <div><strong>C:</strong> Business Standard</div>
                                <div><strong>D:</strong> Business Disc</div>
                                <div><strong>W:</strong> Premium Econ Full</div>
                                <div><strong>Y:</strong> Economy Full/Flex</div>
                                <div><strong>B:</strong> Economy Standard</div>
                                <div><strong>M:</strong> Economy Disc</div>
                                <div><strong>H:</strong> Economy Deep Disc</div>
                                <div><strong>Q:</strong> Economy Super Saver</div>
                                <div><strong>L:</strong> Economy Lowest</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end space-x-3">
                    <a href="{{ route('companies.fare-structures.index', $company) }}" 
                       class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                        Cancel
                    </a>
                    <button type="submit" id="submitButton" disabled
                            class="px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed">
                        Create Fare Structure
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let bucketIndex = {{ old('buckets') ? count(old('buckets')) : 0 }};

        // Initialize multi-select functionality
        function initializeMultiSelect(selectElement, placeholder) {
            // Create a wrapper for the custom multi-select
            const wrapper = document.createElement('div');
            wrapper.className = 'relative';
            selectElement.parentNode.insertBefore(wrapper, selectElement);
            wrapper.appendChild(selectElement);

            // Hide original select
            selectElement.style.display = 'none';

            // Create custom display
            const display = document.createElement('div');
            display.className = 'min-h-[2.5rem] w-full border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 cursor-pointer flex flex-wrap items-center gap-1';
            display.innerHTML = '<span class="text-gray-500 dark:text-gray-400">' + placeholder + '</span>';

            // Create dropdown container
            const dropdown = document.createElement('div');
            dropdown.className = 'absolute z-10 w-full mt-1 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-md shadow-lg max-h-60 overflow-y-auto hidden';

            wrapper.appendChild(display);
            wrapper.appendChild(dropdown);

            // Populate dropdown options
            Array.from(selectElement.options).forEach(option => {
                if (option.value) {
                    const optionDiv = document.createElement('div');
                    optionDiv.className = 'px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 cursor-pointer text-gray-900 dark:text-gray-100';
                    optionDiv.textContent = option.textContent;
                    optionDiv.dataset.value = option.value;
                    optionDiv.dataset.selected = option.selected;

                    if (option.selected) {
                        optionDiv.classList.add('bg-blue-100', 'dark:bg-blue-900', 'text-blue-900', 'dark:text-blue-100');
                        addSelectedTag(display, option.textContent, option.value, wrapper, selectElement, dropdown);
                    }

                    optionDiv.addEventListener('click', function() {
                        option.selected = !option.selected;
                        this.dataset.selected = option.selected;

                        if (option.selected) {
                            this.classList.add('bg-blue-100', 'dark:bg-blue-900', 'text-blue-900', 'dark:text-blue-100');
                            addSelectedTag(display, option.textContent, option.value, wrapper, selectElement, dropdown);
                        } else {
                            this.classList.remove('bg-blue-100', 'dark:bg-blue-900', 'text-blue-900', 'dark:text-blue-100');
                            removeSelectedTag(display, option.value);
                        }

                        updateDisplayText(display, placeholder);
                    });

                    dropdown.appendChild(optionDiv);
                }
            });

            // Toggle dropdown
            display.addEventListener('click', function(e) {
                if (!e.target.closest('.selected-tag')) {
                    dropdown.classList.toggle('hidden');
                }
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!wrapper.contains(e.target)) {
                    dropdown.classList.add('hidden');
                }
            });

            updateDisplayText(display, placeholder);
        }

        function addSelectedTag(display, text, value, wrapper, selectElement, dropdown) {
            const tag = document.createElement('span');
            tag.className = 'selected-tag inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 dark:bg-blue-900 text-blue-900 dark:text-blue-100';
            tag.innerHTML = `
                <span>${text}</span>
                <button type="button" class="ml-1 text-blue-600 dark:text-blue-300 hover:text-blue-800 dark:hover:text-blue-100">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            `;

            tag.querySelector('button').addEventListener('click', function(e) {
                e.stopPropagation();
                const option = selectElement.querySelector(`option[value="${value}"]`);
                if (option) option.selected = false;
                const optionDiv = dropdown.querySelector(`[data-value="${value}"]`);
                if (optionDiv) {
                    optionDiv.classList.remove('bg-blue-100', 'dark:bg-blue-900', 'text-blue-900', 'dark:text-blue-100');
                    optionDiv.dataset.selected = 'false';
                }
                tag.remove();
                updateDisplayText(display, display.dataset.placeholder || 'Select options...');
            });

            // Insert tag before placeholder or at end
            const placeholderSpan = display.querySelector('.text-gray-500, .text-gray-400');
            if (placeholderSpan) {
                display.insertBefore(tag, placeholderSpan);
            } else {
                display.appendChild(tag);
            }

            updateDisplayText(display, display.dataset.placeholder || 'Select options...');
        }

        function removeSelectedTag(display, value) {
            const tag = display.querySelector(`[data-value="${value}"]`);
            if (tag) tag.remove();
        }

        function updateDisplayText(display, placeholder) {
            const tags = display.querySelectorAll('.selected-tag');
            const placeholderSpan = display.querySelector('.text-gray-500, .text-gray-400');

            if (tags.length === 0) {
                if (!placeholderSpan) {
                    const span = document.createElement('span');
                    span.className = 'text-gray-500 dark:text-gray-400';
                    span.textContent = placeholder;
                    display.appendChild(span);
                }
            } else {
                if (placeholderSpan) {
                    placeholderSpan.remove();
                }
            }
        }

        function updateSubmitButton() {
            const bucketsContainer = document.getElementById('bucketsContainer');
            const submitButton = document.getElementById('submitButton');
            const noBucketsMessage = document.getElementById('noBucketsMessage');
            const hasBuckets = bucketsContainer.children.length > 0;

            submitButton.disabled = !hasBuckets;
            noBucketsMessage.classList.toggle('hidden', hasBuckets);
        }

        // Initialize multi-selects when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            initializeMultiSelect(document.getElementById('origin_airports'), 'Select origin airports...');
            initializeMultiSelect(document.getElementById('destination_airports'), 'Select destination airports...');
            initializeMultiSelect(document.getElementById('via_airports'), 'Select via airports...');
        });

        document.getElementById('addBucket').addEventListener('click', function() {
            const container = document.getElementById('bucketsContainer');
            const bucketHtml = `
                <div class="bucket-row border border-gray-200 dark:border-gray-700 rounded-lg p-4 mb-4">
                    <div class="grid grid-cols-1 md:grid-cols-7 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Bucket Code</label>
                            <input type="text" name="buckets[${bucketIndex}][bucket_code]" 
                                   maxlength="1" placeholder="Y" required
                                   class="mt-1 block w-full text-center uppercase border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Seat Class</label>
                            <select name="buckets[${bucketIndex}][seat_class]" required
                                    class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="economy">Economy</option>
                                <option value="premium_economy">Premium Economy</option>
                                <option value="business">Business</option>
                                <option value="first">First</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Fare Type</label>
                            <select name="buckets[${bucketIndex}][fare_type]" required
                                    class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="discounted">Discounted</option>
                                <option value="standard">Standard</option>
                                <option value="flex">Flexible</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Price (USD)</label>
                            <input type="number" name="buckets[${bucketIndex}][price_usd]" 
                                   min="0.01" max="99999.99" step="0.01" placeholder="299.00" required
                                   class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Availability</label>
                            <input type="number" name="buckets[${bucketIndex}][availability]" 
                                   min="1" max="999" placeholder="50" required
                                   class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Priority</label>
                            <input type="number" name="buckets[${bucketIndex}][priority]" 
                                   min="1" max="99" placeholder="1" required
                                   class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div class="flex items-end">
                            <button type="button" class="remove-bucket px-2 py-1 bg-red-600 text-white text-xs rounded hover:bg-red-700">
                                Remove
                            </button>
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', bucketHtml);
            bucketIndex++;
            updateSubmitButton();
        });

        // Auto-uppercase bucket codes
        document.addEventListener('input', function(e) {
            if (e.target.name && e.target.name.includes('[bucket_code]')) {
                e.target.value = e.target.value.toUpperCase();
            }
        });

        // Initial checks
        updateSubmitButton();
    </script>
</x-app-layout>