<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class AllianceMember extends Pivot
{
    protected $table = 'alliance_members';

    protected function casts(): array
    {
        return [
            'joined_at' => 'datetime',
            'is_founder' => 'boolean',
        ];
    }
}
