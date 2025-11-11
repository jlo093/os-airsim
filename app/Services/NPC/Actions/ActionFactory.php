<?php

namespace App\Services\NPC\Actions;

use Exception;

class ActionFactory
{
    /**
     * @throws Exception
     */
    public static function make(string $actionName): Action
    {
        return match ($actionName) {
            'createRoute' => new CreateRoute(),
            'purchaseAircraft' => new PurchaseAircraft(),
            'leaseAircraft' => new LeaseAircraft(),
            'sellAircraft' => new SellAircraft(),
            'relocateAircraft' => new RelocateAircraft(),
            'hireCrew' => new HireCrew(),
            'deleteRoute' => new DeleteRoute(),
            'updateRouteStatus' => new UpdateRouteStatus(),
            'setRouteFares' => new SetRouteFares(),
            'selectMaintenanceProvider' => new SelectMaintenanceProvider(),
            'wait' => new Wait(),
            'fetchRoutes' => new FetchRoutes(),
            'fetchAircrafts' => new FetchAircrafts(),
            'fetchUsedAircrafts' => new FetchUsedAircrafts(),
            'fetchFleet' => new FetchFleet(),
            'fetchAirports' => new FetchAirports(),
            'fetchAirportDetails' => new FetchAirportDetails(),
            'fetchSeatMaps' => new FetchSeatMaps(),
            'fetchFareStructures' => new FetchFareStructures(),
            'createSeatMap' => new CreateSeatMap(),
            default => throw new Exception("Unknown action '{$actionName}'."),
        };
    }

    public static function all(): array
    {
        return [
            new CreateRoute(),
            new PurchaseAircraft(),
            new LeaseAircraft(),
            new SellAircraft(),
            new RelocateAircraft(),
            new HireCrew(),
            new DeleteRoute(),
            new UpdateRouteStatus(),
            new SetRouteFares(),
            new SelectMaintenanceProvider(),
            new Wait(),
            new FetchRoutes(),
            new FetchAircrafts(),
            new FetchUsedAircrafts(),
            new FetchFleet(),
            new FetchAirports(),
            new FetchAirportDetails(),
            new FetchSeatMaps(),
            new FetchFareStructures(),
            new CreateSeatMap(),
        ];
    }
}
