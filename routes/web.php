<?php

use App\Http\Controllers\AircraftMarketController;
use App\Http\Controllers\AirlineController;
use App\Http\Controllers\AirportController;
use App\Http\Controllers\AllianceController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CreditPurchaseController;
use App\Http\Controllers\CrewController;
use App\Http\Controllers\FareEstimatorController;
use App\Http\Controllers\FareStructureController;
use App\Http\Controllers\FinancialController;
use App\Http\Controllers\FleetController;
use App\Http\Controllers\FlightBookingController;
use App\Http\Controllers\FlightSearchController;
use App\Http\Controllers\LiveMapController;
use App\Http\Controllers\FuelController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\MarketAnalysisController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoutePlannerController;
use App\Http\Controllers\ScheduledFlightController;
use App\Http\Controllers\SeatMapController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    $user->load(['companies.homeAirport.country']);
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Credit Purchase Routes
    Route::get('/credits', [CreditPurchaseController::class, 'index'])->name('credits.index');
    Route::get('/credits/history', [CreditPurchaseController::class, 'history'])->name('credits.history');
    Route::post('/credits/purchase', [CreditPurchaseController::class, 'initiatePurchase'])->name('credits.purchase');
    Route::get('/credits/success', [CreditPurchaseController::class, 'success'])->name('credits.success');
    Route::get('/credits/cancel', [CreditPurchaseController::class, 'cancel'])->name('credits.cancel');

    Route::get('/companies/create', [CompanyController::class, 'create'])->name('companies.create');
    Route::post('/companies', [CompanyController::class, 'store'])->name('companies.store');
    Route::get('/companies/{company}', [CompanyController::class, 'show'])->name('companies.show');
    Route::get('/companies/{company}/fleet', [FleetController::class, 'index'])->name('companies.fleet.index');
    Route::patch('/companies/{company}/aircraft/{aircraft}/seat-map', [FleetController::class, 'updateSeatMap'])->name('companies.fleet.update-seat-map');
    Route::post('/companies/{company}/aircraft/{aircraft}/relocate', [FleetController::class, 'relocateAircraft'])->name('companies.fleet.relocate-aircraft');
    Route::get('/companies/{company}/financials/bank-statement', [FinancialController::class, 'bankStatement'])->name('companies.financials.bank-statement');
    Route::get('/companies/{company}/financials/weekly-summary', [FinancialController::class, 'weeklySummary'])->name('companies.financials.weekly-summary');
    
    // Crew Management Routes
    Route::get('/companies/{company}/crew', [CrewController::class, 'index'])->name('companies.crew.index');
    Route::get('/companies/{company}/crew/create', [CrewController::class, 'create'])->name('companies.crew.create');
    Route::post('/companies/{company}/crew', [CrewController::class, 'store'])->name('companies.crew.store');
    Route::get('/companies/{company}/crew/{crewMember}', [CrewController::class, 'show'])->name('companies.crew.show');
    Route::delete('/companies/{company}/crew/{crewMember}', [CrewController::class, 'destroy'])->name('companies.crew.destroy');

    // Fuel Management Routes
    Route::get('/companies/{company}/fuel', [FuelController::class, 'index'])->name('companies.fuel.index');
    Route::get('/companies/{company}/fuel/offers', [FuelController::class, 'offers'])->name('companies.fuel.offers');
    Route::get('/companies/{company}/fuel/create', [FuelController::class, 'create'])->name('companies.fuel.create');
    Route::post('/companies/{company}/fuel', [FuelController::class, 'store'])->name('companies.fuel.store');
    Route::get('/companies/{company}/fuel/prices', [FuelController::class, 'prices'])->name('companies.fuel.prices');
    Route::get('/companies/{company}/fuel/{contract}', [FuelController::class, 'show'])->name('companies.fuel.show');
    Route::post('/companies/{company}/fuel/{contract}/cancel', [FuelController::class, 'cancel'])->name('companies.fuel.cancel');
    
    // Route Planner Routes
    Route::get('/companies/{company}/routes', [RoutePlannerController::class, 'index'])->name('companies.routes.index');
    Route::get('/companies/{company}/routes/create', [RoutePlannerController::class, 'create'])->name('companies.routes.create');
    Route::get('/companies/{company}/routes/create/step1', [RoutePlannerController::class, 'createStep1'])->name('companies.routes.create.step1');
    Route::post('/companies/{company}/routes/create/step1', [RoutePlannerController::class, 'storeStep1'])->name('companies.routes.store.step1');
    Route::get('/companies/{company}/routes/create/step2', [RoutePlannerController::class, 'createStep2'])->name('companies.routes.create.step2');
    Route::post('/companies/{company}/routes/create/step2', [RoutePlannerController::class, 'storeStep2'])->name('companies.routes.store.step2');
    Route::get('/companies/{company}/routes/create/step3', [RoutePlannerController::class, 'createStep3'])->name('companies.routes.create.step3');
    Route::post('/companies/{company}/routes/create/step3', [RoutePlannerController::class, 'storeStep3'])->name('companies.routes.store.step3');
    Route::get('/companies/{company}/routes/{route}', [RoutePlannerController::class, 'show'])->name('companies.routes.show');
    Route::delete('/companies/{company}/routes/{route}', [RoutePlannerController::class, 'destroy'])->name('companies.routes.destroy');
    Route::post('/companies/{company}/routes/calculate-arrival-connections', [RoutePlannerController::class, 'calculateArrivalAndConnections'])->name('companies.routes.calculate-arrival-connections');
    
    // Scheduled Flights Routes
    Route::get('/companies/{company}/scheduled-flights', [ScheduledFlightController::class, 'index'])->name('companies.scheduled-flights.index');
    Route::get('/companies/{company}/aircraft/{aircraft}/scheduled-flights', [ScheduledFlightController::class, 'aircraft'])->name('companies.scheduled-flights.aircraft');
    Route::get('/companies/{company}/scheduled-flights/{scheduledFlight}', [ScheduledFlightController::class, 'show'])->name('companies.scheduled-flights.show');
    Route::patch('/companies/{company}/scheduled-flights/{scheduledFlight}', [ScheduledFlightController::class, 'update'])->name('companies.scheduled-flights.update');
    Route::delete('/companies/{company}/scheduled-flights/{scheduledFlight}/cancel', [ScheduledFlightController::class, 'cancel'])->name('companies.scheduled-flights.cancel');

    // Market Analysis Routes
    Route::get('/companies/{company}/market-analysis', [MarketAnalysisController::class, 'index'])->name('companies.market-analysis.index');
    Route::post('/companies/{company}/market-analysis/analyze', [MarketAnalysisController::class, 'analyze'])->name('companies.market-analysis.analyze');

    // Seat Map Management Routes
    Route::get('/companies/{company}/seat-maps', [SeatMapController::class, 'globalIndex'])->name('companies.seat-maps.index');
    Route::get('/companies/{company}/aircraft-base-types/{aircraftBaseType}/seat-maps', [SeatMapController::class, 'index'])->name('companies.aircraft-base-types.seat-maps.index');
    Route::get('/companies/{company}/aircraft-base-types/{aircraftBaseType}/seat-maps/create', [SeatMapController::class, 'create'])->name('companies.aircraft-base-types.seat-maps.create');
    Route::post('/companies/{company}/aircraft-base-types/{aircraftBaseType}/seat-maps', [SeatMapController::class, 'store'])->name('companies.aircraft-base-types.seat-maps.store');
    Route::get('/companies/{company}/aircraft-base-types/{aircraftBaseType}/seat-maps/{seatMap}', [SeatMapController::class, 'show'])->name('companies.aircraft-base-types.seat-maps.show');
    Route::get('/companies/{company}/aircraft-base-types/{aircraftBaseType}/seat-maps/{seatMap}/edit', [SeatMapController::class, 'edit'])->name('companies.aircraft-base-types.seat-maps.edit');
    Route::patch('/companies/{company}/aircraft-base-types/{aircraftBaseType}/seat-maps/{seatMap}', [SeatMapController::class, 'update'])->name('companies.aircraft-base-types.seat-maps.update');
    Route::delete('/companies/{company}/aircraft-base-types/{aircraftBaseType}/seat-maps/{seatMap}', [SeatMapController::class, 'destroy'])->name('companies.aircraft-base-types.seat-maps.destroy');
    
    // Fare Structure Management Routes
    Route::get('/companies/{company}/fare-structures', [FareStructureController::class, 'index'])->name('companies.fare-structures.index');
    Route::get('/companies/{company}/fare-structures/create', [FareStructureController::class, 'create'])->name('companies.fare-structures.create');
    Route::post('/companies/{company}/fare-structures', [FareStructureController::class, 'store'])->name('companies.fare-structures.store');
    Route::get('/companies/{company}/fare-structures/{fareStructure}', [FareStructureController::class, 'show'])->name('companies.fare-structures.show');
    Route::get('/companies/{company}/fare-structures/{fareStructure}/edit', [FareStructureController::class, 'edit'])->name('companies.fare-structures.edit');
    Route::patch('/companies/{company}/fare-structures/{fareStructure}', [FareStructureController::class, 'update'])->name('companies.fare-structures.update');
    Route::delete('/companies/{company}/fare-structures/{fareStructure}', [FareStructureController::class, 'destroy'])->name('companies.fare-structures.destroy');
    Route::post('/companies/{company}/fare-structures/{fareStructure}/save-as-template', [FareStructureController::class, 'saveAsTemplate'])->name('companies.fare-structures.save-as-template');
    Route::post('/companies/{company}/fare-structures/copy-from-template', [FareStructureController::class, 'copyFromTemplate'])->name('companies.fare-structures.copy-from-template');

    // Fare Estimator Routes
    Route::get('/companies/{company}/fare-estimator', [FareEstimatorController::class, 'index'])->name('fare-estimator.index');
    Route::get('/companies/{company}/fare-estimator/routes/{route}', [FareEstimatorController::class, 'calculate'])->name('fare-estimator.calculate');

    // API Routes for seat maps
    Route::get('/api/aircraft-base-types/{aircraftBaseType}/seat-maps', [SeatMapController::class, 'apiIndex']);
    
    // API Routes for airports
    Route::get('/api/airports', [AirportController::class, 'apiIndex']);
    Route::get('/api/flight-calculation', [AirportController::class, 'calculateFlight']);
    
    // Airport Explorer Routes
    Route::get('/airports', [AirportController::class, 'index'])->name('airports.index');
    Route::get('/airports/country/{country}', [AirportController::class, 'byCountry'])->name('airports.by-country');
    Route::get('/airports/{airport}', [AirportController::class, 'show'])->name('airports.show');
    
    // Airport Slot Management API Routes
    Route::get('/api/airports/{airport}/slot-utilization', [AirportController::class, 'slotUtilization'])->name('api.airports.slot-utilization');
    Route::get('/api/airports/{airport}/slot-availability', [AirportController::class, 'slotAvailability'])->name('api.airports.slot-availability');
    Route::post('/api/airports/{airport}/request-slot', [AirportController::class, 'requestSlot'])->name('api.airports.request-slot');
    Route::post('/api/airports/{airport}/release-slot', [AirportController::class, 'releaseSlot'])->name('api.airports.release-slot');

    // Airlines Routes
    Route::get('/airlines', [AirlineController::class, 'index'])->name('airlines.index');
    Route::get('/airlines/{airline}', [AirlineController::class, 'show'])->name('airlines.show');
    
    // Flight Search Routes
    Route::get('/flight-search', [FlightSearchController::class, 'index'])->name('flight-search.index');
    Route::post('/flight-search', [FlightSearchController::class, 'search'])->name('flight-search.search');
    Route::get('/flight-search/details/{flight}', [FlightSearchController::class, 'details'])->name('flight-search.details');

    // Live Map Routes
    Route::get('/live-map', [LiveMapController::class, 'index'])->name('live-map.index');
    Route::get('/api/live-flights', [LiveMapController::class, 'getFlights'])->name('live-map.flights');
    Route::get('/api/airports', [LiveMapController::class, 'getAirports'])->name('live-map.airports');
    
    // Flight Booking Routes
    Route::get('/flight-booking/{flight}/{fareBucket}/select-company', [FlightBookingController::class, 'selectCompany'])->name('flight-booking.select-company');
    Route::post('/flight-booking/{flight}/{fareBucket}/book', [FlightBookingController::class, 'book'])->name('flight-booking.book');
    
    // Aircraft Market Routes
    Route::get('/companies/{company}/aircraft-market/factory', [AircraftMarketController::class, 'factoryIndex'])->name('aircraft-market.factory');
    Route::get('/companies/{company}/aircraft-market/factory/{manufacturer}', [AircraftMarketController::class, 'factoryManufacturer'])->name('aircraft-market.factory.manufacturer');
    Route::get('/companies/{company}/aircraft-market/second-hand', [AircraftMarketController::class, 'secondHandIndex'])->name('aircraft-market.second-hand');
    Route::post('/companies/{company}/aircraft-market/factory/purchase', [AircraftMarketController::class, 'purchaseFromFactory'])->name('aircraft-market.factory.purchase');
    Route::post('/companies/{company}/aircraft-market/factory/lease', [AircraftMarketController::class, 'leaseFromFactory'])->name('aircraft-market.factory.lease');
    Route::post('/companies/{company}/aircraft-market/second-hand/{aircraft}/purchase', [AircraftMarketController::class, 'purchaseSecondHand'])->name('aircraft-market.second-hand.purchase');
    Route::post('/companies/{company}/aircraft/{aircraft}/list-for-sale', [AircraftMarketController::class, 'listForSale'])->name('aircraft.list-for-sale');
    Route::post('/companies/{company}/aircraft/{aircraft}/remove-from-sale', [AircraftMarketController::class, 'removeFromSale'])->name('aircraft.remove-from-sale');
    Route::post('/companies/{company}/aircraft/{aircraft}/terminate-lease', [AircraftMarketController::class, 'terminateLease'])->name('aircraft.terminate-lease');

    // Maintenance Routes
    Route::get('/companies/{company}/maintenance', [MaintenanceController::class, 'index'])->name('companies.maintenance.index');
    Route::post('/companies/{company}/maintenance/select-provider', [MaintenanceController::class, 'selectProvider'])->name('companies.maintenance.select-provider');
    Route::post('/companies/{company}/maintenance/extend-selection', [MaintenanceController::class, 'extendSelection'])->name('companies.maintenance.extend-selection');
    Route::get('/companies/{company}/maintenance/fleet-status', [MaintenanceController::class, 'getFleetStatus'])->name('companies.maintenance.fleet-status');
    Route::get('/api/maintenance-providers/{provider}', [MaintenanceController::class, 'getProviderDetails'])->name('api.maintenance-providers.details');

    // Alliance Routes
    Route::get('/companies/{company}/alliances', [AllianceController::class, 'index'])->name('companies.alliances.index');
    Route::get('/companies/{company}/alliances/create', [AllianceController::class, 'create'])->name('companies.alliances.create');
    Route::post('/companies/{company}/alliances', [AllianceController::class, 'store'])->name('companies.alliances.store');
    Route::get('/companies/{company}/alliances/{alliance}', [AllianceController::class, 'show'])->name('companies.alliances.show');
    Route::get('/companies/{company}/alliances/{alliance}/edit', [AllianceController::class, 'edit'])->name('companies.alliances.edit');
    Route::patch('/companies/{company}/alliances/{alliance}', [AllianceController::class, 'update'])->name('companies.alliances.update');
    Route::delete('/companies/{company}/alliances/{alliance}', [AllianceController::class, 'destroy'])->name('companies.alliances.destroy');
    Route::post('/companies/{company}/alliances/{alliance}/join', [AllianceController::class, 'join'])->name('companies.alliances.join');
    Route::delete('/companies/{company}/alliances/{alliance}/leave', [AllianceController::class, 'leave'])->name('companies.alliances.leave');
    Route::post('/companies/{company}/alliances/{alliance}/members/{applicant}/approve', [AllianceController::class, 'approveMember'])->name('companies.alliances.members.approve');
    Route::delete('/companies/{company}/alliances/{alliance}/members/{member}/remove', [AllianceController::class, 'removeMember'])->name('companies.alliances.members.remove');
});

// Webhook route (not protected by auth middleware)
Route::post('/credits/webhook', [CreditPurchaseController::class, 'webhook'])->name('credits.webhook');

require __DIR__.'/auth.php';
