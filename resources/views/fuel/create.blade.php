<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create Fuel Contract') }} - {{ $company->name }} ({{ $company->iata_code }})
        </h2>
    </x-slot>

    <x-company-nav :company="$company" />

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Selected Offer Summary -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Selected Offer</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <div class="text-sm text-blue-600">Contract Length</div>
                            <div class="text-2xl font-bold text-blue-800">{{ $selectedOffer['label'] }}</div>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <div class="text-sm text-green-600">Price per Tonne</div>
                            <div class="text-2xl font-bold text-green-800">${{ number_format($selectedOffer['price_per_ton'], 2) }}</div>
                        </div>
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <div class="text-sm text-yellow-600">Supplier</div>
                            <div class="text-2xl font-bold text-yellow-800">{{ $selectedOffer['supplier'] }}</div>
                        </div>
                    </div>
                    
                    <div class="text-center">
                        <p class="text-gray-600">{{ $selectedOffer['description'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Contract Creation Form -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Contract Details</h3>
                    
                    @if ($errors->any())
                        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-4">
                            <div class="font-medium">Please fix the following errors:</div>
                            <ul class="mt-2 list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <form method="POST" action="{{ route('companies.fuel.store', $company) }}" class="space-y-6">
                        @csrf
                        
                        <!-- Hidden fields from selected offer -->
                        <input type="hidden" name="contract_length_months" value="{{ $selectedOffer['months'] }}">
                        <x-input-error :messages="$errors->get('contract_length_months')" class="mt-2" />
                        
                        <input type="hidden" name="price_per_ton" value="{{ $selectedOffer['price_per_ton'] }}">
                        <x-input-error :messages="$errors->get('price_per_ton')" class="mt-2" />
                        
                        <input type="hidden" name="supplier_name" value="{{ $selectedOffer['supplier'] }}">
                        <x-input-error :messages="$errors->get('supplier_name')" class="mt-2" />
                        
                        <input type="hidden" name="start_date" value="{{ $selectedOffer['start_date']->format('Y-m-d') }}">
                        <x-input-error :messages="$errors->get('start_date')" class="mt-2" />

                        <!-- Contract Information -->
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <p class="text-sm text-blue-600">
                                <strong>Note:</strong> This contract will apply to all fuel purchases during the contract period at the agreed price per tonne.
                                No quantity limit applies - you pay the contract price for all fuel consumed.
                            </p>
                        </div>

                        <!-- Start Date (read-only) -->
                        <div>
                            <x-input-label for="start_date_display" :value="__('Start Date')" />
                            <x-text-input id="start_date_display" type="text" 
                                         :value="$selectedOffer['start_date']->format('M d, Y')" disabled
                                         class="mt-1 block w-full bg-gray-100" />
                            <p class="mt-1 text-sm text-gray-500">Contract will start on this date</p>
                        </div>

                        <!-- End Date (read-only) -->
                        <div>
                            <x-input-label for="end_date_display" :value="__('End Date')" />
                            <x-text-input id="end_date_display" type="text" 
                                         :value="$selectedOffer['end_date']->format('M d, Y')" disabled
                                         class="mt-1 block w-full bg-gray-100" />
                            <p class="mt-1 text-sm text-gray-500">Contract will end on this date</p>
                        </div>

                        <!-- Notes -->
                        <div>
                            <x-input-label for="notes" :value="__('Notes (Optional)')" />
                            <textarea id="notes" name="notes" rows="3"
                                      class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('notes') }}</textarea>
                            <p class="mt-1 text-sm text-gray-500">Any additional notes about this contract</p>
                            <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                        </div>

                        <!-- Contract Summary -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-semibold text-gray-900 mb-2">Contract Summary</h4>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span>Contract Length:</span>
                                    <span>{{ $selectedOffer['label'] }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Price per Tonne:</span>
                                    <span>${{ number_format($selectedOffer['price_per_ton'], 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Contract Type:</span>
                                    <span>Unlimited Quantity</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Estimated Monthly Cost:</span>
                                    <span>Based on actual usage</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Supplier:</span>
                                    <span>{{ $selectedOffer['supplier'] }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex items-center justify-end gap-4">
                            <a href="{{ route('companies.fuel.offers', $company) }}" 
                               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Back to Offers
                            </a>
                            <x-primary-button>
                                {{ __('Create Contract') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Contract summary is now static since quantity is unlimited
        // All fuel purchases during the contract period will use the contract price
    </script>
</x-app-layout>
