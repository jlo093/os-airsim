<x-app-layout>
    <x-company-nav :company="$company" />

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Edit Alliance - {{ $alliance->name }}
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Update alliance settings
                </p>
            </div>
            <a href="{{ route('companies.alliances.show', [$company, $alliance]) }}" class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                ← Back to Alliance
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('companies.alliances.update', [$company, $alliance]) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <!-- Alliance Name -->
                        <div class="mb-6">
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Alliance Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   name="name"
                                   id="name"
                                   value="{{ old('name', $alliance->name) }}"
                                   class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                   required>
                            @error('name')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- IATA Code -->
                        <div class="mb-6">
                            <label for="iata_code" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Alliance Code <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   name="iata_code"
                                   id="iata_code"
                                   value="{{ old('iata_code', $alliance->iata_code) }}"
                                   maxlength="2"
                                   class="w-full uppercase rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                   required>
                            @error('iata_code')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">2-character code (letters, numbers, or * allowed)</p>
                        </div>

                        <!-- Description -->
                        <div class="mb-6">
                            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Description
                            </label>
                            <textarea name="description"
                                      id="description"
                                      rows="4"
                                      class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description', $alliance->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Open Alliance -->
                        <div class="mb-6">
                            <div class="flex items-start">
                                <div class="flex items-center h-5">
                                    <input type="checkbox"
                                           name="is_open"
                                           id="is_open"
                                           value="1"
                                           {{ old('is_open', $alliance->is_open) ? 'checked' : '' }}
                                           class="rounded border-gray-300 dark:border-gray-700 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                                <div class="ml-3">
                                    <label for="is_open" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                        Open Alliance
                                    </label>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">If checked, airlines can join immediately. If unchecked, you must approve each application.</p>
                                </div>
                            </div>
                            @error('is_open')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex justify-end space-x-3">
                            <a href="{{ route('companies.alliances.show', [$company, $alliance]) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                                Cancel
                            </a>
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                                Update Alliance
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-uppercase IATA code
        document.getElementById('iata_code').addEventListener('input', function(e) {
            this.value = this.value.toUpperCase();
        });
    </script>
</x-app-layout>
