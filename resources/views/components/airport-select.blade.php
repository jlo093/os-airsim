@props([
    'name',
    'id' => null,
    'value' => '',
    'placeholder' => 'Search airports...',
    'required' => false,
    'class' => '',
    'airports' => [],
    'showLabel' => true,
    'label' => 'Airport',
    'hubAirportId' => null
])

@php
    $id = $id ?? $name;
    $airports = $airports instanceof \Illuminate\Support\Collection ? $airports : collect($airports);
@endphp

<div class="relative" x-data="airportSelect('{{ $id }}', {{ $airports->toJson() }}, {{ $hubAirportId ? $hubAirportId : 'null' }})">
    @if($showLabel)
        <label for="{{ $id }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
            {{ $label }}
        </label>
    @endif
    
    <div class="relative">
        <input
            type="text"
            id="{{ $id }}_search"
            placeholder="{{ $placeholder }}"
            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 {{ $class }}"
            x-model="searchTerm"
            @input="filterAirports()"
            @focus="showDropdown = true"
            @click.away="showDropdown = false"
            autocomplete="off"
        >
        
        <input 
            type="hidden" 
            name="{{ $name }}" 
            id="{{ $id }}" 
            value="{{ $value }}"
            {{ $required ? 'required' : '' }}
        >
        
        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </div>
    </div>
    
    <!-- Dropdown -->
    <div
        x-show="showDropdown && filteredAirports.length > 0"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 transform scale-95"
        x-transition:enter-end="opacity-100 transform scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 transform scale-100"
        x-transition:leave-end="opacity-0 transform scale-95"
        class="absolute z-50 w-full mt-1 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-md shadow-lg max-h-60 overflow-auto"
        style="display: none;"
    >
        <template x-for="airport in filteredAirports" :key="airport.id">
            <div
                class="px-3 py-2 cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-700 border-b border-gray-200 dark:border-gray-600 last:border-b-0"
                @click="selectAirport(airport)"
            >
                <div class="flex items-center justify-between">
                    <span x-text="airport.iata_code + ' - ' + airport.name + (airport.city ? ' (' + airport.city + ', ' + airport.country.name + ')' : '')"></span>
                    <span
                        x-show="hubAirportId && airport.id == hubAirportId"
                        class="ml-2 px-2 py-0.5 text-xs font-semibold rounded bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200"
                    >HUB</span>
                </div>
            </div>
        </template>
    </div>

    <!-- Minimum characters message -->
    <div
        x-show="showDropdown && searchTerm.length > 0 && searchTerm.length < 3"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 transform scale-95"
        x-transition:enter-end="opacity-100 transform scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 transform scale-100"
        x-transition:leave-end="opacity-0 transform scale-95"
        class="absolute z-50 w-full mt-1 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-md shadow-lg px-3 py-2"
        style="display: none;"
    >
        <p class="text-sm text-gray-500 dark:text-gray-400">Type at least 3 characters to search...</p>
    </div>
    
    <!-- Selected airport display -->
    <div x-show="selectedAirport" class="mt-2 p-2 bg-gray-50 dark:bg-gray-700 rounded-md" style="display: none;">
        <div class="text-sm text-gray-600 dark:text-gray-400">
            <span class="font-medium">Selected:</span>
            <span x-text="selectedAirport ? selectedAirport.iata_code + ' - ' + selectedAirport.name + (selectedAirport.city ? ' (' + selectedAirport.city + ', ' + selectedAirport.country.name + ')' : '') : ''"></span>
        </div>
    </div>
</div>

<script>
function airportSelect(id, airports, hubAirportId) {
    return {
        searchTerm: '',
        selectedAirport: null,
        showDropdown: false,
        airports: airports,
        filteredAirports: [],
        hubAirportId: hubAirportId,

        init() {
            // Set initial value if provided
            if (this.airports.length > 0 && '{{ $value }}') {
                const initialAirport = this.airports.find(a => a.id == '{{ $value }}');
                if (initialAirport) {
                    this.selectedAirport = initialAirport;
                    this.searchTerm = initialAirport.iata_code + ' - ' + initialAirport.name;
                }
            }
        },

        filterAirports() {
            // Require at least 3 characters before showing results
            if (!this.searchTerm.trim() || this.searchTerm.trim().length < 3) {
                this.filteredAirports = [];
                return;
            }

            const searchLower = this.searchTerm.toLowerCase();
            this.filteredAirports = this.airports.filter(airport =>
                airport.iata_code.toLowerCase().includes(searchLower) ||
                airport.name.toLowerCase().includes(searchLower) ||
                (airport.city && airport.city.toLowerCase().includes(searchLower)) ||
                (airport.country && airport.country.name.toLowerCase().includes(searchLower))
            );
        },

        selectAirport(airport) {
            this.selectedAirport = airport;
            this.searchTerm = airport.iata_code + ' - ' + airport.name;
            this.showDropdown = false;

            // Update hidden input
            document.getElementById(id).value = airport.id;

            // Trigger change event for form validation
            document.getElementById(id).dispatchEvent(new Event('change', { bubbles: true }));
        }
    }
}
</script>

