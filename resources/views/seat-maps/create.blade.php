<x-app-layout>
    <x-company-nav :company="$company" />

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Create Seat Map - {{ $aircraftBaseType->full_name }}
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Design a seat configuration for {{ $aircraftBaseType->full_name }} (Base capacity: {{ number_format($aircraftBaseType->passenger_capacity) }} economy seats)
                </p>
            </div>
            <a href="{{ route('companies.aircraft-base-types.seat-maps.index', [$company, $aircraftBaseType]) }}" 
               class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                ← Back to Seat Maps
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('companies.aircraft-base-types.seat-maps.store', [$company, $aircraftBaseType]) }}">
                @csrf
                
                @if ($errors->any())
                    <div class="bg-red-50 dark:bg-red-900 border border-red-200 dark:border-red-700 rounded-lg p-4 mb-6">
                        <div class="font-medium text-red-700 dark:text-red-200">Please fix the following errors:</div>
                        <ul class="mt-2 list-disc list-inside text-red-600 dark:text-red-300">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-medium mb-4">Basic Information</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Seat Map Name</label>
                                <input type="text" name="name" id="name" required
                                       value="{{ old('name') }}"
                                       placeholder="e.g., All Economy High-Density"
                                       class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="flex items-center">
                                    <input type="checkbox" name="is_default" value="1" {{ old('is_default') ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Set as default for this aircraft type</span>
                                </label>
                            </div>
                        </div>

                        <div class="mt-4">
                            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description (Optional)</label>
                            <textarea name="description" id="description" rows="2"
                                      placeholder="Brief description of this seat configuration"
                                      class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('description') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium">Seat Configuration</h3>
                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                <div class="text-right">
                                    <span id="totalSeats">0</span> seats •
                                    <span id="spaceUsed">0.0</span> / {{ $aircraftBaseType->passenger_capacity }} space units •
                                    Total Cost: $<span id="totalCost">0.00</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                                    <div id="spaceBar" class="bg-blue-600 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
                                </div>
                            </div>
                        </div>

                        @foreach($seatTypes as $class => $types)
                            <div class="mb-6">
                                <h4 class="text-md font-medium mb-3 flex items-center">
                                    @switch($class)
                                        @case('economy')
                                            <span class="w-4 h-4 bg-green-500 rounded-full mr-2"></span>
                                            Economy Class
                                            @break
                                        @case('premium_economy')
                                            <span class="w-4 h-4 bg-blue-500 rounded-full mr-2"></span>
                                            Premium Economy
                                            @break
                                        @case('business')
                                            <span class="w-4 h-4 bg-purple-500 rounded-full mr-2"></span>
                                            Business Class
                                            @break
                                        @case('first')
                                            <span class="w-4 h-4 bg-yellow-500 rounded-full mr-2"></span>
                                            First Class
                                            @break
                                    @endswitch
                                </h4>
                                
                                <div class="grid gap-4">
                                    @foreach($types as $seatType)
                                        <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                                            <div class="flex justify-between items-start gap-4">
                                                <div class="flex-1">
                                                    <h5 class="font-medium">{{ $seatType->name }}</h5>
                                                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $seatType->description }}</p>
                                                    <p class="text-xs text-gray-500 dark:text-gray-500">
                                                        Space factor: {{ $seatType->space_factor }}x
                                                    </p>
                                                </div>
                                                <div class="flex gap-2 items-end">
                                                    <div class="w-24">
                                                        <label for="seat_{{ $seatType->id }}" class="text-xs text-gray-500 dark:text-gray-400 block mb-1">Quantity</label>
                                                        <input type="number"
                                                               name="seat_configurations[{{ $seatType->id }}][seat_count]"
                                                               id="seat_{{ $seatType->id }}"
                                                               min="0"
                                                               max="{{ floor($aircraftBaseType->passenger_capacity / $seatType->space_factor) }}"
                                                               value="{{ old("seat_configurations.{$seatType->id}.seat_count", 0) }}"
                                                               data-space-factor="{{ $seatType->space_factor }}"
                                                               data-unit-cost="{{ $seatType->unit_cost }}"
                                                               data-seat-type-id="{{ $seatType->id }}"
                                                               class="seat-input w-full text-center border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                                        <input type="hidden"
                                                               name="seat_configurations[{{ $seatType->id }}][seat_type_id]"
                                                               value="{{ $seatType->id }}">
                                                    </div>
                                                    <div class="text-xs text-gray-500 dark:text-gray-400 mb-1">
                                                        @ ${{ number_format($seatType->unit_cost, 0) }}/seat
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                        <div id="validationMessage" class="hidden mt-4 p-4 bg-red-50 dark:bg-red-900 border border-red-200 dark:border-red-700 rounded-lg">
                            <p class="text-red-700 dark:text-red-200 text-sm font-medium">Configuration exceeds aircraft capacity!</p>
                            <p class="text-red-600 dark:text-red-300 text-xs">Reduce seat counts or choose smaller seat types.</p>
                        </div>
                        
                        @error('seat_configurations')
                            <div class="mt-4 p-4 bg-red-50 dark:bg-red-900 border border-red-200 dark:border-red-700 rounded-lg">
                                <p class="text-red-700 dark:text-red-200 text-sm font-medium">{{ $message }}</p>
                            </div>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end space-x-3">
                    <a href="{{ route('companies.aircraft-base-types.seat-maps.index', [$company, $aircraftBaseType]) }}" 
                       class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                        Cancel
                    </a>
                    <button type="submit" id="submitButton" 
                            class="px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed">
                        Create Seat Map
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const maxCapacity = {{ $aircraftBaseType->passenger_capacity }};
        const seatInputs = document.querySelectorAll('.seat-input');
        const totalSeatsElement = document.getElementById('totalSeats');
        const spaceUsedElement = document.getElementById('spaceUsed');
        const totalCostElement = document.getElementById('totalCost');
        const spaceBar = document.getElementById('spaceBar');
        const validationMessage = document.getElementById('validationMessage');
        const submitButton = document.getElementById('submitButton');

        function updateCapacityCalculation() {
            let totalSeats = 0;
            let spaceUsed = 0;
            let totalCost = 0;

            seatInputs.forEach(input => {
                const seatCount = parseInt(input.value) || 0;
                const spaceFactor = parseFloat(input.dataset.spaceFactor);
                const unitCost = parseFloat(input.dataset.unitCost) || 0;

                totalSeats += seatCount;
                spaceUsed += seatCount * spaceFactor;
                totalCost += seatCount * unitCost;
            });

            totalSeatsElement.textContent = totalSeats.toLocaleString();
            spaceUsedElement.textContent = spaceUsed.toFixed(1);
            totalCostElement.textContent = totalCost.toLocaleString('en-US', {minimumFractionDigits: 0, maximumFractionDigits: 0});

            const spacePercentage = (spaceUsed / maxCapacity) * 100;
            spaceBar.style.width = Math.min(spacePercentage, 100) + '%';

            // Update color based on capacity
            if (spaceUsed > maxCapacity) {
                spaceBar.className = 'bg-red-600 h-2 rounded-full transition-all duration-300';
                validationMessage.classList.remove('hidden');
                submitButton.disabled = true;
            } else if (spaceUsed > maxCapacity * 0.9) {
                spaceBar.className = 'bg-yellow-600 h-2 rounded-full transition-all duration-300';
                validationMessage.classList.add('hidden');
                submitButton.disabled = totalSeats === 0;
            } else {
                spaceBar.className = 'bg-blue-600 h-2 rounded-full transition-all duration-300';
                validationMessage.classList.add('hidden');
                submitButton.disabled = totalSeats === 0;
            }
        }

        seatInputs.forEach(input => {
            input.addEventListener('input', updateCapacityCalculation);
        });

        // Initial calculation
        updateCapacityCalculation();
    </script>
</x-app-layout>