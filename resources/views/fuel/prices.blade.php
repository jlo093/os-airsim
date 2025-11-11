<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Fuel Price History') }} - {{ $company->name }} ({{ $company->iata_code }})
        </h2>
    </x-slot>

    <x-company-nav :company="$company" />

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Current Price Summary -->
            @if($currentPrice)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Current Market Price</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <div class="text-sm text-blue-600">Current Price</div>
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
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <div class="text-sm text-purple-600">Last Updated</div>
                            <div class="text-lg font-bold text-purple-800">{{ $currentPrice->price_date->format('M d, Y') }}</div>
                            <div class="text-sm text-gray-600">{{ $currentPrice->source ?? 'Market Data' }}</div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Price Chart -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Price History (Last 12 Months)</h3>
                    <div class="h-96 bg-gray-50 rounded-lg flex items-center justify-center">
                        <div class="text-center">
                            <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            <p class="text-gray-500">Price chart visualization will be implemented here</p>
                            <p class="text-sm text-gray-400">Showing {{ $priceHistory->count() }} data points</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Price Statistics -->
            @if($priceHistory->isNotEmpty())
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Price Statistics</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        @php
                            $prices = $priceHistory->pluck('price_per_ton')->toArray();
                            $minPrice = min($prices);
                            $maxPrice = max($prices);
                            $avgPrice = array_sum($prices) / count($prices);
                            $currentPriceValue = $currentPrice ? $currentPrice->price_per_ton : 0;
                            $priceRange = $maxPrice - $minPrice;
                        @endphp
                        
                        <div class="bg-red-50 p-4 rounded-lg">
                            <div class="text-sm text-red-600">Lowest Price</div>
                            <div class="text-2xl font-bold text-red-800">${{ number_format($minPrice, 2) }}</div>
                            <div class="text-sm text-gray-600">per tonne</div>
                        </div>
                        
                        <div class="bg-green-50 p-4 rounded-lg">
                            <div class="text-sm text-green-600">Highest Price</div>
                            <div class="text-2xl font-bold text-green-800">${{ number_format($maxPrice, 2) }}</div>
                            <div class="text-sm text-gray-600">per tonne</div>
                        </div>
                        
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <div class="text-sm text-blue-600">Average Price</div>
                            <div class="text-2xl font-bold text-blue-800">${{ number_format($avgPrice, 2) }}</div>
                            <div class="text-sm text-gray-600">per tonne</div>
                        </div>
                        
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <div class="text-sm text-yellow-600">Price Range</div>
                            <div class="text-2xl font-bold text-yellow-800">${{ number_format($priceRange, 2) }}</div>
                            <div class="text-sm text-gray-600">volatility</div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Recent Price Changes -->
            @if($priceHistory->count() >= 2)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Recent Price Changes</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Change</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">% Change</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Trend</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($priceHistory->take(10) as $price)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $price->price_date->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        ${{ number_format($price->price_per_ton, 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if($price->price_change !== null)
                                            <span class="{{ $price->price_change >= 0 ? 'text-red-600' : 'text-green-600' }}">
                                                {{ $price->formatted_price_change }}
                                            </span>
                                        @else
                                            <span class="text-gray-500">N/A</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if($price->price_change_percentage !== null)
                                            <span class="{{ $price->price_change_percentage >= 0 ? 'text-red-600' : 'text-green-600' }}">
                                                {{ $price->price_change_percentage >= 0 ? '+' : '' }}{{ number_format($price->price_change_percentage, 1) }}%
                                            </span>
                                        @else
                                            <span class="text-gray-500">N/A</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if($price->price_change !== null)
                                            @if($price->price_change > 0)
                                                <span class="text-red-600">↗ Rising</span>
                                            @elseif($price->price_change < 0)
                                                <span class="text-green-600">↘ Falling</span>
                                            @else
                                                <span class="text-gray-600">→ Stable</span>
                                            @endif
                                        @else
                                            <span class="text-gray-500">N/A</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            <!-- Price Analysis -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Price Analysis</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-3">Current Market Position</h4>
                            <div class="space-y-3">
                                @if($currentPrice && $priceHistory->isNotEmpty())
                                    @php
                                        $recentPrices = $priceHistory->take(30)->pluck('price_per_ton')->toArray();
                                        $recentAvg = array_sum($recentPrices) / count($recentPrices);
                                        $currentVsRecent = (($currentPrice->price_per_ton - $recentAvg) / $recentAvg) * 100;
                                    @endphp
                                    
                                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                                        <span class="text-gray-600">vs 30-day average:</span>
                                        <span class="font-semibold {{ $currentVsRecent >= 0 ? 'text-red-600' : 'text-green-600' }}">
                                            {{ $currentVsRecent >= 0 ? '+' : '' }}{{ number_format($currentVsRecent, 1) }}%
                                        </span>
                                    </div>
                                    
                                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                                        <span class="text-gray-600">vs 12-month average:</span>
                                        @php
                                            $allPrices = $priceHistory->pluck('price_per_ton')->toArray();
                                            $allAvg = array_sum($allPrices) / count($allPrices);
                                            $currentVsAll = (($currentPrice->price_per_ton - $allAvg) / $allAvg) * 100;
                                        @endphp
                                        <span class="font-semibold {{ $currentVsAll >= 0 ? 'text-red-600' : 'text-green-600' }}">
                                            {{ $currentVsAll >= 0 ? '+' : '' }}{{ number_format($currentVsAll, 1) }}%
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-3">Market Insights</h4>
                            <div class="space-y-3">
                                @if($trend > 0.05)
                                    <div class="p-3 bg-red-50 border border-red-200 rounded-lg">
                                        <div class="text-red-800 font-medium">↗ Prices are rising</div>
                                        <div class="text-red-600 text-sm">Consider longer-term contracts for price security</div>
                                    </div>
                                @elseif($trend < -0.05)
                                    <div class="p-3 bg-green-50 border border-green-200 rounded-lg">
                                        <div class="text-green-800 font-medium">↘ Prices are falling</div>
                                        <div class="text-green-600 text-sm">Short-term contracts may offer better value</div>
                                    </div>
                                @else
                                    <div class="p-3 bg-blue-50 border border-blue-200 rounded-lg">
                                        <div class="text-blue-800 font-medium">→ Prices are stable</div>
                                        <div class="text-blue-600 text-sm">Any contract length offers good value</div>
                                    </div>
                                @endif
                                
                                @if($priceHistory->count() >= 2)
                                    @php
                                        $recentVolatility = 0;
                                        if(count($prices) > 1) {
                                            $mean = array_sum($prices) / count($prices);
                                            $variance = array_sum(array_map(function($x) use ($mean) { return pow($x - $mean, 2); }, $prices)) / count($prices);
                                            $recentVolatility = sqrt($variance);
                                        }
                                    @endphp
                                    
                                    <div class="p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                                        <div class="text-yellow-800 font-medium">📊 Market Volatility</div>
                                        <div class="text-yellow-600 text-sm">
                                            @if($recentVolatility > 50)
                                                High volatility - consider hedging strategies
                                            @elseif($recentVolatility > 20)
                                                Moderate volatility - standard contracts suitable
                                            @else
                                                Low volatility - stable pricing environment
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
