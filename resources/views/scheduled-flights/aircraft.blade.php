<x-app-layout>
    <x-company-nav :company="$company" />

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Aircraft Schedule - {{ $aircraft->registration }}
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    {{ $aircraft->baseType->full_name }} • Currently at {{ $aircraft->currentAirport->iata_code ?? 'Unknown' }}
                </p>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('companies.scheduled-flights.index', $company) }}" 
                   class="btn-airline-secondary">
                    ← All Flights
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="feature-card">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-700 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Week Flights</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['total_flights'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="feature-card">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-green-100 dark:bg-green-900 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-green-700 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Upcoming</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['upcoming'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="feature-card">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-purple-700 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Completed</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['completed'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="feature-card">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-indigo-100 dark:bg-indigo-900 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-indigo-700 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Flight Hours</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['total_flight_hours'] }}h</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Week Navigation -->
            <div class="card-airline p-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Weekly Schedule</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            {{ $weekStartDate->format('M j') }} - {{ $weekEndDate->format('M j, Y') }}
                        </p>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('companies.scheduled-flights.aircraft', [$company, $aircraft]) }}?start_date={{ $weekStartDate->copy()->subWeek()->format('Y-m-d') }}" 
                           class="btn-airline-secondary">
                            ← Prev Week
                        </a>
                        <a href="{{ route('companies.scheduled-flights.aircraft', [$company, $aircraft]) }}?start_date={{ $weekStartDate->copy()->addWeek()->format('Y-m-d') }}" 
                           class="btn-airline-secondary">
                            Next Week →
                        </a>
                    </div>
                </div>
            </div>

            <!-- Week Timeline View -->
            <div class="card-airline overflow-hidden">
                <div class="p-6 pb-0">
                    <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Timeline View</h4>
                </div>

                <div class="p-4">
                    <!-- Hour Header (fits container width) -->
                    <div class="grid grid-cols-24 gap-0 w-full border-b border-gray-200 dark:border-gray-700 pb-2">
                        @for ($hour = 0; $hour < 24; $hour++)
                            <div class="text-center text-xs text-gray-600 dark:text-gray-400">{{ sprintf('%02d:00', $hour) }}</div>
                        @endfor
                    </div>

                    <!-- Day Rows -->
                    <div class="space-y-4 mt-4">
                        @foreach ($weekSchedule as $day)
                            @php
                                $isToday = $day['date']->isToday();
                                $laneHeight = 26;
                                $numFlights = max(1, $day['flights']->count());
                                $rowHeight = max(60, $numFlights * $laneHeight + 10);
                            @endphp
                            <div class="rounded-md p-2 {{ $isToday ? 'bg-blue-50 dark:bg-blue-900/30 ring-1 ring-blue-200 dark:ring-blue-800' : 'bg-gray-50 dark:bg-gray-800' }}">
                                <div class="flex items-center mb-2">
                                    <div class="text-xs font-medium text-gray-900 dark:text-white mr-2 w-20">
                                        {{ $day['date']->format('D, M j') }}
                                    </div>
                                    @if($isToday)
                                        <span class="text-[10px] px-2 py-0.5 rounded-full bg-blue-600 text-white">Today</span>
                                    @endif
                                </div>

                                <div class="relative w-full" style="height: {{ $rowHeight }}px;">
                                    <!-- Hour grid (24 equal columns) -->
                                    <div class="absolute inset-0 grid grid-cols-24">
                                        @for ($h = 0; $h < 24; $h++)
                                            <div class="border-l {{ $h === 0 ? 'border-transparent' : 'border-gray-200 dark:border-gray-700' }}"></div>
                                        @endfor
                                    </div>

                                    <!-- Flights as absolute bars using percent positions -->
                                    @php $laneIndex = 0; @endphp
                                    @foreach ($day['flights'] as $flight)
                                        @php
                                            if (!$flight->scheduled_departure) { continue; }
                                            $startHour = $flight->scheduled_departure->hour + ($flight->scheduled_departure->minute / 60);
                                            if (!$flight->scheduled_arrival) { continue; }
                                            $endHour = $flight->scheduled_arrival->hour + ($flight->scheduled_arrival->minute / 60);
                                            if ($endHour < $startHour) { $endHour += 24; }
                                            $duration = $endHour - $startHour;
                                            $leftPct = ($startHour / 24) * 100;
                                            $widthPct = max(($duration / 24) * 100, (80 / max(1, $width??1))); // ensure min width later
                                            $laneTop = $laneIndex * $laneHeight;
                                            $laneIndex++;
                                            $statusColors = [
                                                'scheduled' => 'bg-blue-500 border-blue-600',
                                                'delayed' => 'bg-yellow-500 border-yellow-600',
                                                'cancelled' => 'bg-red-500 border-red-600',
                                                'completed' => 'bg-green-500 border-green-600',
                                            ];
                                            $colorClass = $statusColors[$flight->status] ?? 'bg-gray-500 border-gray-600';
                                        @endphp

                                        <div class="absolute {{ $colorClass }} border rounded-md shadow-sm flex items-center px-2 py-1 text-white text-xs truncate"
                                             style="left: {{ $leftPct }}%; width: calc({{ ($duration / 24) * 100 }}%); top: {{ $laneTop }}px; min-width: 80px; height: 22px;">
                                            @php
                                                $originCode = $flight->originAirport->iata_code ?? ($flight->origin_airport_code ?? '---');
                                                $destCode = $flight->destinationAirport->iata_code ?? ($flight->destination_airport_code ?? '---');
                                            @endphp
                                            {{ $originCode }} → {{ $destCode }}
                                        </div>
                                    @endforeach

                                    @if($isToday)
                                        @php $nowHour = now()->hour + (now()->minute / 60); $nowLeft = ($nowHour / 24) * 100; @endphp
                                        <div class="absolute top-0 bottom-0" style="left: {{ $nowLeft }}%;">
                                            <div class="w-0.5 h-full bg-red-500"></div>
                                            <div class="absolute -left-8 -top-2 text-[10px] bg-red-500 text-white px-1 py-0.5 rounded">Now</div>
                                        </div>
                                    @endif

                                    @if ($day['flights']->isEmpty())
                                        <div class="absolute inset-0 flex items-center justify-center text-gray-400 dark:text-gray-500 text-sm">No flights</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Upcoming Flights Summary -->
            @if($upcomingFlights->count() > 0)
                <div class="card-airline p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Next 5 Flights</h3>
                    <div class="grid md:grid-cols-5 gap-4">
                        @foreach($upcomingFlights->take(5) as $flight)
                            <div class="text-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <div class="text-xs text-gray-500 dark:text-gray-400 mb-1">
                                    {{ $flight->flight_date->format('M j') }}
                                </div>
                                <div class="font-mono font-semibold text-sm text-gray-900 dark:text-white">
                                    {{ $company->iata_code ?? substr($company->name, 0, 2) }}{{ $flight->flight_number }}
                                </div>
                                <div class="text-xs text-gray-600 dark:text-gray-400 mt-1">
                                    @php
                                        $originCode = data_get($flight, 'originAirport.iata_code') ?? ($flight->origin_airport_code ?? '---');
                                        $destCode = data_get($flight, 'destinationAirport.iata_code') ?? ($flight->destination_airport_code ?? '---');
                                    @endphp
                                    {{ $originCode }} → {{ $destCode }}
                                </div>
                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    {{ $flight->scheduled_departure->format('H:i') }}
                                </div>
                                <div class="mt-2">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                        {{ $flight->status_badge_color === 'blue' ? 'bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-200' : '' }}
                                        {{ $flight->status_badge_color === 'green' ? 'bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-200' : '' }}
                                        {{ $flight->status_badge_color === 'yellow' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-800 dark:text-yellow-200' : '' }}
                                        {{ $flight->status_badge_color === 'red' ? 'bg-red-100 text-red-800 dark:bg-red-800 dark:text-red-200' : '' }}">
                                        {{ \App\Models\ScheduledFlight::STATUSES[$flight->status] }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    <style>
        /* 24 equal columns grid */
        .grid-cols-24 {
            display: grid;
            grid-template-columns: repeat(24, minmax(0, 1fr));
        }
        /* Timeline specific styles */
        .timeline-container {
            position: relative;
            scrollbar-width: thin;
            scrollbar-color: #9ca3af #f3f4f6;
            overflow: auto;
            max-height: 600px;
        }

        .timeline-container::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        .timeline-container::-webkit-scrollbar-track {
            background: #f3f4f6;
            border-radius: 4px;
        }

        .timeline-container::-webkit-scrollbar-thumb {
            background: #9ca3af;
            border-radius: 4px;
        }

        .timeline-container::-webkit-scrollbar-thumb:hover {
            background: #6b7280;
        }

        /* Ensure current time indicator is always visible */
        #currentTimeIndicator {
            pointer-events: none;
            z-index: 50;
            border-radius: 2px;
        }

        #currentTimeIndicator .w-0\.5 {
            background: #ef4444;
            box-shadow: 0 0 8px rgba(239, 68, 68, 0.8);
            animation: pulse 2s infinite;
        }

        #currentTimeIndicator .bg-red-500 {
            background: #ef4444;
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.7;
            }
        }

        /* Sticky positioning for better UX */
        .sticky-header {
            position: sticky;
            top: 0;
            z-index: 10;
            background: white;
        }

        .sticky-date-column {
            position: sticky;
            left: 0;
            z-index: 20;
            background: #f9fafb;
        }

        /* Dark mode adjustments */
        .dark .sticky-header {
            background: #1f2937;
        }

        .dark .sticky-date-column {
            background: #374151;
        }

        /* Ensure timeline content is properly positioned */
        .timeline-container > div {
            position: relative;
            min-width: calc(96px + 24 * 64px); /* Date column + 24 hours */
            height: auto;
        }

        /* Ensure the current time indicator is properly styled */
        #currentTimeIndicator {
            pointer-events: none;
            z-index: 50;
            border-radius: 2px;
        }

        /* Make sure the timeline rows don't interfere with the indicator */
        .timeline-container .flex {
            position: relative;
        }
    </style>

    <script>
        // Current Time Indicator for Weekly Schedule
        function initializeCurrentTimeIndicator() {
            const indicator = document.getElementById('currentTimeIndicator');
            const timeLabel = document.getElementById('currentTimeLabel');
            const timelineContainer = document.querySelector('.timeline-container');

            if (!indicator || !timeLabel || !timelineContainer) {
                return;
            }

            // Week date range from PHP
            const weekStartDate = new Date('{{ $weekStartDate->format('Y-m-d') }}');
            const weekEndDate = new Date('{{ $weekEndDate->format('Y-m-d') }}');

            function updateCurrentTimeIndicator() {
                const now = new Date();
                const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());

                // Check if current date is within the displayed week
                const isCurrentWeek = today >= weekStartDate && today <= weekEndDate;

                if (!isCurrentWeek) {
                    indicator.classList.add('hidden');
                    return;
                }

                // Calculate current time position
                const currentHour = now.getHours() + (now.getMinutes() / 60);
                const leftPosition = 96 + (currentHour * 64); // 96px offset for date column + 64px per hour

                // Position the indicator inside the container
                indicator.style.left = leftPosition + 'px';
                indicator.style.top = '0px';
                indicator.style.height = '100%';
                indicator.classList.remove('hidden');

                // Update time label
                timeLabel.textContent = now.toLocaleTimeString([], {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false
                });

                // Auto-scroll to keep current time visible
                const containerWidth = timelineContainer.clientWidth;
                const scrollLeft = timelineContainer.scrollLeft;
                const indicatorLeft = leftPosition;
                const visibleStart = scrollLeft;
                const visibleEnd = scrollLeft + containerWidth;
                if (indicatorLeft < visibleStart + 100 || indicatorLeft > visibleEnd - 100) {
                    const targetScroll = Math.max(0, indicatorLeft - (containerWidth / 2));
                    timelineContainer.scrollTo({ left: targetScroll, behavior: 'smooth' });
                }
            }

            // Auto-scroll to current time on page load
            function scrollToCurrentTime() {
                const now = new Date();
                const currentHour = now.getHours() + (now.getMinutes() / 60);
                const leftPosition = 96 + (currentHour * 64);

                // Calculate scroll position to center current time
                const containerWidth = timelineContainer.clientWidth;
                const targetScrollLeft = Math.max(0, leftPosition - 96 - (containerWidth / 2));

                timelineContainer.scrollTo({
                    left: targetScrollLeft,
                    behavior: 'smooth'
                });

                // Update indicator position after scrolling
                setTimeout(updateCurrentTimeIndicator, 300);
            }

            // Initial setup
            updateCurrentTimeIndicator();
            setTimeout(scrollToCurrentTime, 300);

            // Update every minute
            setInterval(updateCurrentTimeIndicator, 60000);

            // Update on scroll
            timelineContainer.addEventListener('scroll', updateCurrentTimeIndicator);

            // Update on window resize
            window.addEventListener('resize', updateCurrentTimeIndicator);

            // Update when the page becomes visible
            document.addEventListener('visibilitychange', () => {
                if (!document.hidden) {
                    updateCurrentTimeIndicator();
                }
            });

            // No observers to avoid performance issues

            // Add event listener for jump to current time button
            const jumpButton = document.getElementById('jumpToCurrentTime');
            if (jumpButton) {
                jumpButton.addEventListener('click', () => {
                    scrollToCurrentTime();
                    setTimeout(updateCurrentTimeIndicator, 300);
                });
            }
        }

        // Initialize when page loads
        document.addEventListener('DOMContentLoaded', initializeCurrentTimeIndicator);
    </script>
</x-app-layout>