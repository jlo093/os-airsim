<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Purchase Credits
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Buy credits for premium features and services
                </p>
            </div>
            <a href="{{ route('credits.history') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-md hover:bg-gray-700">
                Purchase History
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Current Credits Balance -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-8 text-white">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm opacity-90">Your Credits Balance</p>
                            <p class="text-4xl font-bold mt-2">{{ number_format($user->credits, 2) }}</p>
                            <p class="text-sm opacity-75 mt-1">Credits available for use</p>
                        </div>
                        <div class="text-right">
                            <svg class="w-24 h-24 opacity-20" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1.41 16.09V20h-2.67v-1.93c-1.71-.36-3.16-1.46-3.27-3.4h1.96c.1 1.05.82 1.87 2.65 1.87 1.96 0 2.4-.98 2.4-1.59 0-.83-.44-1.61-2.67-2.14-2.48-.6-4.18-1.62-4.18-3.67 0-1.72 1.39-2.84 3.11-3.21V4h2.67v1.95c1.86.45 2.79 1.86 2.85 3.39H14.3c-.05-1.11-.64-1.87-2.22-1.87-1.5 0-2.4.68-2.4 1.64 0 .84.65 1.39 2.67 1.91s4.18 1.39 4.18 3.91c-.01 1.83-1.38 2.83-3.12 3.16z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Credit Packages -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-medium mb-6">Choose a Credit Package</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach($packages as $package)
                            <div class="relative border-2 {{ $package['popular'] ? 'border-blue-500' : 'border-gray-200 dark:border-gray-700' }} rounded-lg p-6 hover:shadow-lg transition-shadow">
                                @if($package['popular'])
                                    <div class="absolute -top-3 left-1/2 transform -translate-x-1/2">
                                        <span class="bg-blue-500 text-white text-xs font-bold px-3 py-1 rounded-full">
                                            POPULAR
                                        </span>
                                    </div>
                                @endif

                                <div class="text-center">
                                    <div class="text-4xl font-bold text-blue-600 dark:text-blue-400">
                                        {{ number_format($package['credits']) }}
                                    </div>
                                    <div class="text-sm text-gray-600 dark:text-gray-400 mt-1">Credits</div>

                                    @if($package['bonus'] > 0)
                                        <div class="mt-2 text-green-600 dark:text-green-400 text-sm font-medium">
                                            + {{ $package['bonus'] }} Bonus Credits!
                                        </div>
                                    @endif

                                    <div class="mt-4 mb-6">
                                        <span class="text-3xl font-bold">€{{ number_format($package['price'], 2) }}</span>
                                    </div>

                                    <form action="{{ route('credits.purchase') }}" method="POST" class="w-full">
                                        @csrf
                                        <input type="hidden" name="credits" value="{{ $package['credits'] + $package['bonus'] }}">
                                        <input type="hidden" name="price" value="{{ $package['price'] }}">
                                        <button type="submit"
                                                class="w-full px-4 py-3 {{ $package['popular'] ? 'bg-blue-600 hover:bg-blue-700' : 'bg-gray-600 hover:bg-gray-700' }} text-white font-medium rounded-md transition-colors">
                                            Buy Now
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Info Section -->
                    <div class="mt-8 p-4 bg-blue-50 dark:bg-blue-900 rounded-lg">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 mt-0.5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div>
                                <p class="text-sm font-medium text-blue-800 dark:text-blue-200">Secure Payment with Revolut</p>
                                <p class="text-sm text-blue-700 dark:text-blue-300 mt-1">
                                    All payments are processed securely through Revolut. Credits are added to your account instantly upon successful payment.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
