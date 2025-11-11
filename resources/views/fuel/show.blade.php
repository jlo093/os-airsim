<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Fuel Contract Details') }} - {{ $company->name }} ({{ $company->iata_code }})
        </h2>
    </x-slot>

    <x-company-nav :company="$company" />

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Contract Header -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900">Fuel Contract</h3>
                            <p class="text-gray-600">{{ $contract->supplier_display_name }}</p>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full 
                                {{ $contract->status === 'active' ? 'bg-green-100 text-green-800' : 
                                   ($contract->status === 'expired' ? 'bg-gray-100 text-gray-800' : 'bg-red-100 text-red-800') }}">
                                {{ $contract->status_display }}
                            </span>
                        </div>
                    </div>

                    <!-- Contract Summary -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <div class="text-sm text-blue-600">Contract Length</div>
                            <div class="text-2xl font-bold text-blue-800">{{ $contract->contract_length_display }}</div>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <div class="text-sm text-green-600">Price per Tonne</div>
                            <div class="text-2xl font-bold text-green-800">{{ $contract->formatted_price }}</div>
                        </div>
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <div class="text-sm text-yellow-600">Total Quantity</div>
                            <div class="text-2xl font-bold text-yellow-800">{{ $contract->formatted_quantity }}</div>
                        </div>
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <div class="text-sm text-purple-600">Total Value</div>
                            <div class="text-2xl font-bold text-purple-800">{{ $contract->formatted_total_value }}</div>
                        </div>
                    </div>

                    <!-- Contract Details -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-2">Contract Period</h4>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Start Date:</span>
                                    <span>{{ $contract->start_date->format('M d, Y') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">End Date:</span>
                                    <span>{{ $contract->end_date->format('M d, Y') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Duration:</span>
                                    <span>{{ $contract->start_date->diffInDays($contract->end_date) }} days</span>
                                </div>
                            </div>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-2">Financial Details</h4>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Monthly Cost:</span>
                                    <span>{{ $contract->formatted_monthly_fuel_cost }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Daily Cost:</span>
                                    <span>${{ number_format($contract->monthly_fuel_cost / 30, 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Cost per Flight Hour:</span>
                                    <span>${{ number_format($contract->monthly_fuel_cost / 30 / 24, 2) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($contract->notes)
                    <div class="mb-6">
                        <h4 class="font-semibold text-gray-900 mb-2">Notes</h4>
                        <p class="text-gray-600">{{ $contract->notes }}</p>
                    </div>
                    @endif

                    <!-- Actions -->
                    <div class="flex gap-4">
                        <a href="{{ route('companies.fuel.index', $company) }}" 
                           class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Back to Dashboard
                        </a>
                        
                        @if($contract->status === 'active')
                        <form method="POST" action="{{ route('companies.fuel.cancel', [$company, $contract]) }}" 
                              class="inline" onsubmit="return confirm('Are you sure you want to cancel this contract?')">
                            @csrf
                            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                Cancel Contract
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Market Comparison -->
            @if($currentPrice)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Market Comparison</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="text-center">
                            <div class="text-sm text-gray-600">Your Contract Price</div>
                            <div class="text-3xl font-bold text-blue-600">{{ $contract->formatted_price }}</div>
                            <div class="text-sm text-gray-500">per tonne</div>
                        </div>
                        <div class="text-center">
                            <div class="text-sm text-gray-600">Current Market Price</div>
                            <div class="text-3xl font-bold text-green-600">{{ $currentPrice->formatted_price }}</div>
                            <div class="text-sm text-gray-500">per tonne</div>
                        </div>
                    </div>
                    
                    <div class="mt-6 text-center">
                        <div class="text-sm text-gray-600">Price Difference</div>
                        <div class="text-2xl font-bold {{ $contract->savings_vs_market >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $contract->formatted_savings }}
                        </div>
                        <div class="text-sm text-gray-500">
                            {{ $contract->savings_vs_market >= 0 ? 'You are saving' : 'You are paying more' }}
                        </div>
                        @if($contract->savings_vs_market != 0)
                        <div class="mt-2 text-lg font-semibold {{ $contract->savings_vs_market >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            Total: {{ $contract->formatted_savings }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <!-- Contract Status Information -->
            @if($contract->status === 'active')
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Contract Status</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-green-50 p-4 rounded-lg">
                            <div class="text-sm text-green-600">Days Remaining</div>
                            <div class="text-2xl font-bold text-green-800">{{ $contract->days_until_expiration }}</div>
                        </div>
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <div class="text-sm text-blue-600">Progress</div>
                            @php
                                $totalDays = $contract->start_date->diffInDays($contract->end_date);
                                $elapsedDays = $contract->start_date->diffInDays(now());
                                $progress = min(100, max(0, ($elapsedDays / $totalDays) * 100));
                            @endphp
                            <div class="text-2xl font-bold text-blue-800">{{ number_format($progress, 1) }}%</div>
                        </div>
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <div class="text-sm text-yellow-600">Renewal Status</div>
                            @if($contract->days_until_expiration <= 30)
                                <div class="text-lg font-bold text-red-600">Expiring Soon</div>
                            @elseif($contract->days_until_expiration <= 90)
                                <div class="text-lg font-bold text-yellow-600">Consider Renewal</div>
                            @else
                                <div class="text-lg font-bold text-green-600">Active</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Usage Statistics -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Usage Statistics</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <div class="text-sm text-blue-600">Monthly Consumption</div>
                            <div class="text-2xl font-bold text-blue-800">{{ $contract->formatted_monthly_fuel_cost }}</div>
                            <div class="text-sm text-gray-600">based on contract</div>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <div class="text-sm text-green-600">Daily Consumption</div>
                            <div class="text-2xl font-bold text-green-800">${{ number_format($contract->monthly_fuel_cost / 30, 2) }}</div>
                            <div class="text-sm text-gray-600">average daily cost</div>
                        </div>
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <div class="text-sm text-yellow-600">Cost Efficiency</div>
                            @if($contract->savings_vs_market >= 0)
                                <div class="text-2xl font-bold text-green-600">Savings</div>
                            @else
                                <div class="text-2xl font-bold text-red-600">Premium</div>
                            @endif
                            <div class="text-sm text-gray-600">vs market price</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
