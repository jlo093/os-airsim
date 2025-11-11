<x-app-layout>
    <x-company-nav :company="$company" />

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Maintenance Management
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Manage your aircraft maintenance providers and monitor fleet maintenance status for {{ $company->name }}
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 rounded-md p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 bg-red-50 border border-red-200 rounded-md p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-1 gap-8">
        <!-- Maintenance Provider Selection -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-900">Maintenance Provider</h2>
                <p class="mt-1 text-sm text-gray-600">Select and manage your aircraft maintenance provider.</p>
            </div>

            <div class="p-6">
                @if($currentProvider)
                    <!-- Current Provider Display -->
                    <div class="mb-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-medium text-blue-900">Current Provider</h3>
                                <p class="text-lg font-semibold text-blue-800">{{ $currentProvider->name }}</p>
                                <p class="text-sm text-blue-700 mt-1">{{ $currentProvider->description }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-blue-600">Rate: ${{ number_format($currentProvider->maintenance_reserve_rate_per_hour, 2) }}/hour</p>
                                @if($currentSelection)
                                    <p class="text-xs text-blue-500 mt-1">
                                        Expires: {{ $currentSelection->expires_at->format('M j, Y') }}
                                        ({{ $currentSelection->getDaysRemaining() }} days)
                                    </p>
                                @endif
                            </div>
                        </div>

                        @if($currentSelection && $currentSelection->canChangeSelection())
                            <div class="mt-4">
                                <form method="POST" action="{{ route('companies.maintenance.extend-selection', $company) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-sm text-blue-600 hover:text-blue-800 underline">
                                        Extend selection for another 4 weeks
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @else
                    <!-- No Provider Selected -->
                    <div class="mb-6 p-4 bg-yellow-50 rounded-lg border border-yellow-200">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-yellow-800">No Maintenance Provider Selected</h3>
                                <p class="text-sm text-yellow-700 mt-1">Using default provider. Select a provider to customize your maintenance costs.</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Tab Navigation -->
                <div x-data="{ activeTab: 'providers' }" class="space-y-6">
                    <div class="border-b border-gray-200 dark:border-gray-700">
                        <nav class="-mb-px flex space-x-8">
                            <button
                                @click="activeTab = 'providers'"
                                data-tab="providers"
                                :class="activeTab === 'providers' ? 'border-blue-500 text-blue-600 dark:text-blue-400' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300'"
                                class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm flex items-center"
                            >
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                Maintenance Providers
                                @if(!$currentProvider)
                                    <span class="ml-2 bg-red-100 text-red-800 text-xs px-2 py-0.5 rounded-full">
                                        Required
                                    </span>
                                @endif
                            </button>
                            <button
                                @click="activeTab = 'fleet'"
                                data-tab="fleet"
                                :class="activeTab === 'fleet' ? 'border-blue-500 text-blue-600 dark:text-blue-400' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300'"
                                class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm flex items-center"
                            >
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                </svg>
                                Fleet Status
                                <span class="ml-2 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400 text-xs px-2 py-0.5 rounded-full">
                                    {{ $company->aircraft->count() }}
                                </span>
                            </button>
                        </nav>
                    </div>

                    <!-- Provider Selection Tab -->
                    <div x-show="activeTab === 'providers'" x-transition data-tab-content="providers" class="space-y-6">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Available Maintenance Providers</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">Compare providers and select the best fit for your fleet operations.</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($availableProviders as $provider)
                            <div class="relative bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-6 {{ $currentProvider && $currentProvider->id === $provider->id ? 'ring-2 ring-blue-500 border-blue-500' : '' }}">
                                @if($currentProvider && $currentProvider->id === $provider->id)
                                    <div class="absolute top-4 right-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-200">
                                            Current Provider
                                        </span>
                                    </div>
                                @endif

                                <div class="mb-4">
                                    <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $provider->name }}</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ $provider->description }}</p>
                                </div>

                                <div class="grid grid-cols-2 gap-4 mb-4">
                                    <div>
                                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Rate</span>
                                        <p class="text-lg font-bold text-green-600 dark:text-green-400">${{ number_format($provider->maintenance_reserve_rate_per_hour, 2) }}/hour</p>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Hangar Airports</span>
                                    <div class="flex flex-wrap gap-1 mt-2">
                                        @foreach($provider->hangarAirports->take(6) as $airport)
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200">
                                                {{ $airport->iata_code }}
                                            </span>
                                        @endforeach
                                        @if($provider->hangarAirports->count() > 6)
                                            <span class="text-xs text-gray-500 dark:text-gray-400">+{{ $provider->hangarAirports->count() - 6 }} more</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="flex justify-between items-center">
                                    @if($currentProvider && $currentProvider->id === $provider->id)
                                        <div class="text-sm text-blue-600 dark:text-blue-400">
                                            @if($currentSelection && $currentSelection->canChangeSelection())
                                                <form method="POST" action="{{ route('companies.maintenance.extend-selection', $company) }}" class="inline">
                                                    @csrf
                                                    <button type="submit" class="text-blue-600 hover:text-blue-800 underline">
                                                        Extend for 4 weeks
                                                    </button>
                                                </form>
                                            @else
                                                Expires: {{ $currentSelection->expires_at->format('M j, Y') }}
                                            @endif
                                        </div>
                                        <span class="text-sm text-green-600 dark:text-green-400 font-medium">Selected</span>
                                    @else
                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                            @if($currentSelection && !$currentSelection->canChangeSelection())
                                                Selection locked until {{ $currentSelection->expires_at->format('M j') }}
                                            @elseif(!$currentSelection)
                                                Available for selection
                                            @endif
                                        </div>
                                        @if(!$currentSelection || $currentSelection->canChangeSelection())
                                            <form method="POST" action="{{ route('companies.maintenance.select-provider', $company) }}" class="inline">
                                                @csrf
                                                <input type="hidden" name="maintenance_provider_id" value="{{ $provider->id }}">
                                                <button type="submit" class="inline-flex items-center px-3 py-1 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                                    Select Provider
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Fleet Status Tab -->
                    <div x-show="activeTab === 'fleet'" x-transition data-tab-content="fleet" class="space-y-6">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Fleet Maintenance Status</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">Monitor your aircraft maintenance requirements and flight hours.</p>
                        </div>

                        <div class="space-y-4">
                            @forelse($fleetMaintenanceStatus as $status)
                                <div class="p-4 border rounded-lg {{ $status['needs_maintenance'] ? 'border-red-200 bg-red-50' : 'border-gray-200 bg-gray-50' }}">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <h4 class="text-sm font-medium text-gray-900">{{ $status['aircraft']->registration }}</h4>
                                            <p class="text-xs text-gray-500">{{ $status['aircraft']->baseType->iata_code }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-sm font-medium {{ $status['needs_maintenance'] ? 'text-red-600' : 'text-gray-900' }}">
                                                {{ $status['total_flight_hours'] ?? 0 }} hours
                                            </p>
                                            <p class="text-xs text-gray-500">
                                                Next: {{ $status['next_check_type'] ?? 'N/A' }}
                                                @if(isset($status['hours_until_due']) && $status['hours_until_due'] !== null)
                                                    ({{ $status['hours_until_due'] }}h)
                                                @endif
                                            </p>
                                        </div>
                                    </div>

                                    @if($status['needs_maintenance'])
                                        <div class="mt-2">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                Maintenance Due
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            @empty
                                <p class="text-gray-500 text-center py-4">No aircraft in fleet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
// Ensure Alpine.js is loaded and tabs work
document.addEventListener('DOMContentLoaded', function() {
    // Auto-refresh fleet status every 30 seconds
    setInterval(function() {
        fetch(`{{ route('companies.maintenance.fleet-status', $company) }}`)
            .then(response => response.json())
            .then(data => {
                // Update fleet status if needed
                console.log('Fleet status updated:', data);
            })
            .catch(error => console.error('Error updating fleet status:', error));
    }, 30000);

    // Fallback for tabs if Alpine.js doesn't work
    const tabButtons = document.querySelectorAll('[data-tab]');
    const tabContents = document.querySelectorAll('[data-tab-content]');

    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetTab = this.getAttribute('data-tab');

            // Hide all tab contents
            tabContents.forEach(content => {
                content.style.display = 'none';
            });

            // Show target tab content
            const targetContent = document.querySelector(`[data-tab-content="${targetTab}"]`);
            if (targetContent) {
                targetContent.style.display = 'block';
            }

            // Update active tab styling
            tabButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
        });
    });
});
</script>
