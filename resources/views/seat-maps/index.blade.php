<x-app-layout>
    <x-company-nav :company="$company" />

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Seat Maps - {{ $aircraftBaseType->full_name }}
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Manage seat configurations for {{ $aircraftBaseType->full_name }}
                </p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('companies.aircraft-base-types.seat-maps.create', [$company, $aircraftBaseType]) }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                    + Create Seat Map
                </a>
                <a href="{{ route('companies.fleet.index', $company) }}" 
                   class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                    ← Back to Fleet
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if($seatMaps->count() > 0)
                        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                            @foreach($seatMaps as $seatMap)
                                <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-6 {{ $seatMap->is_default ? 'ring-2 ring-blue-500' : '' }}">
                                    <div class="flex justify-between items-start mb-4">
                                        <div>
                                            <h3 class="text-lg font-semibold">{{ $seatMap->name }}</h3>
                                            @if($seatMap->is_default)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-200">
                                                    Default
                                                </span>
                                            @endif
                                        </div>
                                        <div class="text-right">
                                            <div class="text-2xl font-bold text-blue-600">{{ $seatMap->total_seats }}</div>
                                            <div class="text-xs text-gray-500">seats</div>
                                        </div>
                                    </div>

                                    @if($seatMap->description)
                                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">{{ $seatMap->description }}</p>
                                    @endif

                                    <div class="space-y-2 mb-4">
                                        @foreach($seatMap->configurations as $config)
                                            <div class="flex justify-between items-center text-sm">
                                                <span class="flex items-center">
                                                    @switch($config->seatType->class)
                                                        @case('economy')
                                                            <span class="w-3 h-3 bg-green-500 rounded-full mr-2"></span>
                                                            @break
                                                        @case('premium_economy')
                                                            <span class="w-3 h-3 bg-blue-500 rounded-full mr-2"></span>
                                                            @break
                                                        @case('business')
                                                            <span class="w-3 h-3 bg-purple-500 rounded-full mr-2"></span>
                                                            @break
                                                        @case('first')
                                                            <span class="w-3 h-3 bg-yellow-500 rounded-full mr-2"></span>
                                                            @break
                                                    @endswitch
                                                    {{ $config->seatType->name }}
                                                </span>
                                                <span class="font-medium">{{ $config->seat_count }}</span>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="flex space-x-2">
                                        <a href="{{ route('companies.aircraft-base-types.seat-maps.show', [$company, $aircraftBaseType, $seatMap]) }}" 
                                           class="flex-1 text-center px-3 py-2 text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded hover:bg-gray-200 dark:hover:bg-gray-600">
                                            View
                                        </a>
                                        <a href="{{ route('companies.aircraft-base-types.seat-maps.edit', [$company, $aircraftBaseType, $seatMap]) }}" 
                                           class="flex-1 text-center px-3 py-2 text-sm bg-blue-100 dark:bg-blue-800 text-blue-700 dark:text-blue-200 rounded hover:bg-blue-200 dark:hover:bg-blue-700">
                                            Edit
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.79 4 8.5 4s8.5-1.79 8.5-4V7c0-2.21-3.79-4-8.5-4S4 4.79 4 7z"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">No seat maps defined</h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Create seat map configurations for this aircraft type.</p>
                            <div class="mt-6">
                                <a href="{{ route('companies.aircraft-base-types.seat-maps.create', [$company, $aircraftBaseType]) }}" 
                                   class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                                    Create First Seat Map
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>