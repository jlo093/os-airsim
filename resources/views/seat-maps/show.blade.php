<x-app-layout>
    <x-company-nav :company="$company" />

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ $seatMap->name }} - {{ $aircraftBaseType->full_name }}
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Seat map configuration for {{ $aircraftBaseType->full_name }}
                </p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('companies.aircraft-base-types.seat-maps.edit', [$company, $aircraftBaseType, $seatMap]) }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                    Edit
                </a>
                <a href="{{ route('companies.aircraft-base-types.seat-maps.index', [$company, $aircraftBaseType]) }}" 
                   class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                    ← Back to Seat Maps
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Seat Map Overview -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h3 class="text-lg font-medium flex items-center">
                                {{ $seatMap->name }}
                                @if($seatMap->is_default)
                                    <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-200">
                                        Default
                                    </span>
                                @endif
                            </h3>
                            @if($seatMap->description)
                                <p class="text-gray-600 dark:text-gray-400 mt-1">{{ $seatMap->description }}</p>
                            @endif
                        </div>
                        <div class="text-right">
                            <div class="text-3xl font-bold text-blue-600">{{ number_format($seatMap->total_seats) }}</div>
                            <div class="text-sm text-gray-500">Total Seats</div>
                        </div>
                    </div>

                    <!-- Capacity Usage -->
                    <div class="mb-6">
                        <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400 mb-2">
                            <span>Space Utilization</span>
                            <span>{{ number_format($seatMap->total_space_used, 1) }} / {{ number_format($aircraftBaseType->passenger_capacity) }} units</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            @php
                                $percentage = ($seatMap->total_space_used / $aircraftBaseType->passenger_capacity) * 100;
                                $colorClass = $percentage > 100 ? 'bg-red-500' : ($percentage > 90 ? 'bg-yellow-500' : 'bg-blue-500');
                            @endphp
                            <div class="{{ $colorClass }} h-3 rounded-full transition-all duration-300" style="width: {{ min($percentage, 100) }}%"></div>
                        </div>
                        <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            {{ number_format($percentage, 1) }}% capacity used
                        </div>
                    </div>

                    <!-- Class Breakdown -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach($seatMap->seats_by_class as $class => $count)
                            @if($count > 0)
                                <div class="text-center p-4 rounded-lg border border-gray-200 dark:border-gray-700">
                                    @switch($class)
                                        @case('economy')
                                            <div class="w-8 h-8 bg-green-500 rounded-full mx-auto mb-2"></div>
                                            <div class="font-semibold">Economy</div>
                                            @break
                                        @case('premium_economy')
                                            <div class="w-8 h-8 bg-blue-500 rounded-full mx-auto mb-2"></div>
                                            <div class="font-semibold">Premium Economy</div>
                                            @break
                                        @case('business')
                                            <div class="w-8 h-8 bg-purple-500 rounded-full mx-auto mb-2"></div>
                                            <div class="font-semibold">Business</div>
                                            @break
                                        @case('first')
                                            <div class="w-8 h-8 bg-yellow-500 rounded-full mx-auto mb-2"></div>
                                            <div class="font-semibold">First</div>
                                            @break
                                    @endswitch
                                    <div class="text-2xl font-bold">{{ number_format($count) }}</div>
                                    <div class="text-xs text-gray-500">seats</div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Detailed Seat Configuration -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-medium mb-4">Seat Configuration Details</h3>
                    
                    <div class="space-y-4">
                        @foreach($seatMap->configurations as $config)
                            <div class="flex items-center justify-between p-4 border border-gray-200 dark:border-gray-700 rounded-lg">
                                <div class="flex items-center space-x-4">
                                    @switch($config->seatType->class)
                                        @case('economy')
                                            <span class="w-4 h-4 bg-green-500 rounded-full"></span>
                                            @break
                                        @case('premium_economy')
                                            <span class="w-4 h-4 bg-blue-500 rounded-full"></span>
                                            @break
                                        @case('business')
                                            <span class="w-4 h-4 bg-purple-500 rounded-full"></span>
                                            @break
                                        @case('first')
                                            <span class="w-4 h-4 bg-yellow-500 rounded-full"></span>
                                            @break
                                    @endswitch
                                    
                                    <div>
                                        <div class="font-medium">{{ $config->seatType->name }}</div>
                                        <div class="text-sm text-gray-600 dark:text-gray-400">{{ $config->seatType->description }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">
                                            Space factor: {{ $config->seatType->space_factor }}x • 
                                            Revenue multiplier: {{ $config->seatType->price_multiplier }}x
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="text-right">
                                    <div class="text-xl font-bold">{{ number_format($config->seat_count) }}</div>
                                    <div class="text-sm text-gray-500">seats</div>
                                    <div class="text-xs text-gray-400">
                                        {{ number_format($config->total_space, 1) }} space units
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Aircraft Using This Configuration -->
            @php
                $aircraftUsingThisMap = $seatMap->aircraft()->with(['baseType.manufacturer', 'currentAirport'])->get();
            @endphp
            
            @if($aircraftUsingThisMap->count() > 0)
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-medium mb-4">Aircraft Using This Configuration ({{ $aircraftUsingThisMap->count() }})</h3>
                        
                        <div class="space-y-3">
                            @foreach($aircraftUsingThisMap as $aircraft)
                                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                    <div>
                                        <div class="font-medium">{{ $aircraft->registration }}</div>
                                        <div class="text-sm text-gray-600 dark:text-gray-400">
                                            {{ $aircraft->currentAirport->name }} ({{ $aircraft->currentAirport->iata_code }})
                                        </div>
                                    </div>
                                    <div class="text-sm">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                            {{ $aircraft->status === 'on_ground' ? 'bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-200' : 'bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-200' }}">
                                            {{ ucfirst(str_replace('_', ' ', $aircraft->status)) }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Actions -->
            <div class="flex justify-between">
                <div>
                    @if($aircraftUsingThisMap->count() === 0)
                        <form method="POST" action="{{ route('companies.aircraft-base-types.seat-maps.destroy', [$company, $aircraftBaseType, $seatMap]) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    onclick="return confirm('Are you sure you want to delete this seat map? This action cannot be undone.')"
                                    class="px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700">
                                Delete Seat Map
                            </button>
                        </form>
                    @else
                        <div class="text-sm text-gray-500 dark:text-gray-400">
                            Cannot delete: {{ $aircraftUsingThisMap->count() }} aircraft currently using this configuration
                        </div>
                    @endif
                </div>
                
                <a href="{{ route('companies.aircraft-base-types.seat-maps.edit', [$company, $aircraftBaseType, $seatMap]) }}" 
                   class="px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                    Edit Configuration
                </a>
            </div>
        </div>
    </div>
</x-app-layout>