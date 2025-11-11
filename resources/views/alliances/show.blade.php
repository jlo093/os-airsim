<x-app-layout>
    <x-company-nav :company="$company" />

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ $alliance->name }}
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Alliance Details
                </p>
            </div>
            <div class="flex space-x-3">
                @if($alliance->founded_by_company_id === $company->id)
                    <a href="{{ route('companies.alliances.edit', [$company, $alliance]) }}" class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                        Edit Alliance
                    </a>
                @endif
                <a href="{{ route('companies.alliances.index', $company) }}" class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                    ← Back to Alliances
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

            <!-- Alliance Info -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <div class="flex items-center space-x-3 mb-3">
                                <h3 class="text-2xl font-bold">{{ $alliance->name }}</h3>
                                <span class="px-3 py-1 text-sm font-medium bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded">
                                    {{ $alliance->iata_code }}
                                </span>
                                @if($alliance->is_open)
                                    <span class="px-3 py-1 text-sm font-medium bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded">
                                        Open Alliance
                                    </span>
                                @else
                                    <span class="px-3 py-1 text-sm font-medium bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 rounded">
                                        Closed Alliance
                                    </span>
                                @endif
                            </div>
                            <p class="text-gray-600 dark:text-gray-400 mb-2">{{ $alliance->description ?? 'No description available' }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Founded by <span class="font-medium">{{ $alliance->founder->name }}</span> ({{ $alliance->founder->iata_code }})</p>
                        </div>
                        @if($isMember && $canLeave)
                            <form action="{{ route('companies.alliances.leave', [$company, $alliance]) }}" method="POST" onsubmit="return confirm('Are you sure you want to leave this alliance?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center px-3 py-2 border border-red-600 rounded-md text-sm font-medium text-red-600 bg-white dark:bg-gray-800 hover:bg-red-50 dark:hover:bg-gray-700">
                                    Leave Alliance
                                </button>
                            </form>
                        @endif
                    </div>

                    <!-- Combined Stats -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="bg-blue-50 dark:bg-blue-900 p-4 rounded-lg">
                            <p class="text-sm text-blue-600 dark:text-blue-300">Total Members</p>
                            <p class="text-2xl font-bold text-blue-800 dark:text-blue-200">{{ number_format($stats['total_members']) }}</p>
                            <p class="text-xs text-blue-500 dark:text-blue-400">Member airlines</p>
                        </div>
                        <div class="bg-green-50 dark:bg-green-900 p-4 rounded-lg">
                            <p class="text-sm text-green-600 dark:text-green-300">Total Aircraft</p>
                            <p class="text-2xl font-bold text-green-800 dark:text-green-200">{{ number_format($stats['total_aircraft']) }}</p>
                            <p class="text-xs text-green-500 dark:text-green-400">Combined fleet</p>
                        </div>
                        <div class="bg-yellow-50 dark:bg-yellow-900 p-4 rounded-lg">
                            <p class="text-sm text-yellow-600 dark:text-yellow-300">Total Routes</p>
                            <p class="text-2xl font-bold text-yellow-800 dark:text-yellow-200">{{ number_format($stats['total_routes']) }}</p>
                            <p class="text-xs text-yellow-500 dark:text-yellow-400">Active routes</p>
                        </div>
                        <div class="bg-purple-50 dark:bg-purple-900 p-4 rounded-lg">
                            <p class="text-sm text-purple-600 dark:text-purple-300">Combined Balance</p>
                            <p class="text-2xl font-bold text-purple-800 dark:text-purple-200">${{ number_format($stats['total_balance'], 2) }}</p>
                            <p class="text-xs text-purple-500 dark:text-purple-400">Total capital</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Applications (Founder Only) -->
            @if($alliance->founded_by_company_id === $company->id && $alliance->pendingApplications->count() > 0)
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-medium mb-4">Pending Applications</h3>
                        <div class="space-y-3">
                            @foreach($alliance->pendingApplications as $applicant)
                                <div class="flex justify-between items-center border border-yellow-200 dark:border-yellow-700 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg p-4">
                                    <div>
                                        <h4 class="font-semibold">{{ $applicant->name }}</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">IATA: {{ $applicant->iata_code }} | Hub: {{ $applicant->homeAirport->name }}</p>
                                    </div>
                                    <div class="flex space-x-2">
                                        <form action="{{ route('companies.alliances.members.approve', [$company, $alliance, $applicant]) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center px-3 py-2 border border-green-600 rounded-md text-sm font-medium text-green-600 bg-white dark:bg-gray-800 hover:bg-green-50 dark:hover:bg-gray-700">
                                                Approve
                                            </button>
                                        </form>
                                        <form action="{{ route('companies.alliances.members.remove', [$company, $alliance, $applicant]) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center px-3 py-2 border border-red-600 rounded-md text-sm font-medium text-red-600 bg-white dark:bg-gray-800 hover:bg-red-50 dark:hover:bg-gray-700">
                                                Reject
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Member Airlines -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-medium mb-4">Member Airlines</h3>
                    <div class="space-y-3">
                        @foreach($alliance->members as $member)
                            <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-3">
                                            <h4 class="font-semibold text-lg">{{ $member->name }}</h4>
                                            <span class="px-2 py-1 text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded">
                                                {{ $member->iata_code }}
                                            </span>
                                            @if($member->pivot->is_founder)
                                                <span class="px-2 py-1 text-xs font-medium bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded">
                                                    Founder
                                                </span>
                                            @endif
                                            @if($member->id === $company->id)
                                                <span class="px-2 py-1 text-xs font-medium bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded">
                                                    You
                                                </span>
                                            @endif
                                        </div>
                                        <div class="grid grid-cols-3 gap-4 mt-3 text-sm">
                                            <div>
                                                <p class="text-gray-500 dark:text-gray-400">Hub</p>
                                                <p class="font-medium">{{ $member->homeAirport->name }} ({{ $member->homeAirport->iata_code }})</p>
                                            </div>
                                            <div>
                                                <p class="text-gray-500 dark:text-gray-400">Aircraft</p>
                                                <p class="font-medium">{{ $member->aircraft->count() }}</p>
                                            </div>
                                            <div>
                                                <p class="text-gray-500 dark:text-gray-400">Active Routes</p>
                                                <p class="font-medium">{{ $member->routes->where('is_active', true)->count() }}</p>
                                            </div>
                                        </div>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">Joined {{ $member->pivot->joined_at ? $member->pivot->joined_at->format('M d, Y') : 'N/A' }}</p>
                                    </div>
                                    @if($alliance->founded_by_company_id === $company->id && !$member->pivot->is_founder)
                                        <form action="{{ route('companies.alliances.members.remove', [$company, $alliance, $member]) }}" method="POST" onsubmit="return confirm('Are you sure you want to remove this member?');" class="ml-4">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center px-3 py-2 border border-red-600 rounded-md text-sm font-medium text-red-600 bg-white dark:bg-gray-800 hover:bg-red-50 dark:hover:bg-gray-700">
                                                Remove
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Delete Alliance (Founder Only, Last Member) -->
            @if($alliance->founded_by_company_id === $company->id && $alliance->members()->count() === 1)
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border-2 border-red-200 dark:border-red-800">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-medium text-red-600 dark:text-red-400 mb-2">Danger Zone</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">Once you delete an alliance, there is no going back. Please be certain.</p>
                        <form action="{{ route('companies.alliances.destroy', [$company, $alliance]) }}" method="POST" onsubmit="return confirm('Are you absolutely sure you want to delete this alliance? This action cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700">
                                Delete Alliance
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
