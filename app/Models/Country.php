<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    protected $fillable = [
        'name',
        'iso_code',
        'iso3_code',
        'registration_prefix',
        'registration_format',
        'next_registration_number',
    ];

    public function airports()
    {
        return $this->hasMany(Airport::class);
    }
}
