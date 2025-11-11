<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SeatMapConfiguration extends Model
{
    protected $fillable = [
        'seat_map_id',
        'seat_type_id',
        'seat_count',
    ];

    protected $casts = [
        'seat_count' => 'integer',
    ];

    public function seatMap(): BelongsTo
    {
        return $this->belongsTo(SeatMap::class);
    }

    public function seatType(): BelongsTo
    {
        return $this->belongsTo(SeatType::class);
    }

    public function getTotalSpaceAttribute(): float
    {
        return $this->seat_count * $this->seatType->space_factor;
    }

    public function getTotalCostAttribute(): float
    {
        return $this->seat_count * $this->seatType->unit_cost;
    }
}
