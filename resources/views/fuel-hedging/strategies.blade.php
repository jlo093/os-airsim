<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Fuel Hedging Strategies') }} - {{ $company->name }} ({{ $company->iata_code }})
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Active Strategy -->
            @if($activeStrategy)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900">{{ $activeStrategy->strategy_name }}</h3>
                            <p class="text-gray-600">{{ $activeStrategy->description }}</p>
                        </div>
                        <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">
                            Active
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <div class="text-sm text-blue-600">Target Hedge Ratio</div>
                            <div class="text-2xl font-bold text-blue-800">{{ number_format($activeStrategy->target_hedge_ratio * 100, 1) }}%</div>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <div class="text-sm text-green-600">Hedge Horizon</div>
                            <div class="text-2xl font-bold text-green-800">{{ $activeStrategy->hedge_horizon_months }} months</div>
                        </div>
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <div class="text-sm text-yellow-600">Risk Tolerance</div>
                            <div class="text-2xl font-bold text-yellow-800">{{ ucfirst($activeStrategy->risk_tolerance) }}</div>
                        </div>
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <div class="text-sm text-purple-600">Budget Allocation</div>
                            <div class="text-2xl font-bold text-purple-800">${{ number_format($activeStrategy->budget_allocation) }}</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-2">Allowed Instruments</h4>
                            <div class="flex flex-wrap gap-2">
                                @foreach(explode(',', $activeStrategy->allowed_instruments) as $instrument)
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                        {{ ucfirst(trim($instrument)) }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-2">Forbidden Instruments</h4>
                            <div class="flex flex-wrap gap-2">
                                @if($activeStrategy->forbidden_instruments)
                                    @foreach(explode(',', $activeStrategy->forbidden_instruments) as $instrument)
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                            {{ ucfirst(trim($instrument)) }}
                                        </span>
                                    @endforeach
                                @else
                                    <span class="text-gray-500">None</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h4 class="font-semibold text-gray-900 mb-2">Risk Limits</h4>
                        <p class="text-gray-600">{{ $activeStrategy->risk_limits ?: 'No specific risk limits defined' }}</p>
                    </div>

                    <div class="mt-4">
                        <h4 class="font-semibold text-gray-900 mb-2">Rebalancing Rules</h4>
                        <p class="text-gray-600">{{ $activeStrategy->rebalancing_rules ?: 'No specific rebalancing rules defined' }}</p>
                    </div>

                    <div class="mt-6 flex gap-4">
                        <a href="{{ route('companies.fuel-hedging.strategies.edit', [$company, $activeStrategy]) }}" 
                           class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Edit Strategy
                        </a>
                        <form method="POST" action="{{ route('companies.fuel-hedging.strategies.deactivate', [$company, $activeStrategy]) }}" 
                              class="inline" onsubmit="return confirm('Are you sure you want to deactivate this strategy?')">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                                Deactivate
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endif

            <!-- Create New Strategy -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Create New Strategy</h3>
                    <form method="POST" action="{{ route('companies.fuel-hedging.strategies.store', $company) }}" class="space-y-6">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="strategy_name" :value="__('Strategy Name')" />
                                <x-text-input id="strategy_name" name="strategy_name" type="text" 
                                             :value="old('strategy_name')" required
                                             class="mt-1 block w-full" />
                                <x-input-error :messages="$errors->get('strategy_name')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="strategy_type" :value="__('Strategy Type')" />
                                <select id="strategy_type" name="strategy_type" required 
                                        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="conservative">Conservative</option>
                                    <option value="moderate">Moderate</option>
                                    <option value="aggressive">Aggressive</option>
                                    <option value="custom">Custom</option>
                                </select>
                                <x-input-error :messages="$errors->get('strategy_type')" class="mt-2" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="description" :value="__('Description')" />
                            <textarea id="description" name="description" rows="3"
                                      class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('description') }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <x-input-label for="target_hedge_ratio" :value="__('Target Hedge Ratio (%)')" />
                                <x-text-input id="target_hedge_ratio" name="target_hedge_ratio" type="number" 
                                             :value="old('target_hedge_ratio', 0.5)" min="0" max="1" step="0.1" required
                                             class="mt-1 block w-full" />
                                <p class="mt-1 text-sm text-gray-500">0.0 to 1.0 (0% to 100%)</p>
                                <x-input-error :messages="$errors->get('target_hedge_ratio')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="hedge_horizon_months" :value="__('Hedge Horizon (months)')" />
                                <x-text-input id="hedge_horizon_months" name="hedge_horizon_months" type="number" 
                                             :value="old('hedge_horizon_months', 6)" min="1" max="24" required
                                             class="mt-1 block w-full" />
                                <x-input-error :messages="$errors->get('hedge_horizon_months')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="risk_tolerance" :value="__('Risk Tolerance')" />
                                <select id="risk_tolerance" name="risk_tolerance" required 
                                        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="low">Low</option>
                                    <option value="medium">Medium</option>
                                    <option value="high">High</option>
                                </select>
                                <x-input-error :messages="$errors->get('risk_tolerance')" class="mt-2" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="budget_allocation" :value="__('Budget Allocation ($)')" />
                                <x-text-input id="budget_allocation" name="budget_allocation" type="number" 
                                             :value="old('budget_allocation', 1000000)" min="0" step="10000" required
                                             class="mt-1 block w-full" />
                                <x-input-error :messages="$errors->get('budget_allocation')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="allowed_instruments" :value="__('Allowed Instruments')" />
                                <x-text-input id="allowed_instruments" name="allowed_instruments" type="text" 
                                             :value="old('allowed_instruments', 'futures,options,swaps')" required
                                             class="mt-1 block w-full" />
                                <p class="mt-1 text-sm text-gray-500">Comma-separated: futures,options,swaps</p>
                                <x-input-error :messages="$errors->get('allowed_instruments')" class="mt-2" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="forbidden_instruments" :value="__('Forbidden Instruments')" />
                            <x-text-input id="forbidden_instruments" name="forbidden_instruments" type="text" 
                                         :value="old('forbidden_instruments')"
                                         class="mt-1 block w-full" />
                            <p class="mt-1 text-sm text-gray-500">Optional: Comma-separated list</p>
                            <x-input-error :messages="$errors->get('forbidden_instruments')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="risk_limits" :value="__('Risk Limits')" />
                            <textarea id="risk_limits" name="risk_limits" rows="2"
                                      class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('risk_limits') }}</textarea>
                            <x-input-error :messages="$errors->get('risk_limits')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="rebalancing_rules" :value="__('Rebalancing Rules')" />
                            <textarea id="rebalancing_rules" name="rebalancing_rules" rows="2"
                                      class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('rebalancing_rules') }}</textarea>
                            <x-input-error :messages="$errors->get('rebalancing_rules')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end">
                            <x-primary-button>
                                {{ __('Create Strategy') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Inactive Strategies -->
            @if($strategies->where('is_active', false)->isNotEmpty())
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Inactive Strategies</h3>
                    <div class="space-y-4">
                        @foreach($strategies->where('is_active', false) as $strategy)
                        <div class="border rounded-lg p-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="font-semibold text-gray-900">{{ $strategy->strategy_name }}</h4>
                                    <p class="text-gray-600">{{ $strategy->description }}</p>
                                    <div class="mt-2 text-sm text-gray-500">
                                        <span class="font-medium">Target Hedge Ratio:</span> {{ number_format($strategy->target_hedge_ratio * 100, 1) }}% |
                                        <span class="font-medium">Risk Tolerance:</span> {{ ucfirst($strategy->risk_tolerance) }}
                                    </div>
                                </div>
                                <div class="flex gap-2">
                                    <form method="POST" action="{{ route('companies.fuel-hedging.strategies.activate', [$company, $strategy]) }}" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="bg-green-500 hover:bg-green-700 text-white text-sm font-bold py-1 px-3 rounded">
                                            Activate
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('companies.fuel-hedging.strategies.destroy', [$company, $strategy]) }}" 
                                          class="inline" onsubmit="return confirm('Are you sure you want to delete this strategy?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white text-sm font-bold py-1 px-3 rounded">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
