<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Flight Operations Control Center') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Welcome & Balance -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-medium">Welcome to AirSim, {{ auth()->user()->name }}!</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Manage your airline empire</p>
                        </div>
                        <div class="flex gap-6">
                            <div class="text-right">
                                <p class="text-sm text-gray-600 dark:text-gray-400">Your Balance</p>
                                <p class="text-2xl font-bold text-green-600 dark:text-green-400">
                                    ${{ number_format(auth()->user()->balance, 2) }}
                                </p>
                            </div>
                            <div class="text-right border-l border-gray-300 dark:border-gray-600 pl-6">
                                <p class="text-sm text-gray-600 dark:text-gray-400">Credits</p>
                                <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                                    {{ number_format(auth()->user()->credits, 2) }}
                                </p>
                                <a href="{{ route('credits.index') }}" class="text-xs text-blue-600 dark:text-blue-400 hover:underline">
                                    Buy More
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Companies Section -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium">Your Airlines</h3>
                        <a href="{{ route('companies.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                            + Incorporate New Airline
                        </a>
                    </div>
                    
                    @if(auth()->user()->companies->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach(auth()->user()->companies as $company)
                                <a href="{{ route('companies.show', $company) }}" class="block border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:border-blue-300 dark:hover:border-blue-600 hover:shadow-md transition-all duration-200 group">
                                    <div class="flex justify-between items-start mb-2">
                                        <h4 class="font-semibold text-lg group-hover:text-blue-600 dark:group-hover:text-blue-400">
                                            {{ $company->name }} 
                                            <span class="text-sm font-mono bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded ml-2">{{ $company->iata_code }}</span>
                                        </h4>
                                        <svg class="w-5 h-5 text-gray-400 group-hover:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </div>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">
                                        Base: {{ $company->homeAirport->name }} ({{ $company->homeAirport->iata_code }})
                                    </p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">
                                        {{ $company->homeAirport->city }}, {{ $company->homeAirport->country->name }}
                                    </p>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <p class="text-xs text-gray-500 dark:text-gray-500 uppercase tracking-wide">Capital</p>
                                            <p class="text-sm font-medium">${{ number_format($company->capital, 2) }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500 dark:text-gray-500 uppercase tracking-wide">Balance</p>
                                            <p class="text-sm font-medium text-green-600 dark:text-green-400">${{ number_format($company->balance, 2) }}</p>
                                        </div>
                                    </div>
                                    <div class="mt-3 pt-3 border-t border-gray-100 dark:border-gray-700">
                                        <p class="text-xs text-blue-600 dark:text-blue-400 group-hover:text-blue-700 dark:group-hover:text-blue-300">
                                            Click to manage this airline →
                                        </p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M34 40h10v-4a6 6 0 00-10.712-3.714M34 40H14m20 0v-4a9.971 9.971 0 00-.712-3.714M14 40H4v-4a6 6 0 0110.713-3.714M14 40v-4c0-1.313.253-2.566.713-3.714m0 0A9.971 9.971 0 0122 34c3.292 0 6.24 1.592 8.087 4.046"/>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">No airlines yet</h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Get started by incorporating your first airline company.</p>
                            <div class="mt-6">
                                <a href="{{ route('companies.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                    Incorporate Your First Airline
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
