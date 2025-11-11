<?php

namespace App\Services;

use App\Models\Country;
use App\Models\Aircraft;
use Illuminate\Support\Str;

class AircraftRegistrationService
{
    /**
     * Generate a unique aircraft registration for a company
     */
    public function generateRegistration(int $companyId): string
    {
        $company = \App\Models\Company::with('homeAirport.country')->findOrFail($companyId);
        $country = $company->homeAirport->country;
        
        // If country doesn't have registration format, use a default
        if (!$country->registration_format) {
            return $this->generateDefaultRegistration($companyId);
        }
        
        return $this->generateFormattedRegistration($country);
    }
    
    /**
     * Generate a registration using the country's specific format
     */
    private function generateFormattedRegistration(Country $country): string
    {
        $maxAttempts = 100;
        $attempt = 0;
        
        do {
            $registration = $this->formatRegistration($country);
            $attempt++;
            
            if ($attempt > $maxAttempts) {
                // Fallback to default if we can't generate a unique one
                return $this->generateDefaultRegistration($country->id);
            }
        } while (Aircraft::where('registration', $registration)->exists());
        
        // Increment the next registration number for this country
        $country->increment('next_registration_number');
        
        return $registration;
    }
    
    /**
     * Format a registration according to the country's format
     */
    private function formatRegistration(Country $country): string
    {
        $format = $country->registration_format;
        $prefix = $country->registration_prefix ?? '';
        $number = $country->next_registration_number;
        
        // Replace placeholders in the format
        $registration = str_replace(
            ['{PREFIX}', '{NUMBER}', '{ALPHA}'],
            [
                $prefix,
                str_pad($number, 3, '0', STR_PAD_LEFT),
                $this->generateRandomAlpha(1)
            ],
            $format
        );
        
        return strtoupper($registration);
    }
    
    /**
     * Generate a default registration if country format is not available
     */
    private function generateDefaultRegistration(int $companyId): string
    {
        $maxAttempts = 100;
        $attempt = 0;
        
        do {
            $registration = 'N' . str_pad($companyId, 3, '0', STR_PAD_LEFT) . 
                           strtoupper(Str::random(2)) . 
                           str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
            $attempt++;
            
            if ($attempt > $maxAttempts) {
                // Last resort fallback
                $registration = 'N' . $companyId . Str::random(6);
            }
        } while (Aircraft::where('registration', $registration)->exists());
        
        return $registration;
    }
    
    /**
     * Generate random alphabetic characters
     */
    private function generateRandomAlpha(int $length): string
    {
        $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $result = '';
        
        for ($i = 0; $i < $length; $i++) {
            $result .= $letters[rand(0, strlen($letters) - 1)];
        }
        
        return $result;
    }
    
    /**
     * Get registration format examples for different countries
     */
    public static function getRegistrationFormats(): array
    {
        return [
            'US' => [
                'prefix' => 'N',
                'format' => '{PREFIX}{NUMBER}{ALPHA}',
                'example' => 'N123A'
            ],
            'GB' => [
                'prefix' => 'G',
                'format' => '{PREFIX}-{ALPHA}{ALPHA}{NUMBER}',
                'example' => 'G-ABC123'
            ],
            'DE' => [
                'prefix' => 'D',
                'format' => '{PREFIX}-{ALPHA}{ALPHA}{NUMBER}',
                'example' => 'D-ABC123'
            ],
            'FR' => [
                'prefix' => 'F',
                'format' => 'F-{ALPHA}{ALPHA}{NUMBER}',
                'example' => 'F-ABC123'
            ],
            'CA' => [
                'prefix' => 'C',
                'format' => 'C-{ALPHA}{ALPHA}{NUMBER}',
                'example' => 'C-ABC123'
            ],
            'AU' => [
                'prefix' => 'VH',
                'format' => '{PREFIX}-{ALPHA}{ALPHA}{NUMBER}',
                'example' => 'VH-ABC123'
            ],
            'JP' => [
                'prefix' => 'JA',
                'format' => '{PREFIX}{NUMBER}{ALPHA}{ALPHA}',
                'example' => 'JA123AB'
            ],
            'BR' => [
                'prefix' => 'PP',
                'format' => '{PREFIX}-{ALPHA}{ALPHA}{NUMBER}',
                'example' => 'PP-ABC123'
            ],
            'IN' => [
                'prefix' => 'VT',
                'format' => '{PREFIX}-{ALPHA}{ALPHA}{NUMBER}',
                'example' => 'VT-ABC123'
            ],
            'CN' => [
                'prefix' => 'B',
                'format' => '{PREFIX}-{NUMBER}{ALPHA}{ALPHA}',
                'example' => 'B-123AB'
            ]
        ];
    }
}

