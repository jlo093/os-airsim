<x-app-layout>
    <x-company-nav :company="$company" />

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Hire New Crew Member - {{ $company->name }}
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Add a new crew member to your airline
                </p>
            </div>
            <a href="{{ route('companies.crew.index', $company) }}" class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                ← Back to Crew
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-medium mb-6">Hire Crew Members</h3>
                    
                    <form method="POST" action="{{ route('companies.crew.store', $company) }}" x-data="{ autoGenerate: true, selectedRole: 'captain', quantity: 1 }">
                        @csrf
                        
                        <!-- Role Selection -->
                        <div class="mb-6">
                            <label for="role" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Position</label>
                            <select name="role" id="role" x-model="selectedRole" required 
                                    class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @foreach($roles as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('role')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Quantity Selection -->
                        <div class="mb-6">
                            <label for="quantity" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Number to Hire</label>
                            <select name="quantity" id="quantity" x-model="quantity" required 
                                    class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @for($i = 1; $i <= 10; $i++)
                                    <option value="{{ $i }}">{{ $i }} {{ $i == 1 ? 'crew member' : 'crew members' }}</option>
                                @endfor
                            </select>
                            @error('quantity')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Pay Preview -->
                        <div class="mb-6 p-4 bg-blue-50 dark:bg-blue-900 rounded-lg">
                            <h4 class="text-sm font-medium text-blue-800 dark:text-blue-200 mb-2">Compensation & Costs</h4>
                            <div class="grid grid-cols-2 gap-4 text-sm">
                                <div>
                                    <span class="text-blue-600 dark:text-blue-300">Monthly Salary (each):</span>
                                    <span class="font-medium ml-2" x-text="
                                        (() => {
                                            const baseRates = {
                                                'captain': 8000,
                                                'first_officer': 5000,
                                                'flight_attendant': 3000
                                            };
                                            const base = baseRates[selectedRole] || baseRates['flight_attendant'];
                                            return '$' + new Intl.NumberFormat().format(base);
                                        })()
                                    "></span>
                                </div>
                                <div>
                                    <span class="text-blue-600 dark:text-blue-300">Flight Hour Rate (each):</span>
                                    <span class="font-medium ml-2" x-text="
                                        (() => {
                                            const baseRates = {
                                                'captain': 150,
                                                'first_officer': 100,
                                                'flight_attendant': 50
                                            };
                                            const base = baseRates[selectedRole] || baseRates['flight_attendant'];
                                            return '$' + new Intl.NumberFormat().format(base) + '/hr';
                                        })()
                                    "></span>
                                </div>
                            </div>
                            <div class="mt-3 pt-3 border-t border-blue-200 dark:border-blue-700">
                                <div class="flex justify-between text-sm">
                                    <span class="text-blue-600 dark:text-blue-300">Total Hiring Cost:</span>
                                    <span class="font-semibold text-blue-800 dark:text-blue-200" x-text="'$' + new Intl.NumberFormat().format(quantity * 5000)"></span>
                                </div>
                                <div class="flex justify-between text-sm mt-1">
                                    <span class="text-blue-600 dark:text-blue-300">Monthly Payroll (all hired):</span>
                                    <span class="font-semibold text-blue-800 dark:text-blue-200" x-text="
                                        (() => {
                                            const baseRates = {
                                                'captain': 8000,
                                                'first_officer': 5000,
                                                'flight_attendant': 3000
                                            };
                                            const base = baseRates[selectedRole] || baseRates['flight_attendant'];
                                            return '$' + new Intl.NumberFormat().format(quantity * base);
                                        })()
                                    "></span>
                                </div>
                            </div>
                        </div>

                        <!-- Name Generation Toggle -->
                        <div class="mb-6">
                            <div class="flex items-center">
                                <input type="checkbox" name="auto_generate_name" id="auto_generate_name" x-model="autoGenerate" value="1" checked
                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label for="auto_generate_name" class="ml-2 text-sm text-gray-700 dark:text-gray-300">
                                    Auto-generate realistic name
                                </label>
                            </div>
                        </div>

                        <!-- Manual Name Input -->
                        <div x-show="!autoGenerate" class="mb-6 grid grid-cols-2 gap-4">
                            <div>
                                <label for="first_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">First Name</label>
                                <input type="text" name="first_name" id="first_name" value="{{ old('first_name') }}"
                                       class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('first_name')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="last_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Last Name</label>
                                <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}"
                                       class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('last_name')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end">
                            <button type="submit" 
                                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                <span x-text="quantity == 1 ? 'Hire Crew Member' : 'Hire ' + quantity + ' Crew Members'"></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>