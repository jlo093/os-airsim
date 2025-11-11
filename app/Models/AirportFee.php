<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AirportFee extends Model
{
    protected $fillable = [
        'airport_id',
        'landing_fee_per_tonne',
        'landing_fee_cap',
        'parking_fee_cat_a',
        'parking_fee_cat_b',
        'parking_fee_cat_c',
        'parking_fee_cat_d',
        'parking_fee_cat_e',
        'parking_fee_cat_f',
        'free_parking_hours',
        'passenger_facilities_charge',
        'passenger_security_charge',
    ];

    protected $casts = [
        'landing_fee_per_tonne' => 'decimal:2',
        'landing_fee_cap' => 'decimal:2',
        'parking_fee_cat_a' => 'decimal:2',
        'parking_fee_cat_b' => 'decimal:2',
        'parking_fee_cat_c' => 'decimal:2',
        'parking_fee_cat_d' => 'decimal:2',
        'parking_fee_cat_e' => 'decimal:2',
        'parking_fee_cat_f' => 'decimal:2',
        'passenger_facilities_charge' => 'decimal:2',
        'passenger_security_charge' => 'decimal:2',
        'free_parking_hours' => 'integer',
    ];

    public function airport()
    {
        return $this->belongsTo(Airport::class);
    }

    public function getParkingFeeForCategory(string $category): float
    {
        $categoryField = 'parking_fee_cat_' . strtolower($category);
        return $this->$categoryField ?? 0;
    }

    public static function getDefaultFees(): array
    {
        return [
            'landing_fee_per_tonne' => 5.00,
            'landing_fee_cap' => 500.00,
            'parking_fee_cat_a' => 10.00,
            'parking_fee_cat_b' => 25.00,
            'parking_fee_cat_c' => 50.00,
            'parking_fee_cat_d' => 100.00,
            'parking_fee_cat_e' => 200.00,
            'parking_fee_cat_f' => 75.00,
            'free_parking_hours' => 2,
            'passenger_facilities_charge' => 15.00,
            'passenger_security_charge' => 8.50,
        ];
    }
}
