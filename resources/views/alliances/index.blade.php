<x-app-layout>
    <x-company-nav :company="$company" />

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Alliances - {{ $company->name }}
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Join or create airline alliances to expand your network
                </p>
            </div>
            <div class="flex space-x-3">
                @if(!$company->foundedAlliance)
                    <a href="{{ route('companies.alliances.create', $company) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Create Alliance
                    </a>
                @endif
                <a href="{{ route('companies.show', $company) }}" class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                    ← Dashboard
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <!-- My Alliances -->
            @if($companyAlliances->count() > 0)
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-medium mb-4">My Alliances</h3>
                        <div class="space-y-4">
                            @foreach($companyAlliances as $alliance)
                                <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:border-blue-500 transition">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <div class="flex items-center space-x-3">
                                                <h4 class="text-lg font-semibold">{{ $alliance->name }}</h4>
                                                <span class="px-2 py-1 text-xs font-medium bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded">
                                                    {{ $alliance->iata_code }}
                                                </span>
                                                @if($alliance->founded_by_company_id === $company->id)
                                                    <span class="px-2 py-1 text-xs font-medium bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded">
                                                        Founder
                                                    </span>
                                                @endif
                                            </div>
                                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">{{ $alliance->description }}</p>
                                            <div class="flex items-center space-x-4 mt-3 text-sm text-gray-500 dark:text-gray-400">
                                                <span>{{ $alliance->members->count() }} members</span>
                                                <span>Founded by {{ $alliance->founder->name }}</span>
                                            </div>
                                        </div>
                                        <a href="{{ route('companies.alliances.show', [$company, $alliance]) }}" class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Pending Applications -->
            @if($pendingApplications->count() > 0)
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-medium mb-4">Pending Applications</h3>
                        <div class="space-y-4">
                            @foreach($pendingApplications as $alliance)
                                <div class="border border-yellow-200 dark:border-yellow-700 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg p-4">
                                    <div class="flex items-center space-x-3">
                                        <h4 class="text-lg font-semibold">{{ $alliance->name }}</h4>
                                        <span class="px-2 py-1 text-xs font-medium bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 rounded">
                                            Awaiting Approval
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">Your application is pending review by the alliance founder.</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- All Alliances -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-medium mb-4">All Alliances</h3>
                    @if($alliances->count() > 0)
                        <div class="space-y-4">
                            @foreach($alliances as $alliance)
                                @php
                                    $isMember = $companyAlliances->contains('id', $alliance->id);
                                    $hasPending = $pendingApplications->contains('id', $alliance->id);
                                @endphp
                                <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <div class="flex items-center space-x-3">
                                                <h4 class="text-lg font-semibold">{{ $alliance->name }}</h4>
                                                <span class="px-2 py-1 text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded">
                                                    {{ $alliance->iata_code }}
                                                </span>
                                                @if($alliance->is_open)
                                                    <span class="px-2 py-1 text-xs font-medium bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded">
                                                        Open
                                                    </span>
                                                @else
                                                    <span class="px-2 py-1 text-xs font-medium bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 rounded">
                                                        Closed
                                                    </span>
                                                @endif
                                            </div>
                                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">{{ $alliance->description ?? 'No description available' }}</p>
                                            <div class="flex items-center space-x-4 mt-3 text-sm text-gray-500 dark:text-gray-400">
                                                <span>{{ $alliance->members_count }} members</span>
                                                <span>Founded by {{ $alliance->founder->name }}</span>
                                            </div>
                                        </div>
                                        <div class="flex space-x-2">
                                            @if($isMember)
                                                <span class="inline-flex items-center px-3 py-2 text-sm font-medium text-green-700 dark:text-green-300">
                                                    ✓ Member
                                                </span>
                                            @elseif($hasPending)
                                                <span class="inline-flex items-center px-3 py-2 text-sm font-medium text-yellow-700 dark:text-yellow-300">
                                                    Pending
                                                </span>
                                            @else
                                                <form action="{{ route('companies.alliances.join', [$company, $alliance]) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="inline-flex items-center px-3 py-2 border border-blue-600 rounded-md text-sm font-medium text-blue-600 bg-white dark:bg-gray-800 hover:bg-blue-50 dark:hover:bg-gray-700">
                                                        Apply to Join
                                                    </button>
                                                </form>
                                            @endif
                                            <a href="{{ route('companies.alliances.show', [$company, $alliance]) }}" class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                                                View
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 dark:text-gray-400">No alliances have been created yet. Be the first to create one!</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
