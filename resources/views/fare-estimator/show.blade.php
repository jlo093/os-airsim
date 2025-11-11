<x-app-layout>
    <x-company-nav :company="$company" />

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Fare Estimate: {{ $estimates['route_info']['flight_number'] }}
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    {{ $estimates['route_info']['origin'] }} → {{ $estimates['route_info']['destination'] }}
                    ({{ number_format($estimates['route_info']['distance_nm']) }} nm, {{ floor($estimates['route_info']['duration_minutes'] / 60) }}h {{ $estimates['route_info']['duration_minutes'] % 60 }}m)
                </p>
            </div>
            <a href="{{ route('fare-estimator.index', $company) }}" class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                ← Back to Routes
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Route Info -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-medium mb-4">Route Information</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Aircraft</p>
                            <p class="font-medium">{{ $estimates['route_info']['aircraft'] }}</p>
                            <p class="text-xs text-gray-500">{{ $estimates['route_info']['registration'] }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Total Seats</p>
                            <p class="font-medium">{{ $estimates['seat_configuration']['total_seats'] }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Seat Configuration</p>
                            <div class="text-sm">
                                @foreach($estimates['seat_configuration']['by_class'] as $classType => $classInfo)
                                    <p class="text-gray-700 dark:text-gray-300">
                                        {{ $classInfo['class_name'] }}: {{ $classInfo['seats'] }}
                                    </p>
                                @endforeach
                            </div>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Ownership</p>
                            <p class="font-medium">{{ ucfirst($route->aircraft->ownership_type) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cost Breakdown -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-medium mb-4">Cost Breakdown per Flight</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead>
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Cost Component</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Amount</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">% of Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                <tr>
                                    <td class="px-4 py-2">Fuel</td>
                                    <td class="px-4 py-2 text-right font-medium">${{ number_format($estimates['costs']['fuel'], 2) }}</td>
                                    <td class="px-4 py-2 text-right text-sm text-gray-600 dark:text-gray-400">
                                        {{ round(($estimates['costs']['fuel'] / $estimates['costs']['total']) * 100, 1) }}%
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-2">Crew</td>
                                    <td class="px-4 py-2 text-right font-medium">${{ number_format($estimates['costs']['crew'], 2) }}</td>
                                    <td class="px-4 py-2 text-right text-sm text-gray-600 dark:text-gray-400">
                                        {{ round(($estimates['costs']['crew'] / $estimates['costs']['total']) * 100, 1) }}%
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-2">Maintenance</td>
                                    <td class="px-4 py-2 text-right font-medium">${{ number_format($estimates['costs']['maintenance'], 2) }}</td>
                                    <td class="px-4 py-2 text-right text-sm text-gray-600 dark:text-gray-400">
                                        {{ round(($estimates['costs']['maintenance'] / $estimates['costs']['total']) * 100, 1) }}%
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-2">
                                        Airport Fees
                                        <div class="text-xs text-gray-500 mt-1">
                                            <div>Takeoff: ${{ number_format($estimates['costs']['airport_fees']['takeoff'], 2) }}</div>
                                            <div>Landing: ${{ number_format($estimates['costs']['airport_fees']['landing'], 2) }}</div>
                                            <div>Parking: ${{ number_format($estimates['costs']['airport_fees']['parking'], 2) }}</div>
                                            <div>Passenger Facility: ${{ number_format($estimates['costs']['airport_fees']['passenger_facility'], 2) }}</div>
                                            <div>Security: ${{ number_format($estimates['costs']['airport_fees']['security'], 2) }}</div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-2 text-right font-medium">${{ number_format($estimates['costs']['airport_fees']['total'], 2) }}</td>
                                    <td class="px-4 py-2 text-right text-sm text-gray-600 dark:text-gray-400">
                                        {{ round(($estimates['costs']['airport_fees']['total'] / $estimates['costs']['total']) * 100, 1) }}%
                                    </td>
                                </tr>
                                @if($estimates['costs']['lease'] > 0)
                                    <tr>
                                        <td class="px-4 py-2">
                                            Lease Payment
                                            <div class="text-xs text-gray-500 mt-1">
                                                Based on 70% utilization (~5 flights/week)
                                            </div>
                                        </td>
                                        <td class="px-4 py-2 text-right font-medium">${{ number_format($estimates['costs']['lease'], 2) }}</td>
                                        <td class="px-4 py-2 text-right text-sm text-gray-600 dark:text-gray-400">
                                            {{ round(($estimates['costs']['lease'] / $estimates['costs']['total']) * 100, 1) }}%
                                        </td>
                                    </tr>
                                @endif
                                <tr class="bg-gray-50 dark:bg-gray-700">
                                    <td class="px-4 py-2 font-bold">Total Cost</td>
                                    <td class="px-4 py-2 text-right font-bold text-lg">${{ number_format($estimates['costs']['total'], 2) }}</td>
                                    <td class="px-4 py-2 text-right font-bold">100%</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Break-Even Fares by Load Factor -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-medium mb-2">Break-Even Fares by Load Factor</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                        Minimum fares required to cover all costs at different passenger loads
                    </p>

                    <div class="space-y-4">
                        @foreach($estimates['break_even_fares'] as $loadFactor => $fareData)
                            <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                                <div class="flex items-center justify-between mb-3">
                                    <h4 class="text-md font-semibold">{{ $loadFactor }}% Load Factor</h4>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">
                                        {{ $fareData['passengers'] }} passengers
                                    </span>
                                </div>

                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                        <thead>
                                            <tr>
                                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Class</th>
                                                <th class="px-3 py-2 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Seats Used</th>
                                                <th class="px-3 py-2 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Fare</th>
                                                <th class="px-3 py-2 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Revenue</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                            @foreach($fareData['by_class'] as $classType => $classData)
                                                <tr>
                                                    <td class="px-3 py-2 font-medium">{{ ucfirst($classType) }}</td>
                                                    <td class="px-3 py-2 text-right">{{ $classData['seats_occupied'] }} / {{ $classData['seats_total'] }}</td>
                                                    <td class="px-3 py-2 text-right font-bold text-green-600 dark:text-green-400">
                                                        ${{ number_format($classData['fare'], 2) }}
                                                    </td>
                                                    <td class="px-3 py-2 text-right">${{ number_format($classData['revenue'], 2) }}</td>
                                                </tr>
                                            @endforeach
                                            <tr class="bg-gray-50 dark:bg-gray-700">
                                                <td colspan="3" class="px-3 py-2 font-semibold">Total Revenue</td>
                                                <td class="px-3 py-2 text-right font-bold">${{ number_format($fareData['total_revenue'], 2) }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Price Suggestions with Margins -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-medium mb-2">Recommended Prices (70% Load Factor)</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                        Suggested fares with profit margins applied to break-even prices
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        @foreach($estimates['price_suggestions'] as $margin => $suggestionData)
                            <div class="border-2 border-blue-200 dark:border-blue-700 rounded-lg p-4 {{ $margin == 10 ? 'bg-blue-50 dark:bg-blue-900/20' : '' }}">
                                <div class="flex items-center justify-between mb-3">
                                    <h4 class="text-lg font-bold text-blue-600 dark:text-blue-400">+{{ $margin }}% Margin</h4>
                                    @if($margin == 10)
                                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-600 text-white">
                                            Recommended
                                        </span>
                                    @endif
                                </div>

                                <div class="space-y-2">
                                    @foreach($suggestionData['by_class'] as $classType => $classData)
                                        <div class="flex justify-between items-center py-2 border-b border-gray-200 dark:border-gray-700 last:border-0">
                                            <span class="text-sm font-medium">{{ ucfirst($classType) }}</span>
                                            <span class="text-lg font-bold text-green-600 dark:text-green-400">
                                                ${{ number_format($classData['fare'], 2) }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="mt-3 pt-3 border-t border-gray-200 dark:border-gray-700">
                                    <div class="flex justify-between items-center">
                                        <span class="text-xs text-gray-600 dark:text-gray-400">Total Revenue</span>
                                        <span class="font-bold">${{ number_format($suggestionData['total_revenue'], 2) }}</span>
                                    </div>
                                    <div class="flex justify-between items-center mt-1">
                                        <span class="text-xs text-gray-600 dark:text-gray-400">Profit</span>
                                        <span class="font-bold text-green-600 dark:text-green-400">
                                            ${{ number_format($suggestionData['total_revenue'] - $estimates['costs']['total'], 2) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Notes -->
            <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-md p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-yellow-800 dark:text-yellow-200">
                            Important Notes
                        </h3>
                        <div class="mt-2 text-sm text-yellow-700 dark:text-yellow-300">
                            <ul class="list-disc list-inside space-y-1">
                                <li>These are estimates based on current costs and assumed 70% utilization for leased aircraft</li>
                                <li>Class fare multipliers: First (3x), Business (2x), Premium Economy (1.3x), Economy (1x)</li>
                                <li>Actual demand and competition should also influence your final pricing</li>
                                <li>Consider seasonal variations and route popularity when setting fares</li>
                                <li>Monitor competitor prices and adjust accordingly</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
