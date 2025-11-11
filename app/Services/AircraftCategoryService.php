<?php

namespace App\Services;

use App\Models\AircraftBaseType;
use App\Models\Company;

class AircraftCategoryService
{
    /**
     * Aircraft categories
     */
    const CATEGORY_REGIONAL = 'regional';
    const CATEGORY_NARROWBODY = 'narrowbody';
    const CATEGORY_WIDEBODY = 'widebody';

    /**
     * Determine aircraft category based on characteristics
     */
    public function getAircraftCategory(AircraftBaseType $aircraftBaseType): string
    {
        $passengerCapacity = $aircraftBaseType->passenger_capacity ?? 0;
        $mtow = $aircraftBaseType->mtow_tonnes ?? 0;
        $modelName = strtolower($aircraftBaseType->model_name ?? '');

        // Regional/Turboprop aircraft (small capacity or turboprop)
        if ($passengerCapacity <= 100 ||
            str_contains($modelName, 'atr') ||
            str_contains($modelName, 'q400') ||
            str_contains($modelName, 'dash') ||
            str_contains($modelName, 'twin otter') ||
            str_contains($modelName, 'islander') ||
            str_contains($modelName, 'pc-12') ||
            str_contains($modelName, 'caravan') ||
            str_contains($modelName, 'cessna') ||
            str_contains($modelName, 'beechcraft') ||
            str_contains($modelName, 'crj') ||
            str_contains($modelName, 'embraer e1') ||
            str_contains($modelName, 'e190') ||
            str_contains($modelName, 'e195') ||
            $mtow < 30) {
            return self::CATEGORY_REGIONAL;
        }

        // Large widebody (high capacity or widebody indicators)
        if ($passengerCapacity >= 250 ||
            $mtow >= 180 ||
            str_contains($modelName, '777') ||
            str_contains($modelName, '787') ||
            str_contains($modelName, 'a330') ||
            str_contains($modelName, 'a340') ||
            str_contains($modelName, 'a350') ||
            str_contains($modelName, 'a380')) {
            return self::CATEGORY_WIDEBODY;
        }

        // Default: Small to medium narrowbody (737, A320, etc.)
        return self::CATEGORY_NARROWBODY;
    }

    /**
     * Determine the predominant aircraft category for a company's fleet
     */
    public function getCompanyFleetCategory(Company $company): string
    {
        $aircraft = $company->aircraft()->with('baseType')->get();

        if ($aircraft->isEmpty()) {
            return self::CATEGORY_NARROWBODY; // Default
        }

        // Count aircraft by category
        $categoryCounts = [
            self::CATEGORY_REGIONAL => 0,
            self::CATEGORY_NARROWBODY => 0,
            self::CATEGORY_WIDEBODY => 0,
        ];

        foreach ($aircraft as $plane) {
            if ($plane->baseType) {
                $category = $this->getAircraftCategory($plane->baseType);
                $categoryCounts[$category]++;
            }
        }

        // Return the predominant category
        arsort($categoryCounts);
        return array_key_first($categoryCounts);
    }

    /**
     * Get crew salary defaults based on aircraft category
     */
    public function getCrewSalaryDefaults(string $category): array
    {
        return match($category) {
            self::CATEGORY_REGIONAL => [
                'captain' => 4000,
                'first_officer' => 3000,
                'flight_attendant' => 2500,
            ],
            self::CATEGORY_NARROWBODY => [
                'captain' => 8000,
                'first_officer' => 5000,
                'flight_attendant' => 3000,
            ],
            self::CATEGORY_WIDEBODY => [
                'captain' => 12000,
                'first_officer' => 7000,
                'flight_attendant' => 3500,
            ],
            default => [
                'captain' => 8000,
                'first_officer' => 5000,
                'flight_attendant' => 3000,
            ],
        };
    }

    /**
     * Get category label for display
     */
    public function getCategoryLabel(string $category): string
    {
        return match($category) {
            self::CATEGORY_REGIONAL => 'Regional / Turboprop',
            self::CATEGORY_NARROWBODY => 'Narrowbody (A320/737 Class)',
            self::CATEGORY_WIDEBODY => 'Widebody (Long Haul)',
            default => 'Unknown',
        };
    }

    /**
     * Get all available categories
     */
    public function getAllCategories(): array
    {
        return [
            self::CATEGORY_REGIONAL => $this->getCategoryLabel(self::CATEGORY_REGIONAL),
            self::CATEGORY_NARROWBODY => $this->getCategoryLabel(self::CATEGORY_NARROWBODY),
            self::CATEGORY_WIDEBODY => $this->getCategoryLabel(self::CATEGORY_WIDEBODY),
        ];
    }
}
