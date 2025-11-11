<?php

namespace App\Providers;

use App\Models\AircraftFlight;
use App\Models\ScheduledFlight;
use App\Observers\AircraftFlightObserver;
use App\Observers\ScheduledFlightObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register observers for automatic flight cost processing
        ScheduledFlight::observe(ScheduledFlightObserver::class);
        AircraftFlight::observe(AircraftFlightObserver::class);
    }
}
