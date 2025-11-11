<?php

namespace App\Services\NPC\Actions;

use App\Models\Route;
use App\Models\FareStructure;
use App\Models\FareBucket;
use Exception;

class SetRouteFares implements Action
{
    public function execute(array $data)
    {
        try {
            $route = Route::find($data['routeId']);
            if (!$route) {
                throw new Exception("Route with ID '{$data['routeId']}' not found.");
            }

            // Get or create fare structure for this route
            $fareStructure = FareStructure::firstOrCreate([
                'route_id' => $route->id,
            ], [
                'currency' => 'USD',
                'is_active' => true,
            ]);

            // Define fare buckets with prices
            $fareBuckets = $data['fareBuckets'] ?? [];

            if (empty($fareBuckets)) {
                throw new Exception("No fare buckets provided. Please specify at least one fare bucket.");
            }

            $createdBuckets = [];

            foreach ($fareBuckets as $bucketData) {
                $bucketClass = $bucketData['class'] ?? 'economy';
                $price = $bucketData['price'] ?? 0;
                $availability = $bucketData['availability'] ?? 100;

                if ($price <= 0) {
                    throw new Exception("Price must be greater than 0 for {$bucketClass} class.");
                }

                // Create or update fare bucket
                $bucket = FareBucket::updateOrCreate([
                    'fare_structure_id' => $fareStructure->id,
                    'class' => $bucketClass,
                ], [
                    'base_price' => $price,
                    'availability_percentage' => $availability,
                    'restrictions' => $bucketData['restrictions'] ?? null,
                ]);

                $createdBuckets[] = [
                    'class' => $bucketClass,
                    'price' => $price,
                    'availability' => $availability,
                ];
            }

            return [
                'success' => true,
                'message' => "Fares updated successfully for route {$route->flight_number}",
                'route_id' => $route->id,
                'fare_structure_id' => $fareStructure->id,
                'fare_buckets' => $createdBuckets,
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    public function getInputDefinitionAsArray(): array
    {
        return [
            'routeId' => 'The ID of the route to set fares for',
            'fareBuckets' => 'Array of fare buckets with class, price, and availability. Example: [{"class": "economy", "price": 150, "availability": 80}, {"class": "business", "price": 450, "availability": 20}]',
        ];
    }

    public function getIdentifier(): string
    {
        return 'setRouteFares';
    }

    public function getDescription(): string
    {
        return 'Set or update fare prices for a route with different fare buckets (economy, business, first class)';
    }
}
