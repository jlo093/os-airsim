<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        $countries = [
            ['name' => 'United States', 'iso_code' => 'US', 'iso3_code' => 'USA'],
            ['name' => 'United Kingdom', 'iso_code' => 'GB', 'iso3_code' => 'GBR'],
            ['name' => 'Germany', 'iso_code' => 'DE', 'iso3_code' => 'DEU'],
            ['name' => 'France', 'iso_code' => 'FR', 'iso3_code' => 'FRA'],
            ['name' => 'Japan', 'iso_code' => 'JP', 'iso3_code' => 'JPN'],
            ['name' => 'Australia', 'iso_code' => 'AU', 'iso3_code' => 'AUS'],
            ['name' => 'Canada', 'iso_code' => 'CA', 'iso3_code' => 'CAN'],
            ['name' => 'Spain', 'iso_code' => 'ES', 'iso3_code' => 'ESP'],
            ['name' => 'Italy', 'iso_code' => 'IT', 'iso3_code' => 'ITA'],
            ['name' => 'Netherlands', 'iso_code' => 'NL', 'iso3_code' => 'NLD'],
            ['name' => 'Singapore', 'iso_code' => 'SG', 'iso3_code' => 'SGP'],
            ['name' => 'United Arab Emirates', 'iso_code' => 'AE', 'iso3_code' => 'ARE'],
            ['name' => 'China', 'iso_code' => 'CN', 'iso3_code' => 'CHN'],
            ['name' => 'India', 'iso_code' => 'IN', 'iso3_code' => 'IND'],
            ['name' => 'Brazil', 'iso_code' => 'BR', 'iso3_code' => 'BRA'],
            ['name' => 'Switzerland', 'iso_code' => 'CH', 'iso3_code' => 'CHE'],
            ['name' => 'South Korea', 'iso_code' => 'KR', 'iso3_code' => 'KOR'],
            ['name' => 'Hong Kong', 'iso_code' => 'HK', 'iso3_code' => 'HKG'],
            ['name' => 'Thailand', 'iso_code' => 'TH', 'iso3_code' => 'THA'],
            ['name' => 'Malaysia', 'iso_code' => 'MY', 'iso3_code' => 'MYS'],
            ['name' => 'Turkey', 'iso_code' => 'TR', 'iso3_code' => 'TUR'],
            ['name' => 'Russia', 'iso_code' => 'RU', 'iso3_code' => 'RUS'],
            ['name' => 'Norway', 'iso_code' => 'NO', 'iso3_code' => 'NOR'],
            ['name' => 'Sweden', 'iso_code' => 'SE', 'iso3_code' => 'SWE'],
            ['name' => 'Denmark', 'iso_code' => 'DK', 'iso3_code' => 'DNK'],
            ['name' => 'Ireland', 'iso_code' => 'IE', 'iso3_code' => 'IRL'],
            ['name' => 'Austria', 'iso_code' => 'AT', 'iso3_code' => 'AUT'],
        ];

        foreach ($countries as $country) {
            Country::firstOrCreate(
                ['iso_code' => $country['iso_code']], 
                $country
            );
        }
    }
}