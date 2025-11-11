<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Fuel Hedging Analytics') }} - {{ $company->name }} ({{ $company->iata_code }})
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Performance Summary -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Performance Summary</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <div class="text-sm text-blue-600">Total P&L</div>
                            <div class="text-2xl font-bold {{ ($portfolio['total_unrealized_pnl'] + $portfolio['total_realized_pnl']) >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                ${{ number_format($portfolio['total_unrealized_pnl'] + $portfolio['total_realized_pnl']) }}
                            </div>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <div class="text-sm text-green-600">Unrealized P&L</div>
                            <div class="text-2xl font-bold {{ $portfolio['total_unrealized_pnl'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                ${{ number_format($portfolio['total_unrealized_pnl']) }}
                            </div>
                        </div>
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <div class="text-sm text-yellow-600">Realized P&L</div>
                            <div class="text-2xl font-bold {{ $portfolio['total_realized_pnl'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                ${{ number_format($portfolio['total_realized_pnl']) }}
                            </div>
                        </div>
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <div class="text-sm text-purple-600">Hedge Ratio</div>
                            <div class="text-2xl font-bold text-purple-800">{{ number_format($portfolio['hedge_ratio'] ?? 0, 1) }}%</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Market Analysis -->
            @if(!empty($currentPrices))
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Market Analysis</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @foreach($currentPrices as $regionKey => $price)
                            @if($price)
                            <div class="border rounded-lg p-4">
                                <div class="font-semibold text-lg mb-2">{{ $price->fuel_type }} - {{ $price->region }}</div>
                                <div class="space-y-2">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Current Price:</span>
                                        <span class="font-semibold">${{ number_format($price->price_per_kg, 2) }}/kg</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Trend:</span>
                                        <span class="{{ $price->trend > 0 ? 'text-red-600' : ($price->trend < 0 ? 'text-green-600' : 'text-gray-600') }}">
                                            {{ $price->trend > 0 ? '↗' : ($price->trend < 0 ? '↘' : '→') }} 
                                            {{ number_format(abs($price->trend) * 100, 1) }}%
                                        </span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Volatility:</span>
                                        <span class="font-semibold">{{ number_format($price->volatility * 100, 1) }}%</span>
                                    </div>
                                </div>
                            </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Recommendations -->
            @if(!empty($recommendations) && !isset($recommendations['message']))
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Hedging Recommendations</h3>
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

            <!-- Scenario Simulation -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Scenario Simulation</h3>
                    <form method="POST" action="{{ route('companies.fuel-hedging.simulate', $company) }}" class="space-y-6">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <x-input-label for="scenario_name" :value="__('Scenario Name')" />
                                <x-text-input id="scenario_name" name="scenarios[0][name]" type="text" 
                                             value="Price Increase" required
                                             class="mt-1 block w-full" />
                            </div>
                            <div>
                                <x-input-label for="market_price" :value="__('Market Price ($/kg)')" />
                                <x-text-input id="market_price" name="scenarios[0][market_price]" type="number" 
                                             value="2.50" min="0.01" step="0.01" required
                                             class="mt-1 block w-full" />
                            </div>
                            <div>
                                <x-input-label for="quantity" :value="__('Quantity (kg)')" />
                                <x-text-input id="quantity" name="scenarios[0][quantity_kg]" type="number" 
                                             value="100000" min="1000" step="1000" required
                                             class="mt-1 block w-full" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <x-input-label for="scenario_name2" :value="__('Scenario Name')" />
                                <x-text-input id="scenario_name2" name="scenarios[1][name]" type="text" 
                                             value="Price Decrease" required
                                             class="mt-1 block w-full" />
                            </div>
                            <div>
                                <x-input-label for="market_price2" :value="__('Market Price ($/kg)')" />
                                <x-text-input id="market_price2" name="scenarios[1][market_price]" type="number" 
                                             value="1.50" min="0.01" step="0.01" required
                                             class="mt-1 block w-full" />
                            </div>
                            <div>
                                <x-input-label for="quantity2" :value="__('Quantity (kg)')" />
                                <x-text-input id="quantity2" name="scenarios[1][quantity_kg]" type="number" 
                                             value="100000" min="1000" step="1000" required
                                             class="mt-1 block w-full" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end">
                            <x-primary-button>
                                {{ __('Run Simulation') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Simulation Results -->
            @if(isset($simulationResults) && !empty($simulationResults))
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Simulation Results</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Scenario</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hedge Price</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Market Price</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Savings</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ROI</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($simulationResults as $result)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $result['scenario'] }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ number_format($result['quantity_kg']) }} kg
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        ${{ number_format($result['hedge_price'], 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        ${{ number_format($result['market_price'], 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <span class="{{ $result['savings'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                            {{ $result['savings'] >= 0 ? '+' : '' }}${{ number_format($result['savings']) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <span class="{{ $result['roi'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                            {{ $result['roi'] >= 0 ? '+' : '' }}{{ number_format($result['roi'], 1) }}%
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            <!-- Historical Performance -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Historical Performance</h3>
                    <div class="text-center py-8 text-gray-500">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Chart Coming Soon</h3>
                        <p class="mt-1 text-sm text-gray-500">Historical performance charts and analytics will be available in future updates.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
