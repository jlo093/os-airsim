<x-app-layout>
    <x-company-nav :company="$company" />

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Weekly Financial Summary - {{ $company->name }}
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Current week versus last week with trends
                </p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('companies.financials.bank-statement', $company) }}" class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                    Transactions
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- KPI Cards -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <p class="text-sm text-gray-500 dark:text-gray-400">Income (This Week)</p>
                                <div class="flex items-baseline space-x-2">
                                    <p class="text-2xl font-bold text-green-700 dark:text-green-300">${{ number_format($currentWeek['income'], 2) }}</p>
                                    @php $chg = $changes['income']; @endphp
                                    @if($chg === null)
                                        <span class="text-xs text-gray-500">n/a</span>
                                    @else
                                        <span class="text-xs {{ $chg >= 0 ? 'text-green-600' : 'text-red-600' }}">{{ $chg >= 0 ? '▲' : '▼' }} {{ number_format($chg, 1) }}%</span>
                                    @endif
                                </div>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Last week: ${{ number_format($lastWeek['income'], 2) }}</p>
                            </div>
                        </div>
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <p class="text-sm text-gray-500 dark:text-gray-400">Expenses (This Week)</p>
                                <div class="flex items-baseline space-x-2">
                                    <p class="text-2xl font-bold text-red-700 dark:text-red-300">${{ number_format($currentWeek['expenses'], 2) }}</p>
                                    @php $chg = $changes['expenses']; @endphp
                                    @if($chg === null)
                                        <span class="text-xs text-gray-500">n/a</span>
                                    @else
                                        <span class="text-xs {{ $chg <= 0 ? 'text-green-600' : 'text-red-600' }}">{{ $chg <= 0 ? '▼' : '▲' }} {{ number_format(abs($chg), 1) }}%</span>
                                    @endif
                                </div>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Last week: ${{ number_format($lastWeek['expenses'], 2) }}</p>
                            </div>
                        </div>
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <p class="text-sm text-gray-500 dark:text-gray-400">Net Result (This Week)</p>
                                <div class="flex items-baseline space-x-2">
                                    <p class="text-2xl font-bold {{ $currentWeek['net'] >= 0 ? 'text-green-700 dark:text-green-300' : 'text-red-700 dark:text-red-300' }}">${{ number_format($currentWeek['net'], 2) }}</p>
                                    @php $chg = $changes['net']; @endphp
                                    @if($chg === null)
                                        <span class="text-xs text-gray-500">n/a</span>
                                    @else
                                        <span class="text-xs {{ $chg >= 0 ? 'text-green-600' : 'text-red-600' }}">{{ $chg >= 0 ? '▲' : '▼' }} {{ number_format($chg, 1) }}%</span>
                                    @endif
                                </div>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Last week: ${{ number_format($lastWeek['net'], 2) }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Expense breakdown comparison -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-medium mb-4">Top Expense Categories</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <h4 class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">This Week</h4>
                                    <ul class="space-y-2">
                                        @forelse($currentExpenseByCategory as $row)
                                            <li class="flex justify-between text-sm">
                                                <span>{{ ucwords(str_replace('_', ' ', $row->category)) }}</span>
                                                <span class="font-medium">${{ number_format($row->total, 2) }}</span>
                                            </li>
                                        @empty
                                            <li class="text-sm text-gray-500">No expenses yet.</li>
                                        @endforelse
                                    </ul>
                                </div>
                                <div>
                                    <h4 class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">Last Week</h4>
                                    <ul class="space-y-2">
                                        @forelse($lastExpenseByCategory as $row)
                                            <li class="flex justify-between text-sm">
                                                <span>{{ ucwords(str_replace('_', ' ', $row->category)) }}</span>
                                                <span class="font-medium">${{ number_format($row->total, 2) }}</span>
                                            </li>
                                        @empty
                                            <li class="text-sm text-gray-500">No expenses.</li>
                                        @endforelse
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Context card -->
                <div class="space-y-6">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-medium">Period</h3>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                This week: {{ $currentWeek['start']->format('M j') }} – {{ $currentWeek['end']->format('M j') }}
                            </p>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                Last week: {{ $lastWeek['start']->format('M j') }} – {{ $lastWeek['end']->format('M j') }}
                            </p>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-medium">Quick Links</h3>
                            <div class="mt-2 space-y-2">
                                <a class="block text-sm text-blue-600 hover:underline" href="{{ route('companies.financials.bank-statement', $company) }}">View Transactions</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>



