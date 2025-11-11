<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AircraftLeasePayment extends Model
{
    protected $fillable = [
        'aircraft_id',
        'company_id',
        'amount',
        'payment_date',
        'period_start',
        'period_end',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'payment_date' => 'date',
            'period_start' => 'date',
            'period_end' => 'date',
        ];
    }

    public function aircraft()
    {
        return $this->belongsTo(Aircraft::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
