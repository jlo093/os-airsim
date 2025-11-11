<x-app-layout>
    <x-company-nav :company="$company" />

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Crew Management - {{ $company->name }}
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Manage your airline's crew members and staffing
                </p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('companies.crew.create', $company) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Hire Crew
                </a>
                <a href="{{ route('companies.show', $company) }}" class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                    ← Dashboard
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Crew Statistics -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-medium mb-4">Crew Overview</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="bg-blue-50 dark:bg-blue-900 p-4 rounded-lg">
                            <p class="text-sm text-blue-600 dark:text-blue-300">Total Crew</p>
                            <p class="text-2xl font-bold text-blue-800 dark:text-blue-200">{{ number_format($crewStats['total_crew']) }}</p>
                            <p class="text-xs text-blue-500 dark:text-blue-400">Active members</p>
                        </div>
                        <div class="bg-green-50 dark:bg-green-900 p-4 rounded-lg">
                            <p class="text-sm text-green-600 dark:text-green-300">Captains</p>
                            <div class="flex items-baseline space-x-2">
                                <p class="text-2xl font-bold text-green-800 dark:text-green-200">{{ number_format($crewStats['captains']) }}</p>
                                @if(isset($crewRequirements['required_captains']) && $crewRequirements['required_captains'] > 0)
                                    <p class="text-sm text-gray-600 dark:text-gray-400">/ {{ $crewRequirements['required_captains'] }}</p>
                                @endif
                            </div>
                            @if(isset($crewRequirements['required_captains']) && $crewRequirements['required_captains'] > 0)
                                <p class="text-xs text-green-500 dark:text-green-400">
                                    @if($crewStats['captains'] >= $crewRequirements['required_captains'])
                                        ✓ Fully staffed
                                    @else
                                        ⚠️ Need {{ $crewRequirements['required_captains'] - $crewStats['captains'] }} more
                                    @endif
                                </p>
                            @else
                                <p class="text-xs text-green-500 dark:text-green-400">Licensed pilots</p>
                            @endif
                        </div>
                        <div class="bg-yellow-50 dark:bg-yellow-900 p-4 rounded-lg">
                            <p class="text-sm text-yellow-600 dark:text-yellow-300">First Officers</p>
                            <div class="flex items-baseline space-x-2">
                                <p class="text-2xl font-bold text-yellow-800 dark:text-yellow-200">{{ number_format($crewStats['first_officers']) }}</p>
                                @if(isset($crewRequirements['required_first_officers']) && $crewRequirements['required_first_officers'] > 0)
                                    <p class="text-sm text-gray-600 dark:text-gray-400">/ {{ $crewRequirements['required_first_officers'] }}</p>
                                @endif
                            </div>
                            @if(isset($crewRequirements['required_first_officers']) && $crewRequirements['required_first_officers'] > 0)
                                <p class="text-xs text-yellow-500 dark:text-yellow-400">
                                    @if($crewStats['first_officers'] >= $crewRequirements['required_first_officers'])
                                        ✓ Fully staffed
                                    @else
                                        ⚠️ Need {{ $crewRequirements['required_first_officers'] - $crewStats['first_officers'] }} more
                                    @endif
                                </p>
                            @else
                                <p class="text-xs text-yellow-500 dark:text-yellow-400">Co-pilots</p>
                            @endif
                        </div>
                        <div class="bg-purple-50 dark:bg-purple-900 p-4 rounded-lg">
                            <p class="text-sm text-purple-600 dark:text-purple-300">Flight Attendants</p>
                            <div class="flex items-baseline space-x-2">
                                <p class="text-2xl font-bold text-purple-800 dark:text-purple-200">{{ number_format($crewStats['flight_attendants']) }}</p>
                                @if(isset($crewRequirements['required_flight_attendants']) && $crewRequirements['required_flight_attendants'] > 0)
                                    <p class="text-sm text-gray-600 dark:text-gray-400">/ {{ $crewRequirements['required_flight_attendants'] }}</p>
                                @endif
                            </div>
                            @if(isset($crewRequirements['required_flight_attendants']) && $crewRequirements['required_flight_attendants'] > 0)
                                <p class="text-xs text-purple-500 dark:text-purple-400">
                                    @if($crewStats['flight_attendants'] >= $crewRequirements['required_flight_attendants'])
                                        ✓ Fully staffed
                                    @else
                                        ⚠️ Need {{ $crewRequirements['required_flight_attendants'] - $crewStats['flight_attendants'] }} more
                                    @endif
                                </p>
                            @else
                                <p class="text-xs text-purple-500 dark:text-purple-400">Cabin crew</p>
                            @endif
                        </div>
                    </div>
                    <div class="mt-4 flex justify-between items-center">
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Total Monthly Cost</p>
                            <p class="text-xl font-semibold">${{ number_format($crewStats['total_monthly_cost'], 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            @if(isset($aircraftCrewRequirements) && !empty($aircraftCrewRequirements))
            <!-- Fleet Crew Requirements -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium">Fleet Crew Requirements</h3>
                        <span class="text-sm text-gray-500 dark:text-gray-400">
                            Rota Factor: {{ number_format($fleetCrewAnalysis['fleet_requirements']['rota_multiplier'], 1) }}x
                        </span>
                    </div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                        Full crew requirements for your entire fleet including rotation coverage, rest periods, and operational flexibility.
                    </p>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Aircraft Type
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Fleet Count
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Per Aircraft
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Total Required
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($aircraftCrewRequirements as $requirement)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                                {{ $requirement['aircraft_type'] }}
                                            </div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ $requirement['manufacturer'] }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-200">
                                                {{ $requirement['aircraft_count'] }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center">
                                            <div class="text-xs text-gray-600 dark:text-gray-400 space-y-1">
                                                <div>{{ $requirement['crew_per_aircraft']['captains'] }} CPT</div>
                                                <div>{{ $requirement['crew_per_aircraft']['first_officers'] }} FO</div>
                                                <div>{{ $requirement['crew_per_aircraft']['flight_attendants'] }} FA</div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center">
                                            <div class="text-sm text-gray-900 dark:text-gray-100 space-y-1">
                                                <div class="font-medium">{{ $requirement['total_crew_needed']['captains'] }} Captains</div>
                                                <div class="font-medium">{{ $requirement['total_crew_needed']['first_officers'] }} First Officers</div>
                                                <div class="font-medium">{{ $requirement['total_crew_needed']['flight_attendants'] }} Flight Attendants</div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-4 bg-blue-50 dark:bg-blue-900 rounded-lg">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 mt-0.5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div>
                                    <p class="text-sm font-medium text-blue-800 dark:text-blue-200">Full Rota System</p>
                                    <p class="text-sm text-blue-700 dark:text-blue-300 mt-1">
                                        Requirements include crew rotation, rest periods, training, and operational flexibility. 
                                        This ensures continuous fleet operations while meeting safety regulations.
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        @if(isset($crewCostEstimates) && $crewCostEstimates['additional_cost_needed'] > 0)
                        <div class="p-4 bg-amber-50 dark:bg-amber-900 rounded-lg">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-amber-600 dark:text-amber-400 mt-0.5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                </svg>
                                <div>
                                    <p class="text-sm font-medium text-amber-800 dark:text-amber-200">Additional Investment Needed</p>
                                    <p class="text-sm text-amber-700 dark:text-amber-300 mt-1">
                                        Estimated additional monthly cost: <strong>${{ number_format($crewCostEstimates['additional_cost_needed'], 2) }}</strong>
                                        to reach full fleet crew requirements.
                                    </p>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            
            @if(isset($hiringPriorities) && !empty($hiringPriorities))
            <!-- Hiring Priorities -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-medium mb-4">Hiring Priorities</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                        Crew roles with the highest staffing shortages, ordered by priority.
                    </p>
                    
                    <div class="space-y-3">
                        @foreach($hiringPriorities as $priority)
                            <div class="flex items-center justify-between p-4 rounded-lg
                                @if($priority['priority_level'] === 'critical') bg-red-50 dark:bg-red-900 border-l-4 border-red-500
                                @elseif($priority['priority_level'] === 'high') bg-orange-50 dark:bg-orange-900 border-l-4 border-orange-500
                                @elseif($priority['priority_level'] === 'medium') bg-yellow-50 dark:bg-yellow-900 border-l-4 border-yellow-500
                                @else bg-blue-50 dark:bg-blue-900 border-l-4 border-blue-500
                                @endif">
                                <div class="flex items-center">
                                    <div class="mr-4">
                                        <span class="text-xs font-medium px-2 py-1 rounded-full
                                            @if($priority['priority_level'] === 'critical') bg-red-200 text-red-800 dark:bg-red-800 dark:text-red-200
                                            @elseif($priority['priority_level'] === 'high') bg-orange-200 text-orange-800 dark:bg-orange-800 dark:text-orange-200
                                            @elseif($priority['priority_level'] === 'medium') bg-yellow-200 text-yellow-800 dark:bg-yellow-800 dark:text-yellow-200
                                            @else bg-blue-200 text-blue-800 dark:bg-blue-800 dark:text-blue-200
                                            @endif">
                                            {{ strtoupper($priority['priority_level']) }}
                                        </span>
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                            {{ $priority['role_label'] }}
                                        </div>
                                        <div class="text-xs text-gray-600 dark:text-gray-400">
                                            Need {{ $priority['shortage'] }} more • Currently {{ $priority['current'] }}/{{ $priority['required'] }} ({{ $priority['percentage_staffed'] }}%)
                                        </div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <a href="{{ route('companies.crew.create', $company) }}" 
                                       class="inline-flex items-center px-3 py-1 text-xs font-medium rounded-md text-white
                                       @if($priority['priority_level'] === 'critical') bg-red-600 hover:bg-red-700
                                       @elseif($priority['priority_level'] === 'high') bg-orange-600 hover:bg-orange-700
                                       @elseif($priority['priority_level'] === 'medium') bg-yellow-600 hover:bg-yellow-700
                                       @else bg-blue-600 hover:bg-blue-700
                                       @endif">
                                        Hire Now
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
            @endif

            <!-- Crew Members List -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium">Crew Members</h3>
                        <span class="text-sm text-gray-500 dark:text-gray-400">
                            {{ $crewMembers->total() }} members
                        </span>
                    </div>
                    
                    @if($crewMembers->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                            Name & Role
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                            Experience
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                            Monthly Salary
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                            Flight Rate
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                            Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach($crewMembers as $crewMember)
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="flex-shrink-0 h-10 w-10">
                                                        <div class="h-10 w-10 rounded-full bg-gray-300 dark:bg-gray-600 flex items-center justify-center">
                                                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                                                {{ substr($crewMember->first_name, 0, 1) }}{{ substr($crewMember->last_name, 0, 1) }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div class="ml-4">
                                                        <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                                            {{ $crewMember->full_name }}
                                                        </div>
                                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                                            {{ $crewMember->role_label }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                                    @if($crewMember->experience_level === 'veteran') bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-200
                                                    @elseif($crewMember->experience_level === 'senior') bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-200
                                                    @else bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 @endif">
                                                    {{ $crewMember->experience_label }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100 text-right">
                                                ${{ number_format($crewMember->base_salary_monthly, 2) }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100 text-right">
                                                ${{ number_format($crewMember->flight_hour_rate, 2) }}/hr
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <form method="POST" action="{{ route('companies.crew.destroy', [$company, $crewMember]) }}" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            onclick="return confirm('Are you sure you want to terminate {{ $crewMember->full_name }}? This will incur severance costs.')"
                                                            class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                                                        Terminate
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="mt-4">
                            {{ $crewMembers->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">No crew members</h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Get started by hiring your first crew member.</p>
                            <div class="mt-6">
                                <a href="{{ route('companies.crew.create', $company) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                    Hire First Crew Member
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>