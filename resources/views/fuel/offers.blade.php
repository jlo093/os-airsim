<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Fuel Contract Offers') }} - {{ $company->name }} ({{ $company->iata_code }})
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
                    <div class="text-center">
                        <div class="text-4xl font-bold text-blue-600">{{ $currentPrice->formatted_price }}</div>
                        <div class="text-lg text-gray-600">per tonne</div>
                        @if($currentPrice->price_change_percentage)
                        <div class="mt-2 text-sm {{ $currentPrice->price_change_percentage >= 0 ? 'text-red-600' : 'text-green-600' }}">
                            {{ $currentPrice->price_change_percentage >= 0 ? '+' : '' }}{{ number_format($currentPrice->price_change_percentage, 1) }}% from yesterday
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <!-- Contract Offers -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Available Contract Offers</h3>
                    <p class="text-gray-600 mb-6">Choose a contract length that fits your fuel strategy. Longer contracts offer more price security but at a premium.</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($offers as $offer)
                        <div class="border rounded-lg p-6 hover:shadow-lg transition-shadow">
                            <div class="text-center mb-4">
                                <h4 class="text-xl font-semibold text-gray-900">{{ $offer['label'] }}</h4>
                                <p class="text-sm text-gray-600">{{ $offer['supplier'] }}</p>
                            </div>
                            
                            <div class="space-y-3 mb-6">
                                <div class="text-center">
                                    <div class="text-3xl font-bold text-blue-600">${{ number_format($offer['price_per_ton'], 2) }}</div>
                                    <div class="text-sm text-gray-600">per tonne</div>
                                </div>
                                
                                <div class="text-center">
                                    <div class="text-sm text-gray-600">Contract Period</div>
                                    <div class="font-semibold">{{ $offer['start_date']->format('M d, Y') }} - {{ $offer['end_date']->format('M d, Y') }}</div>
                                </div>
                                
                                @php
                                    $priceDiff = $offer['price_per_ton'] - $currentPrice->price_per_ton;
                                    $priceDiffPercent = ($priceDiff / $currentPrice->price_per_ton) * 100;
                                @endphp
                                
                                <div class="text-center">
                                    <div class="text-sm text-gray-600">vs Market Price</div>
                                    <div class="font-semibold {{ $priceDiff >= 0 ? 'text-red-600' : 'text-green-600' }}">
                                        {{ $priceDiff >= 0 ? '+' : '' }}${{ number_format($priceDiff, 2) }}
                                        ({{ $priceDiffPercent >= 0 ? '+' : '' }}{{ number_format($priceDiffPercent, 1) }}%)
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <p class="text-sm text-gray-600 text-center">{{ $offer['description'] }}</p>
                            </div>
                            
                            <div class="text-center">
                                <a href="{{ route('companies.fuel.create', $company) }}?length={{ $offer['months'] }}" 
                                   class="w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    Select This Offer
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Pricing Strategy Explanation -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Understanding Fuel Contract Pricing</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <h4 class="font-semibold text-gray-900 mb-2">Short-Term (1-3 months)</h4>
                            <p class="text-sm text-gray-600">Discounted pricing for immediate savings. Less price security but lower upfront costs.</p>
                        </div>
                        
                        <div class="text-center">
                            <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h4 class="font-semibold text-gray-900 mb-2">Medium-Term (6-12 months)</h4>
                            <p class="text-sm text-gray-600">Balanced pricing with moderate security. Good for companies with stable operations.</p>
                        </div>
                        
                        <div class="text-center">
                            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                </svg>
                            </div>
                            <h4 class="font-semibold text-gray-900 mb-2">Long-Term (18-24 months)</h4>
                            <p class="text-sm text-gray-600">Premium pricing for maximum security. Ideal for long-term planning and risk management.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Monthly Consumption Estimate -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Monthly Fuel Consumption Estimate</h3>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-600">{{ number_format($monthlyConsumption) }} tonnes</div>
                        <div class="text-lg text-gray-600">estimated monthly consumption</div>
                        <p class="text-sm text-gray-500 mt-2">This estimate is based on your company's current fleet size and typical operations.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
