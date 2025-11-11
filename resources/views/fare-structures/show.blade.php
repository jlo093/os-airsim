<x-app-layout>
    <x-company-nav :company="$company" />

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Fare Structure - {{ $fareStructure->display_name }}
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    {{ $fareStructure->route_code }} • {{ $fareStructure->route_description }}
                </p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('companies.fare-structures.edit', [$company, $fareStructure]) }}"
                   class="inline-flex items-center px-3 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-700 focus:bg-yellow-700 active:bg-yellow-900 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                    Edit
                </a>
                <a href="{{ route('companies.fare-structures.index', $company) }}"
                   class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                    ← Back to List
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Basic Information -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Route Information</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <div class="text-sm font-medium text-gray-700 dark:text-gray-300">Route Code</div>
                            <div class="text-2xl font-mono font-bold text-gray-900 dark:text-gray-100">{{ $fareStructure->route_code }}</div>
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-700 dark:text-gray-300">Status</div>
                            <div class="mt-1">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $fareStructure->is_active ? 'bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-800 dark:text-red-200' }}">
                                    {{ $fareStructure->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    @if($fareStructure->name || $fareStructure->description)
                        <div class="mt-6">
                            @if($fareStructure->name)
                                <div class="mb-2">
                                    <div class="text-sm font-medium text-gray-700 dark:text-gray-300">Name</div>
                                    <div class="text-gray-900 dark:text-gray-100">{{ $fareStructure->name }}</div>
                                </div>
                            @endif
                            @if($fareStructure->description)
                                <div>
                                    <div class="text-sm font-medium text-gray-700 dark:text-gray-300">Description</div>
                                    <div class="text-gray-900 dark:text-gray-100">{{ $fareStructure->description }}</div>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <!-- Fare Buckets by Class -->
            @php
                $bucketsByClass = $fareStructure->fareBuckets->groupBy('seat_class');
                $classOrder = ['first', 'business', 'premium_economy', 'economy'];
                $classLabels = [
                    'first' => 'First Class',
                    'business' => 'Business Class',
                    'premium_economy' => 'Premium Economy',
                    'economy' => 'Economy Class'
                ];
                $classColors = [
                    'first' => 'yellow',
                    'business' => 'purple',
                    'premium_economy' => 'blue',
                    'economy' => 'green'
                ];
            @endphp

            @foreach($classOrder as $class)
                @if(isset($bucketsByClass[$class]))
                    @php
                        $buckets = $bucketsByClass[$class]->sortBy('priority');
                        $color = $classColors[$class];
                    @endphp

                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                        <div class="p-6">
                            <div class="flex items-center mb-4">
                                <span class="w-4 h-4 bg-{{ $color }}-500 rounded-full mr-3"></span>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $classLabels[$class] }}</h3>
                                <span class="ml-auto text-sm text-gray-500 dark:text-gray-400">{{ $buckets->count() }} {{ $buckets->count() == 1 ? 'bucket' : 'buckets' }}</span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($buckets as $bucket)
                                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 {{ $bucket->is_active ? '' : 'opacity-60' }}">
                                        <div class="flex items-center justify-between mb-2">
                                            <div class="flex items-center">
                                                <div class="w-10 h-10 bg-{{ $color }}-100 dark:bg-{{ $color }}-900 rounded-full flex items-center justify-center mr-3">
                                                    <span class="text-lg font-bold text-{{ $color }}-600 dark:text-{{ $color }}-400">{{ $bucket->bucket_code }}</span>
                                                </div>
                                                <div>
                                                    <div class="font-medium text-gray-900 dark:text-gray-100">{{ $bucket->fare_type_label }}</div>
                                                    @if(!$bucket->is_active)
                                                        <div class="text-xs text-red-500 dark:text-red-400">Inactive</div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <div class="text-lg font-bold text-gray-900 dark:text-gray-100">${{ number_format($bucket->price_usd, 0) }}</div>
                                                <div class="text-xs text-gray-500 dark:text-gray-400">Priority {{ $bucket->priority }}</div>
                                            </div>
                                        </div>

                                        <div class="text-xs text-gray-600 dark:text-gray-400 mb-2">
                                            {{ $bucket->bucket_description }}
                                        </div>

                                        <div class="flex justify-between text-xs">
                                            <span class="text-gray-500 dark:text-gray-400">Availability:</span>
                                            <span class="font-medium text-gray-900 dark:text-gray-100">{{ $bucket->availability }} seats</span>
                                        </div>

                                        @if($bucket->description)
                                            <div class="mt-2 text-xs text-gray-600 dark:text-gray-400 italic">
                                                {{ $bucket->description }}
                                            </div>
                                        @endif

                                        @if($bucket->restrictions)
                                            <div class="mt-2">
                                                <div class="text-xs font-medium text-gray-700 dark:text-gray-300">Restrictions:</div>
                                                <div class="text-xs text-gray-600 dark:text-gray-400">
                                                    @if(is_array($bucket->restrictions))
                                                        {{ implode(', ', $bucket->restrictions) }}
                                                    @else
                                                        {{ $bucket->restrictions }}
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach

            @if($fareStructure->fareBuckets->isEmpty())
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">No fare buckets</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">This fare structure doesn't have any fare buckets configured yet.</p>
                        <div class="mt-6">
                            <a href="{{ route('companies.fare-structures.edit', [$company, $fareStructure]) }}"
                               class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                Add Fare Buckets
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Actions -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Actions</h3>

                    <div class="flex flex-wrap gap-3">
                        @if(!$fareStructure->is_template)
                            <form method="POST" action="{{ route('companies.fare-structures.save-as-template', [$company, $fareStructure]) }}" class="inline">
                                @csrf
                                <div class="flex items-center space-x-2">
                                    <input type="text" name="template_name" placeholder="Template name" required
                                           class="text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                    <button type="submit"
                                            class="px-3 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                        Save as Template
                                    </button>
                                </div>
                            </form>
                        @endif

                        <form method="POST" action="{{ route('companies.fare-structures.destroy', [$company, $fareStructure]) }}"
                              onsubmit="return confirm('Are you sure you want to delete this fare structure? This action cannot be undone.')" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-3 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                Delete Fare Structure
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
