<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Fuel Hedging Contract Details') }} - {{ $company->name }} ({{ $company->iata_code }})
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Contract Header -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900">
                                {{ ucfirst($contract->contract_type) }} Contract
                            </h3>
                            <p class="text-gray-600">ID: {{ $contract->id }}</p>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full 
                                {{ $contract->status === 'active' ? 'bg-green-100 text-green-800' : 
                                   ($contract->status === 'expired' ? 'bg-gray-100 text-gray-800' : 'bg-yellow-100 text-yellow-800') }}">
                                {{ ucfirst($contract->status) }}
                            </span>
                        </div>
                    </div>

                    <!-- Contract Details Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <span class="font-semibold text-gray-700">Fuel Type:</span>
                                <span class="ml-2">{{ $contract->fuel_type }}</span>
                            </div>
                            <div>
                                <span class="font-semibold text-gray-700">Region:</span>
                                <span class="ml-2">{{ $contract->region }}</span>
                            </div>
                            <div>
                                <span class="font-semibold text-gray-700">Quantity:</span>
                                <span class="ml-2">{{ number_format($contract->quantity_kg) }} kg</span>
                            </div>
                            <div>
                                <span class="font-semibold text-gray-700">Hedged Price:</span>
                                <span class="ml-2">${{ number_format($contract->hedged_price_per_kg, 2) }}/kg</span>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <span class="font-semibold text-gray-700">Start Date:</span>
                                <span class="ml-2">{{ $contract->start_date->format('M d, Y') }}</span>
                            </div>
                            <div>
                                <span class="font-semibold text-gray-700">End Date:</span>
                                <span class="ml-2">{{ $contract->end_date->format('M d, Y') }}</span>
                            </div>
                            <div>
                                <span class="font-semibold text-gray-700">Counterparty:</span>
                                <span class="ml-2">{{ $contract->counterparty }}</span>
                            </div>
                            <div>
                                <span class="font-semibold text-gray-700">Total Value:</span>
                                <span class="ml-2">${{ number_format($contract->total_value) }}</span>
                            </div>
                        </div>
                    </div>

                    @if($contract->contract_type === 'options')
                    <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                        <h4 class="font-semibold text-blue-900 mb-2">Options Details</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <span class="font-semibold text-blue-700">Option Type:</span>
                                <span class="ml-2">{{ ucfirst($contract->option_type) }}</span>
                            </div>
                            <div>
                                <span class="font-semibold text-blue-700">Strike Price:</span>
                                <span class="ml-2">${{ number_format($contract->strike_price, 2) }}/kg</span>
                            </div>
                            <div>
                                <span class="font-semibold text-blue-700">Premium Paid:</span>
                                <span class="ml-2">${{ number_format($contract->premium_paid) }}</span>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($contract->notes)
                    <div class="mt-6">
                        <span class="font-semibold text-gray-700">Notes:</span>
                        <p class="mt-2 text-gray-600">{{ $contract->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Financial Summary -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Financial Summary</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <div class="text-sm text-blue-600">Unrealized P&L</div>
                            <div class="text-2xl font-bold {{ $contract->unrealized_pnl >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                ${{ number_format($contract->unrealized_pnl) }}
                            </div>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <div class="text-sm text-green-600">Realized P&L</div>
                            <div class="text-2xl font-bold {{ $contract->realized_pnl >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                ${{ number_format($contract->realized_pnl) }}
                            </div>
                        </div>
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <div class="text-sm text-yellow-600">Margin Required</div>
                            <div class="text-2xl font-bold text-yellow-600">
                                ${{ number_format($contract->margin_requirement) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Current Market Comparison -->
            @if($currentPrice)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Market Comparison</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="text-center">
                            <div class="text-sm text-gray-600">Your Hedged Price</div>
                            <div class="text-3xl font-bold text-blue-600">${{ number_format($contract->hedged_price_per_kg, 2) }}</div>
                            <div class="text-sm text-gray-500">per kg</div>
                        </div>
                        <div class="text-center">
                            <div class="text-sm text-gray-600">Current Market Price</div>
                            <div class="text-3xl font-bold text-green-600">${{ number_format($currentPrice->price_per_kg, 2) }}</div>
                            <div class="text-sm text-gray-500">per kg</div>
                        </div>
                    </div>
                    
                    @php
                        $priceDiff = $currentPrice->price_per_kg - $contract->hedged_price_per_kg;
                        $savings = $priceDiff * $contract->quantity_kg;
                    @endphp
                    
                    <div class="mt-4 text-center">
                        <div class="text-sm text-gray-600">Price Difference</div>
                        <div class="text-2xl font-bold {{ $priceDiff >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $priceDiff >= 0 ? '+' : '' }}${{ number_format($priceDiff, 2) }}
                        </div>
                        <div class="text-sm text-gray-500">
                            {{ $priceDiff >= 0 ? 'You are saving' : 'You are paying more' }}
                        </div>
                        @if($priceDiff != 0)
                        <div class="mt-2 text-lg font-semibold {{ $savings >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            Total: {{ $savings >= 0 ? '+' : '' }}${{ number_format($savings) }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <!-- Transaction History -->
            @if(!empty($contract->transactions))
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Transaction History</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($contract->transactions as $transaction)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $transaction->transaction_date->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                            {{ ucfirst($transaction->transaction_type) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        ${{ number_format($transaction->total_amount) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $transaction->description }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            <!-- Actions -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('companies.fuel-hedging.index', $company) }}" 
                           class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Back to Portfolio
                        </a>
                        
                        @if($contract->status === 'active')
                        <a href="{{ route('companies.fuel-hedging.edit', [$company, $contract]) }}" 
                           class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Edit Contract
                        </a>
                        
                        <form method="POST" action="{{ route('companies.fuel-hedging.settle', [$company, $contract]) }}" 
                              class="inline" onsubmit="return confirm('Are you sure you want to settle this contract?')">
                            @csrf
                            <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                Settle Contract
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
