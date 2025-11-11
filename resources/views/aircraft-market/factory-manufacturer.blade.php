<x-app-layout>
    <x-company-nav :company="$company" />

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ $manufacturer->name }} Aircraft - {{ $company->name }}
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    New aircraft from {{ $manufacturer->name }} factory in {{ $manufacturer->headquartersAirport->city }}, {{ $manufacturer->headquartersAirport->country->name }}
                </p>
            </div>
            <div class="flex space-x-4">
                <a href="{{ route('aircraft-market.factory', $company) }}" class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                    ← All Manufacturers
                </a>
                <a href="{{ route('aircraft-market.second-hand', $company) }}" class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                    Second-Hand Market
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Company Balance -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-medium">Available Budget</h3>
                        <p class="text-2xl font-bold text-green-600 dark:text-green-400">
                            ${{ number_format($company->balance, 2) }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Available Aircraft -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-medium">Available Aircraft from {{ $manufacturer->name }}</h3>
                        <div class="text-sm text-gray-600 dark:text-gray-400">
                            {{ $availableAircraft->count() }} {{ Str::plural('model', $availableAircraft->count()) }} available
                        </div>
                    </div>
                    
                    @if($availableAircraft->count() > 0)
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            @foreach($availableAircraft as $aircraft)
                                <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-6">
                                    <div class="flex justify-between items-start mb-4">
                                        <div>
                                            <h4 class="text-xl font-semibold">{{ $aircraft->model_name }}</h4>
                                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $aircraft->iata_code }} / {{ $aircraft->icao_code }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                                                ${{ number_format($aircraft->list_price, 0) }}
                                            </p>
                                            <p class="text-xs text-gray-500">List Price</p>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-4 mb-4">
                                        <div>
                                            <p class="text-sm text-gray-600 dark:text-gray-400">Passengers</p>
                                            <p class="font-medium">{{ number_format($aircraft->passenger_capacity) }}</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600 dark:text-gray-400">Cruise Speed</p>
                                            <p class="font-medium">{{ number_format($aircraft->cruise_speed_kts) }} kts</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600 dark:text-gray-400">Range</p>
                                            <p class="font-medium">{{ number_format($aircraft->range_nm) }} nm</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600 dark:text-gray-400">Fuel/Hour</p>
                                            <p class="font-medium">{{ number_format($aircraft->fuel_consumption_per_hour) }}L</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600 dark:text-gray-400">MTOW</p>
                                            <p class="font-medium">{{ number_format($aircraft->mtow_tonnes, 1) }}t</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600 dark:text-gray-400">Min Runway</p>
                                            <p class="font-medium">
                                                @if($aircraft->minimum_runway_length_ft)
                                                    {{ number_format($aircraft->minimum_runway_length_ft) }} ft
                                                @else
                                                    <span class="text-gray-400">Not specified</span>
                                                @endif
                                            </p>
                                        </div>
                                    </div>

                                    @if($aircraft->crewRequirement)
                                    <div class="mb-4 p-3 bg-blue-50 dark:bg-blue-900 rounded-lg">
                                        <p class="text-sm font-medium text-blue-800 dark:text-blue-200 mb-2">Crew Requirements</p>
                                        <div class="grid grid-cols-3 gap-2 text-xs">
                                            <div class="text-center">
                                                <div class="font-medium text-blue-700 dark:text-blue-300">{{ $aircraft->crewRequirement->captains_required }}</div>
                                                <div class="text-blue-600 dark:text-blue-400">Captain{{ $aircraft->crewRequirement->captains_required != 1 ? 's' : '' }}</div>
                                            </div>
                                            <div class="text-center">
                                                <div class="font-medium text-blue-700 dark:text-blue-300">{{ $aircraft->crewRequirement->first_officers_required }}</div>
                                                <div class="text-blue-600 dark:text-blue-400">First Officer{{ $aircraft->crewRequirement->first_officers_required != 1 ? 's' : '' }}</div>
                                            </div>
                                            <div class="text-center">
                                                <div class="font-medium text-blue-700 dark:text-blue-300">{{ $aircraft->crewRequirement->flight_attendants_required }}</div>
                                                <div class="text-blue-600 dark:text-blue-400">Flight Attendant{{ $aircraft->crewRequirement->flight_attendants_required != 1 ? 's' : '' }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    <div class="mb-4">
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Delivery Location</p>
                                        <p class="font-medium">{{ $aircraft->manufacturer->headquartersAirport->name }} ({{ $aircraft->manufacturer->headquartersAirport->iata_code }})</p>
                                        <p class="text-xs text-gray-500">{{ $aircraft->manufacturer->headquartersAirport->city }}, {{ $aircraft->manufacturer->headquartersAirport->country->name }}</p>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2">
                                        @if($company->balance >= $aircraft->list_price)
                                            <button 
                                                onclick="openPurchaseModal('{{ $aircraft->id }}', '{{ $aircraft->model_name }}', '{{ number_format($aircraft->list_price, 2) }}')"
                                                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition-colors text-sm"
                                            >
                                                Purchase
                                            </button>
                                        @else
                                            <div class="bg-gray-300 dark:bg-gray-600 text-gray-500 dark:text-gray-400 font-bold py-2 px-4 rounded text-center text-sm">
                                                Insufficient Funds
                                            </div>
                                        @endif

                                        @php
                                            $minWeeklyRate = collect($aircraft->lease_options)->min('weekly_rate');
                                        @endphp
                                        @if($company->balance >= $minWeeklyRate)
                                            <button 
                                                onclick="openLeaseModal('{{ $aircraft->id }}', '{{ $aircraft->model_name }}', {{ json_encode($aircraft->lease_options) }})"
                                                class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition-colors text-sm"
                                            >
                                                Lease from ${{ number_format($minWeeklyRate, 0) }}/wk
                                            </button>
                                        @else
                                            <div class="bg-gray-300 dark:bg-gray-600 text-gray-500 dark:text-gray-400 font-bold py-2 px-4 rounded text-center text-sm">
                                                Can't Lease
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                            <h4 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">No aircraft available</h4>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $manufacturer->name }} has no aircraft currently in production.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Purchase Modal -->
    <div id="purchaseModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
            <div class="mt-3 text-center">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100" id="modalTitle">Purchase Aircraft</h3>
                <div class="mt-2 px-7 py-3">
                    <p class="text-sm text-gray-500 dark:text-gray-400" id="modalDescription">
                        A unique registration will be automatically assigned based on your company's home country.
                    </p>
                </div>
                <form id="purchaseForm" method="POST">
                    @csrf
                    <input type="hidden" name="base_type_id" id="baseTypeId">
                    <div class="items-center px-4 py-3">
                        <button type="submit" class="px-4 py-2 bg-blue-500 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-300">
                            Confirm Purchase
                        </button>
                        <button type="button" onclick="closePurchaseModal()" class="mt-3 px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300 text-base font-medium rounded-md w-full shadow-sm hover:bg-gray-400 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-300">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Lease Modal -->
    <div id="leaseModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-10 mx-auto p-5 border w-[600px] max-h-[90vh] overflow-y-auto shadow-lg rounded-md bg-white dark:bg-gray-800">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 text-center" id="leaseModalTitle">Lease Aircraft</h3>
                <div class="mt-4">
                    <form id="leaseForm" method="POST">
                        @csrf
                        <input type="hidden" name="base_type_id" id="leaseBaseTypeId">
                        
                        <div class="mb-4 p-3 bg-blue-50 dark:bg-blue-900 rounded-lg">
                            <p class="text-sm text-blue-800 dark:text-blue-200">
                                <strong>Note:</strong> A unique registration will be automatically assigned based on your company's home country.
                            </p>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Select Lease Term</label>
                            <div id="leaseOptions" class="space-y-2">
                                <!-- Lease options will be populated by JavaScript -->
                            </div>
                        </div>

                        <div class="flex items-center justify-center space-x-4 pt-4">
                            <button type="submit" class="px-6 py-2 bg-green-500 text-white text-base font-medium rounded-md shadow-sm hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-300">
                                Confirm Lease
                            </button>
                            <button type="button" onclick="closeLeaseModal()" class="px-6 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300 text-base font-medium rounded-md shadow-sm hover:bg-gray-400 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-300">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openPurchaseModal(baseTypeId, aircraftName, price) {
            document.getElementById('baseTypeId').value = baseTypeId;
            document.getElementById('modalTitle').textContent = `Purchase ${aircraftName}`;
            document.getElementById('modalDescription').textContent = `Price: $${price} - A unique registration will be automatically assigned based on your company's home country.`;
            document.getElementById('purchaseForm').action = `{{ route('aircraft-market.factory.purchase', $company) }}`;
            document.getElementById('purchaseModal').classList.remove('hidden');
        }

        function closePurchaseModal() {
            document.getElementById('purchaseModal').classList.add('hidden');
        }

        function openLeaseModal(baseTypeId, aircraftName, leaseOptions) {
            document.getElementById('leaseBaseTypeId').value = baseTypeId;
            document.getElementById('leaseModalTitle').textContent = `Lease ${aircraftName}`;
            document.getElementById('leaseForm').action = `{{ route('aircraft-market.factory.lease', $company) }}`;
            
            // Populate lease options
            const optionsContainer = document.getElementById('leaseOptions');
            optionsContainer.innerHTML = '';
            
            leaseOptions.forEach((option, index) => {
                const savings = option.savings_vs_purchase > 0 ? 
                    `<span class="text-green-600 text-xs">(Save $${option.savings_vs_purchase.toLocaleString()})</span>` : '';
                
                const optionHtml = `
                    <label class="flex items-center p-3 border border-gray-200 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer">
                        <input type="radio" name="lease_term_weeks" value="${option.weeks}" class="mr-3" ${index === 0 ? 'checked' : ''} required>
                        <div class="flex-1">
                            <div class="flex justify-between items-center">
                                <span class="font-medium">${option.label}</span>
                                <span class="text-lg font-bold text-green-600">$${option.weekly_rate.toLocaleString()}/week</span>
                            </div>
                            <div class="text-sm text-gray-600 dark:text-gray-400">
                                Total: $${option.total_cost.toLocaleString()} ${savings}
                            </div>
                        </div>
                    </label>
                `;
                optionsContainer.innerHTML += optionHtml;
            });
            
            document.getElementById('leaseModal').classList.remove('hidden');
        }

        function closeLeaseModal() {
            document.getElementById('leaseModal').classList.add('hidden');
        }

        // Close modals when clicking outside
        document.getElementById('purchaseModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closePurchaseModal();
            }
        });

        document.getElementById('leaseModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeLeaseModal();
            }
        });
    </script>
</x-app-layout>