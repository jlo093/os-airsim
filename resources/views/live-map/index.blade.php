<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Live Flight Map
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Real-time positions of all in-air flights worldwide
                </p>
            </div>
            <div class="flex items-center space-x-4">
                <div class="flex items-center space-x-2 text-sm text-gray-600 dark:text-gray-400">
                    <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                    <span>Live</span>
                </div>
                <div id="flightCount" class="text-sm text-gray-600 dark:text-gray-400">
                    Loading flights...
                </div>
            </div>
        </div>
    </x-slot>

    <div class="relative h-screen">
        <!-- Map Container -->
        <div id="map" class="absolute inset-0 z-0"></div>
        
        <!-- Map Controls -->
        <div class="absolute top-4 left-4 z-10 space-y-2">
            <!-- Flight Type Filters -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 space-y-3">
                <h3 class="text-sm font-medium text-gray-900 dark:text-gray-100">Flight Types</h3>
                <div class="space-y-2">
                    <label class="flex items-center">
                        <input type="checkbox" id="showScheduled" checked class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Scheduled Flights</span>
                        <div class="ml-2 w-3 h-3 bg-blue-500 rounded-full"></div>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" id="showRepositioning" checked class="rounded border-gray-300 text-gray-600 focus:ring-gray-500">
                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Ferry Flights</span>
                        <div class="ml-2 w-3 h-3 bg-gray-500 rounded-full"></div>
                    </label>
                </div>
            </div>

            <!-- Airline Filter -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4">
                <h3 class="text-sm font-medium text-gray-900 dark:text-gray-100 mb-2">Airline Filter</h3>
                <select id="airlineFilter" class="w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md">
                    <option value="">All Airlines</option>
                </select>
            </div>

            <!-- Airport Display -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 space-y-3">
                <h3 class="text-sm font-medium text-gray-900 dark:text-gray-100">Airports</h3>
                <div class="space-y-2">
                    <label class="flex items-center">
                        <input type="checkbox" id="showAirports" checked class="rounded border-gray-300 text-yellow-600 focus:ring-yellow-500">
                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Show Airports</span>
                        <div class="ml-2 w-3 h-3 bg-yellow-500 rounded-full"></div>
                    </label>
                </div>
            </div>
        </div>

        <!-- Flight Info Panel -->
        <div id="flightInfo" class="absolute top-4 right-4 z-10 w-80 bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 hidden">
            <div class="flex justify-between items-start mb-3">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100" id="selectedFlightNumber">Flight Info</h3>
                <button onclick="closeFlightInfo()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div id="flightInfoContent" class="space-y-3 text-sm">
                <!-- Flight info will be populated by JavaScript -->
            </div>
        </div>

        <!-- Airport Info Panel -->
        <div id="airportInfo" class="absolute top-4 right-4 z-10 w-80 bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 hidden">
            <div class="flex justify-between items-start mb-3">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100" id="selectedAirportCode">Airport Info</h3>
                <button onclick="closeAirportInfo()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div id="airportInfoContent" class="space-y-3 text-sm">
                <!-- Airport info will be populated by JavaScript -->
            </div>
        </div>

        <!-- Legend -->
        <div class="absolute bottom-4 left-4 z-10 bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4">
            <h3 class="text-sm font-medium text-gray-900 dark:text-gray-100 mb-2">Legend</h3>
            <div class="space-y-3 text-xs">
                <!-- Flights -->
                <div>
                    <div class="text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Flights</div>
                    <div class="space-y-1">
                        <div class="flex items-center space-x-2">
                            <div class="w-4 h-4 bg-blue-500 rounded-full"></div>
                            <span class="text-gray-700 dark:text-gray-300">Scheduled Flight</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <div class="w-4 h-4 bg-gray-500 rounded-full"></div>
                            <span class="text-gray-700 dark:text-gray-300">Ferry/Repositioning</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <div class="w-4 h-4 bg-green-500 rounded-full"></div>
                            <span class="text-gray-700 dark:text-gray-300">Landing</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <div class="w-4 h-4 bg-orange-500 rounded-full"></div>
                            <span class="text-gray-700 dark:text-gray-300">Takeoff</span>
                        </div>
                    </div>
                </div>
                
                <!-- Airports -->
                <div>
                    <div class="text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Airports</div>
                    <div class="space-y-1">
                        <div class="flex items-center space-x-2">
                            <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                            <span class="text-gray-700 dark:text-gray-300">Airport</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Load Leaflet.js CSS and JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        let map;
        let flightMarkers = {};
        let flightPaths = {};
        let flightData = [];
        let selectedFlightId = null;
        let airportMarkers = {};
        let airportData = [];
        let selectedAirportId = null;

        // Initialize the map
        function initMap() {
            map = L.map('map').setView([50.0, 10.0], 5); // Centered on Europe

            // Add OpenStreetMap tiles
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);

            // Load initial flight data and airports
            loadFlights();
            loadAirports();

            // Set up auto-refresh
            setInterval(loadFlights, 30000); // Refresh every 30 seconds

            // Re-render markers on zoom to scale icons with zoom level
            map.on('zoomend', () => {
                updateFlightMarkers(flightData);
                updateAirportMarkers(airportData);
            });
        }

        // Load flight data from API
        async function loadFlights() {
            try {
                const response = await fetch('/api/live-flights');
                flightData = await response.json();
                
                updateFlightCount(flightData.length);
                updateAirlineFilter(flightData);
                updateFlightMarkers(flightData);
            } catch (error) {
                console.error('Error loading flights:', error);
                document.getElementById('flightCount').textContent = 'Error loading flights';
            }
        }

        // Load airport data from API
        async function loadAirports() {
            try {
                const response = await fetch('/api/airports');
                airportData = await response.json();
                
                updateAirportMarkers(airportData);
            } catch (error) {
                console.error('Error loading airports:', error);
            }
        }

        // Update flight count display
        function updateFlightCount(count) {
            document.getElementById('flightCount').textContent = `${count} flights in air`;
        }

        // Update airline filter dropdown
        function updateAirlineFilter(flights) {
            const airlineFilter = document.getElementById('airlineFilter');
            const currentValue = airlineFilter.value;
            
            // Get unique airlines
            const airlines = [...new Set(flights.map(f => f.airline))].sort();
            
            // Clear and repopulate options
            airlineFilter.innerHTML = '<option value="">All Airlines</option>';
            airlines.forEach(airline => {
                const option = document.createElement('option');
                option.value = airline;
                option.textContent = airline;
                if (airline === currentValue) option.selected = true;
                airlineFilter.appendChild(option);
            });
        }

        // Update flight markers on map
        function updateFlightMarkers(flights) {
            // Clear existing markers
            Object.values(flightMarkers).forEach(marker => map.removeLayer(marker));
            Object.values(flightPaths).forEach(path => map.removeLayer(path));
            flightMarkers = {};
            flightPaths = {};

            // Filter flights based on UI controls
            const showScheduled = document.getElementById('showScheduled').checked;
            const showRepositioning = document.getElementById('showRepositioning').checked;
            const selectedAirline = document.getElementById('airlineFilter').value;

            const filteredFlights = flights.filter(flight => {
                if (!showScheduled && flight.type === 'scheduled') return false;
                if (!showRepositioning && flight.type === 'repositioning') return false;
                if (selectedAirline && flight.airline !== selectedAirline) return false;
                return true;
            });

            // Add markers for each flight
            filteredFlights.forEach(flight => {
                addFlightToMap(flight);
            });

            // If a flight is selected, re-draw its route line
            if (selectedFlightId) {
                const selected = filteredFlights.find(f => f.id === selectedFlightId);
                if (selected) {
                    drawFlightPath(selected, getFlightColor(selected));
                }
            }
        }

        // Update airport markers on map
        function updateAirportMarkers(airports) {
            // Clear existing airport markers
            Object.values(airportMarkers).forEach(marker => map.removeLayer(marker));
            airportMarkers = {};

            // Only show airports if the checkbox is checked
            const showAirports = document.getElementById('showAirports').checked;
            if (!showAirports) return;

            // Add markers for all airports
            airports.forEach(airport => {
                addAirportToMap(airport);
            });
        }

        // Add individual airport to map
        function addAirportToMap(airport) {
            // Use same yellow color for all airports
            const color = '#eab308'; // yellow-500
            
            // Calculate zoom-responsive size
            const baseSize = 12; // Larger base size
            const scale = getZoomScale(map.getZoom());
            const size = Math.round(baseSize * scale);

            // Create airport icon
            const airportIcon = L.divIcon({
                className: 'airport-marker',
                html: `<div class="airport-icon" style="background-color: ${color}; width: ${size}px; height: ${size}px; transform: scale(${scale});"></div>`,
                iconSize: [size, size],
                iconAnchor: [size/2, size/2]
            });

            // Create marker
            const marker = L.marker([airport.latitude, airport.longitude], {
                icon: airportIcon
            }).addTo(map);

            // Add click event
            marker.on('click', () => {
                selectedAirportId = airport.id;
                closeFlightInfo(); // Close flight info if open
                showAirportInfo(airport);
            });

            // Store reference
            airportMarkers[airport.id] = marker;

            // Add tooltip - only show if zoom level is high enough
            if (map.getZoom() >= 6 || airport.size_category === 'major') {
                marker.bindTooltip(`
                    <strong>${airport.iata_code}</strong><br>
                    ${airport.name}<br>
                    ${airport.city}, ${airport.country}<br>
                    ${airport.active_flights} active flights
                `, {
                    direction: 'top',
                    offset: [0, -5]
                });
            }
        }

        // Add individual flight to map
        function addFlightToMap(flight) {
            // Determine marker color based on flight type and progress
            const color = getFlightColor(flight);

            // Calculate bearing from current position to destination for icon rotation
            const bearing = calculateBearing(
                flight.current_position.lat,
                flight.current_position.lng,
                flight.destination.lat,
                flight.destination.lng
            );

            // Create custom aircraft icon (SVG) rotated to bearing and scaled by zoom
            const scale = getZoomScale(map.getZoom());
            const aircraftIcon = L.divIcon({
                className: 'aircraft-marker',
                html: `
                    <div class="aircraft-icon-wrapper" style="transform: rotate(${bearing}deg) scale(${scale});">
                        <svg class="aircraft-icon" width="32" height="32" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <g fill="#ffffff" stroke="white" stroke-width="0.5">
                                <!-- Nose -->
                                <polygon points="12,1 9.5,3 14.5,3" />
                                <!-- Fuselage -->
                                <rect x="11" y="3" width="2" height="11" />
                                <!-- Wings -->
                                <polygon points="12,8 3.5,12 12,10" />
                                <polygon points="12,8 20.5,12 12,10" />
                                <!-- Tail -->
                                <rect x="10" y="14" width="4" height="2" />
                                <!-- Tailplane -->
                                <polygon points="12,14 7,16 12,15" />
                                <polygon points="12,14 17,16 12,15" />
                            </g>
                        </svg>
                        <div class="aircraft-ping" style="background-color: ${color}"></div>
                    </div>
                `,
                iconSize: [34, 34],
                iconAnchor: [17, 17]
            });

            // Create marker
            const marker = L.marker([flight.current_position.lat, flight.current_position.lng], {
                icon: aircraftIcon
            }).addTo(map);

            // Add click event: show info and draw route line on demand
            marker.on('click', () => {
                selectedFlightId = flight.id;
                clearAllPaths();
                drawFlightPath(flight, color);
                showFlightInfo(flight);
            });

            // Store references
            flightMarkers[flight.id] = marker;

            // Add tooltip
            marker.bindTooltip(`
                <strong>${flight.flight_number}</strong><br>
                ${flight.origin.code} → ${flight.destination.code}<br>
                ${flight.aircraft_type} • ${flight.airline_iata}<br>
                ${Math.round(flight.progress * 100)}% complete
            `, {
                direction: 'top',
                offset: [0, -10]
            });
        }

        // Draw a flight's route line
        function drawFlightPath(flight, color) {
            const path = L.polyline([
                [flight.origin.lat, flight.origin.lng],
                [flight.destination.lat, flight.destination.lng]
            ], {
                color: color,
                weight: 2,
                opacity: 0.3,
                dashArray: flight.type === 'repositioning' ? '5, 10' : null
            }).addTo(map);
            flightPaths[flight.id] = path;
        }

        // Remove all route lines
        function clearAllPaths() {
            Object.values(flightPaths).forEach(path => map.removeLayer(path));
            flightPaths = {};
        }

        // Calculate bearing (degrees) from point A to B
        function calculateBearing(lat1, lon1, lat2, lon2) {
            const toRad = deg => deg * Math.PI / 180;
            const toDeg = rad => rad * 180 / Math.PI;

            const φ1 = toRad(lat1);
            const φ2 = toRad(lat2);
            const Δλ = toRad(lon2 - lon1);

            const y = Math.sin(Δλ) * Math.cos(φ2);
            const x = Math.cos(φ1) * Math.sin(φ2) - Math.sin(φ1) * Math.cos(φ2) * Math.cos(Δλ);
            let θ = Math.atan2(y, x);
            θ = (toDeg(θ) + 360) % 360; // normalize to 0..360
            return θ;
        }

        // Choose color for a flight marker
        function getFlightColor(flight) {
            if (flight.progress < 0.1) {
                return '#f59e0b';
            } else if (flight.progress > 0.9) {
                return '#10b981';
            } else if (flight.type === 'repositioning') {
                return '#6b7280';
            } else {
                return '#3b82f6';
            }
        }

        // Determine scale factor for current zoom
        function getZoomScale(zoom) {
            const baseZoom = 5;
            const factorPerLevel = 0.12; // 12% per zoom level
            const scale = 1 + (zoom - baseZoom) * factorPerLevel;
            return Math.max(0.7, Math.min(3, scale));
        }

        // Show detailed flight information
        function showFlightInfo(flight) {
            const panel = document.getElementById('flightInfo');
            const flightNumber = document.getElementById('selectedFlightNumber');
            const content = document.getElementById('flightInfoContent');

            flightNumber.textContent = flight.flight_number;

            const departureTime = new Date(flight.departure_time).toLocaleTimeString([], {
                hour: '2-digit',
                minute: '2-digit'
            });
            const arrivalTime = new Date(flight.arrival_time).toLocaleTimeString([], {
                hour: '2-digit',
                minute: '2-digit'
            });

            const remainingMinutes = Math.max(0, Math.round(Number(flight.remaining_minutes || 0)));

            content.innerHTML = `
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <div class="text-gray-500 dark:text-gray-400 text-xs">From</div>
                        <div class="font-medium">${flight.origin.code}</div>
                        <div class="text-xs text-gray-600 dark:text-gray-400">${flight.origin.name}</div>
                    </div>
                    <div>
                        <div class="text-gray-500 dark:text-gray-400 text-xs">To</div>
                        <div class="font-medium">${flight.destination.code}</div>
                        <div class="text-xs text-gray-600 dark:text-gray-400">${flight.destination.name}</div>
                    </div>
                </div>
                
                <div class="border-t border-gray-200 dark:border-gray-700 pt-3">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <div class="text-gray-500 dark:text-gray-400 text-xs">Departure</div>
                            <div class="font-medium">${departureTime}</div>
                        </div>
                        <div>
                            <div class="text-gray-500 dark:text-gray-400 text-xs">Arrival</div>
                            <div class="font-medium">${arrivalTime}</div>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-200 dark:border-gray-700 pt-3">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <div class="text-gray-500 dark:text-gray-400 text-xs">Aircraft</div>
                            <div class="font-medium">${flight.aircraft_type}</div>
                        </div>
                        <div>
                            <div class="text-gray-500 dark:text-gray-400 text-xs">Airline</div>
                            <div class="font-medium">${flight.airline}</div>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-200 dark:border-gray-700 pt-3">
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <div class="text-gray-500 dark:text-gray-400 text-xs">Progress</div>
                            <div class="font-medium">${Math.round(flight.progress * 100)}%</div>
                        </div>
                        <div>
                            <div class="text-gray-500 dark:text-gray-400 text-xs">Altitude</div>
                            <div class="font-medium">${flight.altitude.toLocaleString()} ft</div>
                        </div>
                        <div>
                            <div class="text-gray-500 dark:text-gray-400 text-xs">Speed</div>
                            <div class="font-medium">${flight.speed} kts</div>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-200 dark:border-gray-700 pt-3">
                    <div class="text-gray-500 dark:text-gray-400 text-xs">Remaining Time</div>
                    <div class="font-medium">${remainingMinutes} minutes</div>
                </div>

                ${flight.type === 'repositioning' ? '<div class="mt-3 px-2 py-1 bg-gray-100 dark:bg-gray-700 rounded text-xs text-center">Ferry Flight</div>' : ''}
            `;

            panel.classList.remove('hidden');
        }

        // Show detailed airport information
        function showAirportInfo(airport) {
            const panel = document.getElementById('airportInfo');
            const airportCode = document.getElementById('selectedAirportCode');
            const content = document.getElementById('airportInfoContent');

            airportCode.textContent = `${airport.name}`;

            const sizeLabel = {
                'major': 'Major International Hub',
                'medium': 'Regional Airport',
                'small': 'Local Airport'
            }[airport.size_category] || 'Airport';

            // Graphical traffic level (0-10)
            const trafficLevel = Math.max(0, Math.min(10, Math.round(airport.traffic_level || 0)));
            const trafficBars = Array.from({ length: 10 }).map((_, i) => `
                <span class="inline-block w-2 h-3 rounded ${i < trafficLevel ? 'bg-green-500' : 'bg-gray-300 dark:bg-gray-700'}"></span>
            `).join('');

            content.innerHTML = `
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <div class="text-gray-500 dark:text-gray-400 text-xs">Location</div>
                        <div class="font-medium">${airport.city}</div>
                        <div class="text-xs text-gray-600 dark:text-gray-400">${airport.country}</div>
                    </div>
                </div>
                
                <div class="border-t border-gray-200 dark:border-gray-700 pt-3">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <div class="text-gray-500 dark:text-gray-400 text-xs">IATA Code</div>
                            <div class="font-medium">${airport.iata_code}</div>
                        </div>
                        <div>
                            <div class="text-gray-500 dark:text-gray-400 text-xs">ICAO Code</div>
                            <div class="font-medium">${airport.icao_code}</div>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-200 dark:border-gray-700 pt-3">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <div class="text-gray-500 dark:text-gray-400 text-xs">Category</div>
                            <div class="font-medium">${sizeLabel}</div>
                        </div>
                        <div>
                            <div class="text-gray-500 dark:text-gray-400 text-xs">Traffic Level</div>
                            <div class="flex items-center space-x-2 mt-1">
                                <div class="flex space-x-0.5" aria-label="Traffic level ${trafficLevel} out of 10">
                                    ${trafficBars}
                                </div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">${trafficLevel}/10</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-200 dark:border-gray-700 pt-3">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <div class="text-gray-500 dark:text-gray-400 text-xs">Active Flights</div>
                            <div class="font-medium">${airport.active_flights}</div>
                        </div>
                        <div>
                            <div class="text-gray-500 dark:text-gray-400 text-xs">Elevation</div>
                            <div class="font-medium">${airport.elevation_ft ? airport.elevation_ft.toLocaleString() + ' ft' : 'Unknown'}</div>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-200 dark:border-gray-700 pt-3">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <a href="/airports/${airport.id}" class="inline-flex items-center px-3 py-1.5 mt-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-md">View Airport Details</a>
                        </div>
                    </div>
                </div>
            `;

            panel.classList.remove('hidden');
        }

        // Close flight info panel
        function closeFlightInfo() {
            document.getElementById('flightInfo').classList.add('hidden');
            clearAllPaths();
            selectedFlightId = null;
        }

        // Close airport info panel
        function closeAirportInfo() {
            document.getElementById('airportInfo').classList.add('hidden');
            selectedAirportId = null;
        }

        // Event listeners for filters
        document.getElementById('showScheduled').addEventListener('change', () => {
            updateFlightMarkers(flightData);
        });

        document.getElementById('showRepositioning').addEventListener('change', () => {
            updateFlightMarkers(flightData);
        });

        document.getElementById('airlineFilter').addEventListener('change', () => {
            updateFlightMarkers(flightData);
        });

        // Airport filter event listeners
        document.getElementById('showAirports').addEventListener('change', () => {
            updateAirportMarkers(airportData);
        });

        // Initialize map when page loads
        document.addEventListener('DOMContentLoaded', initMap);
    </script>

    <style>
        .aircraft-marker {
            background: transparent;
            border: none;
        }
        .aircraft-icon-wrapper {
            position: relative;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            filter: drop-shadow(0 0 2px rgba(0,0,0,0.4));
        }
        .aircraft-icon {
            pointer-events: none;
        }
        .aircraft-ping {
            position: absolute;
            width: 36px;
            height: 36px;
            border-radius: 9999px;
            opacity: 0.15;
            animation: ping 1.5s cubic-bezier(0, 0, 0.2, 1) infinite;
        }
        @keyframes ping {
            0% { transform: scale(0.6); opacity: 0.25; }
            80%, 100% { transform: scale(1.4); opacity: 0; }
        }
        
        .leaflet-tooltip {
            background: rgba(0, 0, 0, 0.8);
            color: white;
            border: none;
            border-radius: 4px;
            padding: 8px;
            font-size: 12px;
        }

        .airport-marker {
            background: transparent;
            border: none;
        }

        .airport-icon {
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 0 4px rgba(0, 0, 0, 0.3);
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .airport-icon:hover {
            transform: scale(1.3);
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.5);
        }
    </style>
</x-app-layout>