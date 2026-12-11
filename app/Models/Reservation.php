<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    protected $fillable = [
        'user_id',
        'customer_name',
        'customer_phone',
        'table_id',
        'board_game_id',
        'booking_date',
        'time_slot',
        'snack_order',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function cafeTable(): BelongsTo
    {
        return $this->belongsTo(CafeTable::class, 'table_id');
    }

    public function boardGame(): BelongsTo
    {
        return $this->belongsTo(BoardGame::class);
    }
}