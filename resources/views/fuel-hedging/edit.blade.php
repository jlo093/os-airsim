<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Fuel Hedging Contract') }} - {{ $company->name }} ({{ $company->iata_code }})
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('companies.fuel-hedging.update', [$company, $contract]) }}" class="space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <!-- Contract Type (Read-only) -->
                        <div>
                            <x-input-label for="contract_type" :value="__('Contract Type')" />
                            <x-text-input id="contract_type" type="text" 
                                         :value="ucfirst($contract->contract_type)" disabled
                                         class="mt-1 block w-full bg-gray-100" />
                            <p class="mt-1 text-sm text-gray-500">Contract type cannot be changed after creation</p>
                        </div>

                        <!-- Fuel Type and Region -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="fuel_type" :value="__('Fuel Type')" />
                                <select id="fuel_type" name="fuel_type" required 
                                        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    @foreach($fuelTypes as $type => $label)
                                        <option value="{{ $type }}" {{ $contract->fuel_type === $type ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('fuel_type')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="region" :value="__('Region')" />
                                <select id="region" name="region" required 
                                        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    @foreach($regions as $region => $label)
                                        <option value="{{ $region }}" {{ $contract->region === $region ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('region')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Quantity and Price -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="quantity_kg" :value="__('Quantity (kg)')" />
                                <x-text-input id="quantity_kg" name="quantity_kg" type="number" 
                                             :value="old('quantity_kg', $contract->quantity_kg)" min="1000" step="1000" required
                                             class="mt-1 block w-full" />
                                <p class="mt-1 text-sm text-gray-500">Minimum: 1,000 kg</p>
                                <x-input-error :messages="$errors->get('quantity_kg')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="hedged_price_per_kg" :value="__('Hedged Price per kg ($)')" />
                                <x-text-input id="hedged_price_per_kg" name="hedged_price_per_kg" type="number" 
                                             :value="old('hedged_price_per_kg', $contract->hedged_price_per_kg)" min="0.01" step="0.01" required
                                             class="mt-1 block w-full" />
                                <p class="mt-1 text-sm text-gray-500">Current market price: ${{ !empty($currentPrices) ? reset($currentPrices)->price_per_kg : 'N/A' }}/kg</p>
                                <x-input-error :messages="$errors->get('hedged_price_per_kg')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Dates -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="start_date" :value="__('Start Date')" />
                                <x-text-input id="start_date" name="start_date" type="date" 
                                             :value="old('start_date', $contract->start_date->format('Y-m-d'))" required
                                             class="mt-1 block w-full" />
                                <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="end_date" :value="__('End Date')" />
                                <x-text-input id="end_date" name="end_date" type="date" 
                                             :value="old('end_date', $contract->end_date->format('Y-m-d'))" required
                                             class="mt-1 block w-full" />
                                <x-input-error :messages="$errors->get('end_date')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Options-specific fields -->
                        @if($contract->contract_type === 'options')
                        <div class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <x-input-label for="option_type" :value="__('Option Type')" />
                                    <select id="option_type" name="option_type" 
                                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                        @foreach($optionTypes as $type => $label)
                                            <option value="{{ $type }}" {{ $contract->option_type === $type ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('option_type')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="strike_price" :value="__('Strike Price per kg ($)')" />
                                    <x-text-input id="strike_price" name="strike_price" type="number" 
                                                 :value="old('strike_price', $contract->strike_price)" min="0.01" step="0.01"
                                                 class="mt-1 block w-full" />
                                    <x-input-error :messages="$errors->get('strike_price')" class="mt-2" />
                                </div>
                            </div>

                            <div>
                                <x-input-label for="premium_paid" :value="__('Premium Paid ($)')" />
                                <x-text-input id="premium_paid" name="premium_paid" type="number" 
                                             :value="old('premium_paid', $contract->premium_paid)" min="0" step="0.01"
                                             class="mt-1 block w-full" />
                                <p class="mt-1 text-sm text-gray-500">Premium for options contracts</p>
                                <x-input-error :messages="$errors->get('premium_paid')" class="mt-2" />
                            </div>
                        </div>
                        @endif

                        <!-- Counterparty -->
                        <div>
                            <x-input-label for="counterparty" :value="__('Counterparty')" />
                            <x-text-input id="counterparty" name="counterparty" type="text" 
                                         :value="old('counterparty', $contract->counterparty)" required
                                         class="mt-1 block w-full" />
                            <x-input-error :messages="$errors->get('counterparty')" class="mt-2" />
                        </div>

                        <!-- Notes -->
                        <div>
                            <x-input-label for="notes" :value="__('Notes')" />
                            <textarea id="notes" name="notes" rows="3"
                                      class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('notes', $contract->notes) }}</textarea>
                            <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                        </div>

                        <!-- Cost Summary -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-semibold text-gray-900 mb-2">Cost Summary</h4>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span>Contract Value:</span>
                                    <span id="contract_value">${{ number_format($contract->total_value) }}</span>
                                </div>
                                @if($contract->contract_type === 'options')
                                <div class="flex justify-between">
                                    <span>Premium:</span>
                                    <span id="premium_display">${{ number_format($contract->premium_paid) }}</span>
                                </div>
                                <div class="flex justify-between font-semibold">
                                    <span>Total Cost:</span>
                                    <span id="total_cost">${{ number_format($contract->total_value + $contract->premium_paid) }}</span>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex items-center justify-end gap-4">
                            <a href="{{ route('companies.fuel-hedging.show', [$company, $contract]) }}" 
                               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Cancel
                            </a>
                            <x-primary-button>
                                {{ __('Update Contract') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const quantityInput = document.getElementById('quantity_kg');
            const priceInput = document.getElementById('hedged_price_per_kg');
            const contractValue = document.getElementById('contract_value');
            const totalCost = document.getElementById('total_cost');

            function updateCostSummary() {
                const quantity = parseFloat(quantityInput.value) || 0;
                const price = parseFloat(priceInput.value) || 0;
                const contractVal = quantity * price;
                
                contractValue.textContent = '$' + contractVal.toLocaleString('en-US', {minimumFractionDigits: 2});
                
                @if($contract->contract_type === 'options')
                const premium = {{ $contract->premium_paid }};
                const total = contractVal + premium;
                totalCost.textContent = '$' + total.toLocaleString('en-US', {minimumFractionDigits: 2});
                @endif
            }

            quantityInput.addEventListener('input', updateCostSummary);
            priceInput.addEventListener('input', updateCostSummary);
        });
    </script>
</x-app-layout>
