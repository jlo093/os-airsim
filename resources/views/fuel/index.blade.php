<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Fuel Management') }} - {{ $company->name }} ({{ $company->iata_code }})
        </h2>
    </x-slot>

    <x-company-nav :company="$company" />

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Current Market Price -->
            @if($currentPrice)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Current Market Price</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <div class="text-sm text-blue-600">Jet A1 Price</div>
                            <div class="text-3xl font-bold text-blue-800">{{ $currentPrice->formatted_price }}</div>
                            <div class="text-sm text-gray-600">per tonne</div>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <div class="text-sm text-green-600">Daily Change</div>
                            <div class="text-2xl font-bold {{ $currentPrice->price_change >= 0 ? 'text-red-600' : 'text-green-600' }}">
                                {{ $currentPrice->formatted_price_change }}
                            </div>
                            @if($currentPrice->price_change_percentage)
                            <div class="text-sm text-gray-600">
                                {{ $currentPrice->price_change_percentage >= 0 ? '+' : '' }}{{ number_format($currentPrice->price_change_percentage, 1) }}%
                            </div>
                            @endif
                        </div>
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <div class="text-sm text-yellow-600">30-Day Trend</div>
                            <div class="text-2xl font-bold {{ $trend >= 0 ? 'text-red-600' : 'text-green-600' }}">
                                {{ $trend >= 0 ? '+' : '' }}{{ number_format($trend * 100, 1) }}%
                            </div>
                            <div class="text-sm text-gray-600">
                                {{ $trend >= 0 ? 'Rising' : 'Falling' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Current Contract -->
            @if($currentContract)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900">Current Fuel Contract</h3>
                            <p class="text-gray-600">{{ $currentContract->supplier_display_name }}</p>
                        </div>
                        <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">
                            Active
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <div class="text-sm text-blue-600">Contract Length</div>
                            <div class="text-2xl font-bold text-blue-800">{{ $currentContract->contract_length_display }}</div>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <div class="text-sm text-green-600">Price per Tonne</div>
                            <div class="text-2xl font-bold text-green-800">{{ $currentContract->formatted_price }}</div>
                        </div>
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <div class="text-sm text-yellow-600">Monthly Cost</div>
                            <div class="text-2xl font-bold text-yellow-800">{{ $currentContract->formatted_estimated_monthly_fuel_cost }}</div>
                        </div>
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <div class="text-sm text-purple-600">Expires In</div>
                            <div class="text-2xl font-bold text-purple-800">{{ $currentContract->days_until_expiration }} days</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-2">Contract Details</h4>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Start Date:</span>
                                    <span>{{ $currentContract->start_date->format('M d, Y') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">End Date:</span>
                                    <span>{{ $currentContract->end_date->format('M d, Y') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Contract Type:</span>
                                    <span>Unlimited Quantity</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Price per Tonne:</span>
                                    <span>{{ $currentContract->formatted_price }}</span>
                                </div>
                            </div>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-2">Market Comparison</h4>
                            @if($currentPrice)
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Your Price:</span>
                                    <span>{{ $currentContract->formatted_price }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Market Price:</span>
                                    <span>{{ $currentPrice->formatted_price }}</span>
                                </div>
                                <div class="flex justify-between font-semibold">
                                    <span class="text-gray-600">Savings per Tonne:</span>
                                    <span class="{{ $currentContract->savings_per_tonne >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $currentContract->formatted_savings_per_tonne }}
                                    </span>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <a href="{{ route('companies.fuel.show', [$company, $currentContract]) }}" 
                           class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            View Details
                        </a>
                        <form method="POST" action="{{ route('companies.fuel.cancel', [$company, $currentContract]) }}" 
                              class="inline" onsubmit="return confirm('Are you sure you want to cancel this contract?')">
                            @csrf
                            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                Cancel Contract
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @else
            <!-- No Contract - Show Offers -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 text-center">
                    <h3 class="text-lg font-semibold mb-2">No Active Fuel Contract</h3>
                    <p class="text-gray-600 mb-4">You don't have an active fuel contract. Browse available offers to secure your fuel supply.</p>
                    <a href="{{ route('companies.fuel.offers', $company) }}" 
                       class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        View Available Offers
                    </a>
                </div>
            </div>
            @endif

            <!-- Recommendations -->
            @if(!empty($recommendations) && !isset($recommendations['message']))
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Recommendations</h3>
                    <div class="space-y-3">
                        @foreach($recommendations as $recommendation)
                        <div class="flex items-center p-4 rounded-lg 
                            {{ $recommendation['priority'] === 'high' ? 'bg-red-50 border border-red-200' : 
                               ($recommendation['priority'] === 'medium' ? 'bg-yellow-50 border border-yellow-200' : 'bg-blue-50 border border-blue-200') }}">
                            <div class="flex-shrink-0">
                                @if($recommendation['priority'] === 'high')
                                    <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                @elseif($recommendation['priority'] === 'medium')
                                    <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                @else
                                    <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                    </svg>
                                @endif
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium 
                                    {{ $recommendation['priority'] === 'high' ? 'text-red-800' : 
                                       ($recommendation['priority'] === 'medium' ? 'text-yellow-800' : 'text-blue-800') }}">
                                    {{ $recommendation['message'] }}
                                </p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Fuel Usage History -->
            @if($currentContract && $fuelUsage->isNotEmpty())
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Fuel Usage History (Current Contract Period)</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <div class="text-sm text-blue-600">Total Usage</div>
                            <div class="text-2xl font-bold text-blue-800">{{ number_format($fuelUsage->sum('quantity_tonnes'), 1) }} tonnes</div>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <div class="text-sm text-green-600">Total Cost</div>
                            <div class="text-2xl font-bold text-green-800">${{ number_format($fuelUsage->sum('total_cost'), 2) }}</div>
                        </div>
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <div class="text-sm text-yellow-600">Avg Monthly</div>
                            <div class="text-2xl font-bold text-yellow-800">{{ number_format($fuelUsage->sum('quantity_tonnes') / max($currentContract->contract_length_months, 1), 1) }} tonnes</div>
                        </div>
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <div class="text-sm text-purple-600">Contract Savings</div>
                            <div class="text-2xl font-bold text-purple-800">${{ number_format($fuelUsage->sum('quantity_tonnes') * $currentContract->savings_per_tonne, 2) }}</div>
                        </div>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Cost</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Flight</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Notes</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($fuelUsage as $usage)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $usage->usage_date->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $usage->formatted_quantity }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $usage->formatted_price }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $usage->formatted_total_cost }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        @if($usage->flight)
                                            <a href="{{ route('companies.scheduled-flights.show', [$company, $usage->flight]) }}" 
                                               class="text-blue-600 hover:text-blue-900">
                                                {{ $usage->flight->flight_number ?? 'N/A' }}
                                            </a>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $usage->notes ?? '-' }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            <!-- Contract History -->
            @if($contractHistory->isNotEmpty())
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Contract History</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Supplier</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Length</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Period</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($contractHistory as $contract)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $contract->supplier_display_name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $contract->contract_length_display }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $contract->formatted_price }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $contract->start_date->format('M d, Y') }} - {{ $contract->end_date->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                            {{ $contract->status === 'active' ? 'bg-green-100 text-green-800' : 
                                               ($contract->status === 'expired' ? 'bg-gray-100 text-gray-800' : 'bg-red-100 text-red-800') }}">
                                            {{ $contract->status_display }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="{{ route('companies.fuel.show', [$company, $contract]) }}" 
                                           class="text-blue-600 hover:text-blue-900">View</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            <!-- Quick Actions -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
                    <div class="flex flex-wrap gap-4">
                        @if($canHaveNewContract)
                        <a href="{{ route('companies.fuel.offers', $company) }}" 
                           class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Browse Offers
                        </a>
                        @endif
                        <a href="{{ route('companies.fuel.prices', $company) }}" 
                           class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            Price History
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
