<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Country;
use App\Services\AircraftRegistrationService;

class CountryRegistrationFormatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $formats = AircraftRegistrationService::getRegistrationFormats();
        
        foreach ($formats as $isoCode => $format) {
            $country = Country::where('iso_code', $isoCode)->first();
            
            if ($country) {
                $country->update([
                    'registration_prefix' => $format['prefix'],
                    'registration_format' => $format['format'],
                    'next_registration_number' => 1,
                ]);
            }
        }
        
        // Set default formats for other major countries
        $additionalCountries = [
            'IT' => ['prefix' => 'I', 'format' => '{PREFIX}-{ALPHA}{ALPHA}{NUMBER}'],
            'ES' => ['prefix' => 'EC', 'format' => '{PREFIX}-{ALPHA}{ALPHA}{NUMBER}'],
            'NL' => ['prefix' => 'PH', 'format' => '{PREFIX}-{ALPHA}{ALPHA}{NUMBER}'],
            'SE' => ['prefix' => 'SE', 'format' => '{PREFIX}-{ALPHA}{ALPHA}{NUMBER}'],
            'NO' => ['prefix' => 'LN', 'format' => '{PREFIX}-{ALPHA}{ALPHA}{NUMBER}'],
            'DK' => ['prefix' => 'OY', 'format' => '{PREFIX}-{ALPHA}{ALPHA}{NUMBER}'],
            'FI' => ['prefix' => 'OH', 'format' => '{PREFIX}-{ALPHA}{ALPHA}{NUMBER}'],
            'CH' => ['prefix' => 'HB', 'format' => '{PREFIX}-{ALPHA}{ALPHA}{NUMBER}'],
            'AT' => ['prefix' => 'OE', 'format' => '{PREFIX}-{ALPHA}{ALPHA}{NUMBER}'],
            'BE' => ['prefix' => 'OO', 'format' => '{PREFIX}-{ALPHA}{ALPHA}{NUMBER}'],
            'IE' => ['prefix' => 'EI', 'format' => '{PREFIX}-{ALPHA}{ALPHA}{NUMBER}'],
            'PT' => ['prefix' => 'CS', 'format' => '{PREFIX}-{ALPHA}{ALPHA}{NUMBER}'],
            'GR' => ['prefix' => 'SX', 'format' => '{PREFIX}-{ALPHA}{ALPHA}{NUMBER}'],
            'PL' => ['prefix' => 'SP', 'format' => '{PREFIX}-{ALPHA}{ALPHA}{NUMBER}'],
            'CZ' => ['prefix' => 'OK', 'format' => '{PREFIX}-{ALPHA}{ALPHA}{NUMBER}'],
            'HU' => ['prefix' => 'HA', 'format' => '{PREFIX}-{ALPHA}{ALPHA}{NUMBER}'],
            'RO' => ['prefix' => 'YR', 'format' => '{PREFIX}-{ALPHA}{ALPHA}{NUMBER}'],
            'BG' => ['prefix' => 'LZ', 'format' => '{PREFIX}-{ALPHA}{ALPHA}{NUMBER}'],
            'HR' => ['prefix' => '9A', 'format' => '{PREFIX}-{ALPHA}{ALPHA}{NUMBER}'],
            'SI' => ['prefix' => 'S5', 'format' => '{PREFIX}-{ALPHA}{ALPHA}{NUMBER}'],
            'SK' => ['prefix' => 'OM', 'format' => '{PREFIX}-{ALPHA}{ALPHA}{NUMBER}'],
            'EE' => ['prefix' => 'ES', 'format' => '{PREFIX}-{ALPHA}{ALPHA}{NUMBER}'],
            'LV' => ['prefix' => 'YL', 'format' => '{PREFIX}-{ALPHA}{ALPHA}{NUMBER}'],
            'LT' => ['prefix' => 'LY', 'format' => '{PREFIX}-{ALPHA}{ALPHA}{NUMBER}'],
            'RU' => ['prefix' => 'RA', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'UA' => ['prefix' => 'UR', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'BY' => ['prefix' => 'EW', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'MD' => ['prefix' => 'ER', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'GE' => ['prefix' => '4L', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'AM' => ['prefix' => 'EK', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'AZ' => ['prefix' => '4K', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'KZ' => ['prefix' => 'UP', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'UZ' => ['prefix' => 'UK', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'KG' => ['prefix' => 'EX', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'TJ' => ['prefix' => 'EY', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'TM' => ['prefix' => 'EZ', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'AF' => ['prefix' => 'YA', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'PK' => ['prefix' => 'AP', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'BD' => ['prefix' => 'S2', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'LK' => ['prefix' => '4R', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'NP' => ['prefix' => '9N', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'BT' => ['prefix' => 'A5', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'MV' => ['prefix' => '8Q', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'MM' => ['prefix' => 'XY', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'TH' => ['prefix' => 'HS', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'VN' => ['prefix' => 'VN', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'LA' => ['prefix' => 'RDPL', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'KH' => ['prefix' => 'XU', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'MY' => ['prefix' => '9M', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'SG' => ['prefix' => '9V', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'ID' => ['prefix' => 'PK', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'PH' => ['prefix' => 'RP', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'TW' => ['prefix' => 'B', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'KR' => ['prefix' => 'HL', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'MN' => ['prefix' => 'JU', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'MX' => ['prefix' => 'XA', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'AR' => ['prefix' => 'LV', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'CL' => ['prefix' => 'CC', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'PE' => ['prefix' => 'OB', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'CO' => ['prefix' => 'HK', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'VE' => ['prefix' => 'YV', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'EC' => ['prefix' => 'HC', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'BO' => ['prefix' => 'CP', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'PY' => ['prefix' => 'ZP', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'UY' => ['prefix' => 'CX', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'GY' => ['prefix' => '8R', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'SR' => ['prefix' => 'PZ', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'GF' => ['prefix' => 'F', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'ZA' => ['prefix' => 'ZS', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'EG' => ['prefix' => 'SU', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'NG' => ['prefix' => '5N', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'KE' => ['prefix' => '5Y', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'ET' => ['prefix' => 'ET', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'TZ' => ['prefix' => '5H', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'UG' => ['prefix' => '5X', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'GH' => ['prefix' => '9G', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'CI' => ['prefix' => 'TU', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'SN' => ['prefix' => '6V', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'ML' => ['prefix' => 'TZ', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'BF' => ['prefix' => 'XT', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'NE' => ['prefix' => '5U', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'TD' => ['prefix' => 'TT', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'SD' => ['prefix' => 'ST', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'LY' => ['prefix' => '5A', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'TN' => ['prefix' => 'TS', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'DZ' => ['prefix' => '7T', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'MA' => ['prefix' => 'CN', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'ZM' => ['prefix' => '9J', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'ZW' => ['prefix' => 'ZV', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'BW' => ['prefix' => 'A2', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'NA' => ['prefix' => 'V5', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'SZ' => ['prefix' => '3D', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'LS' => ['prefix' => '7P', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'MG' => ['prefix' => '5R', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'MU' => ['prefix' => '3B', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'SC' => ['prefix' => 'S7', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'KM' => ['prefix' => 'D6', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'DJ' => ['prefix' => 'J2', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'SO' => ['prefix' => '6O', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'ER' => ['prefix' => 'E3', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'SS' => ['prefix' => 'Z8', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'CF' => ['prefix' => 'TL', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'CM' => ['prefix' => 'TJ', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'GQ' => ['prefix' => '3C', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'GA' => ['prefix' => 'TR', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'CG' => ['prefix' => 'TN', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'CD' => ['prefix' => '9Q', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'AO' => ['prefix' => 'D2', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'GW' => ['prefix' => 'J5', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'GN' => ['prefix' => '3X', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'SL' => ['prefix' => '9L', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'LR' => ['prefix' => 'A8', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'TG' => ['prefix' => '5V', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'BJ' => ['prefix' => 'TY', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'RW' => ['prefix' => '9XR', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'BI' => ['prefix' => '9U', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'MW' => ['prefix' => '7Q', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'MZ' => ['prefix' => 'C9', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'ST' => ['prefix' => 'S9', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'CV' => ['prefix' => 'D4', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'GM' => ['prefix' => 'C5', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'GW' => ['prefix' => 'J5', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'GN' => ['prefix' => '3X', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'SL' => ['prefix' => '9L', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'LR' => ['prefix' => 'A8', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'TG' => ['prefix' => '5V', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'BJ' => ['prefix' => 'TY', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'RW' => ['prefix' => '9XR', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'BI' => ['prefix' => '9U', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'MW' => ['prefix' => '7Q', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'MZ' => ['prefix' => 'C9', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'ST' => ['prefix' => 'S9', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'CV' => ['prefix' => 'D4', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
            'GM' => ['prefix' => 'C5', 'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}'],
        ];
        
        foreach ($additionalCountries as $isoCode => $format) {
            $country = Country::where('iso_code', $isoCode)->first();
            
            if ($country) {
                $country->update([
                    'registration_prefix' => $format['prefix'],
                    'registration_format' => $format['format'],
                    'next_registration_number' => 1,
                ]);
            }
        }
    }
}

