<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Validation\Rule;

class Company extends Model
{
    protected $fillable = [
        'name',
        'iata_code',
        'user_id',
        'home_airport_id',
        'capital',
        'balance',
    ];

    protected function casts(): array
    {
        return [
            'capital' => 'decimal:2',
            'balance' => 'decimal:2',
            'npc_conversation_history' => 'array',
        ];
    }

    public static function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:companies',
            'iata_code' => [
                'required',
                'string',
                'size:2',
                'regex:/^[A-Z]{2}$/',
                'unique:companies',
                'not_in:XX,YY,ZZ,AA,BB,CC,DD,EE,FF,GG,HH,II,JJ,KK,LL,MM,NN,OO,PP,QQ,RR,SS,TT,UU,VV,WW',
                function ($attribute, $value, $fail) {
                    $value = strtoupper($value);
                    
                    // Prevent common invalid IATA codes
                    $invalidCodes = ['XX', 'YY', 'ZZ', 'TEST', 'DEMO', 'TEMP', 'NA', 'N/A'];
                    if (in_array($value, $invalidCodes)) {
                        $fail('This IATA code is reserved and cannot be used.');
                    }
                    
                    // Check if it's a valid 2-letter code
                    if (!preg_match('/^[A-Z]{2}$/', $value)) {
                        $fail('IATA code must be exactly 2 uppercase letters.');
                    }
                    
                    // Prevent codes that are too generic
                    $genericCodes = ['AA', 'BB', 'CC', 'DD', 'EE', 'FF', 'GG', 'HH', 'II', 'JJ', 'KK', 'LL', 'MM', 'NN', 'OO', 'PP', 'QQ', 'RR', 'SS', 'TT', 'UU', 'VV', 'WW'];
                    if (in_array($value, $genericCodes)) {
                        $fail('This IATA code pattern is too generic and cannot be used.');
                    }
                }
            ],
            'home_airport_id' => 'required|exists:airports,id',
            'capital' => 'required|numeric|min:5000000',
        ];
    }

    /**
     * Generate suggested IATA codes based on company name
     */
    public static function suggestIataCodes(string $companyName): array
    {
        $suggestions = [];
        $words = explode(' ', strtoupper($companyName));
        
        // Try first letter of each word
        if (count($words) >= 2) {
            $suggestions[] = substr($words[0], 0, 1) . substr($words[1], 0, 1);
        }
        
        // Try first two letters of first word
        if (strlen($words[0]) >= 2) {
            $suggestions[] = substr($words[0], 0, 2);
        }
        
        // Try first letter of first word + first letter of last word
        if (count($words) >= 2) {
            $suggestions[] = substr($words[0], 0, 1) . substr(end($words), 0, 1);
        }
        
        // Filter out suggestions that are already taken or invalid
        $suggestions = array_filter($suggestions, function($code) {
            if (!preg_match('/^[A-Z]{2}$/', $code)) {
                return false;
            }
            
            $invalidCodes = ['XX', 'YY', 'ZZ', 'AA', 'BB', 'CC', 'DD', 'EE', 'FF', 'GG', 'HH', 'II', 'JJ', 'KK', 'LL', 'MM', 'NN', 'OO', 'PP', 'QQ', 'RR', 'SS', 'TT', 'UU', 'VV', 'WW'];
            if (in_array($code, $invalidCodes)) {
                return false;
            }
            
            return !self::where('iata_code', $code)->exists();
        });
        
        return array_values(array_slice($suggestions, 0, 5)); // Return up to 5 suggestions
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function homeAirport()
    {
        return $this->belongsTo(Airport::class, 'home_airport_id');
    }

    public function aircraft()
    {
        return $this->hasMany(Aircraft::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function routes()
    {
        return $this->hasMany(Route::class);
    }

    public function fuelContracts()
    {
        return $this->hasMany(FuelContract::class);
    }

    public function scheduledFlights()
    {
        return $this->hasMany(ScheduledFlight::class);
    }

    public function companyTransactions(): HasMany
    {
        return $this->hasMany(CompanyTransaction::class);
    }

    public function crewMembers()
    {
        return $this->hasMany(CrewMember::class);
    }

    public function maintenanceProviderSelections()
    {
        return $this->hasMany(CompanyMaintenanceProvider::class);
    }

    public function alliances(): BelongsToMany
    {
        return $this->belongsToMany(Alliance::class, 'alliance_members')
            ->withPivot(['status', 'is_founder', 'joined_at'])
            ->withTimestamps()
            ->wherePivot('status', 'approved')
            ->using(\App\Models\AllianceMember::class);
    }

    public function foundedAlliance()
    {
        return $this->hasOne(Alliance::class, 'founded_by_company_id');
    }

    public function getAlliancePartnerIds(): array
    {
        return $this->alliances()
            ->with('members')
            ->get()
            ->flatMap(function ($alliance) {
                return $alliance->members->pluck('id');
            })
            ->unique()
            ->filter(fn($id) => $id !== $this->id) // Exclude self
            ->values()
            ->toArray();
    }

    public function recordTransaction(string $type, string $category, float $amount, string $description, array $metadata = []): CompanyTransaction
    {
        $accountingService = app(\App\Services\AccountingService::class);

        return $accountingService->processTransaction(
            $this,
            $type,
            $category,
            $amount,
            $description,
            null,
            null,
            $metadata
        );
    }

    /**
     * Get the current active maintenance provider for this company
     */
    public function getCurrentMaintenanceProvider()
    {
        $selection = CompanyMaintenanceProvider::getCurrentForCompany($this->id);
        return $selection ? $selection->maintenanceProvider : null;
    }

    /**
     * Get or create a maintenance provider selection for this company
     * If no active selection exists, use the default provider
     */
    public function getOrCreateMaintenanceProviderSelection()
    {
        $selection = CompanyMaintenanceProvider::getCurrentForCompany($this->id);

        if (!$selection) {
            // No active selection, use default provider
            $defaultProvider = \App\Models\MaintenanceProvider::getDefaultProvider();

            if ($defaultProvider) {
                $selection = CompanyMaintenanceProvider::create([
                    'company_id' => $this->id,
                    'maintenance_provider_id' => $defaultProvider->id,
                    'selected_at' => now(),
                    'expires_at' => now()->addWeeks(4),
                    'is_active' => true,
                ]);
            }
        }

        return $selection;
    }
}
