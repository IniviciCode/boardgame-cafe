<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BoardGame extends Model
{
    protected $fillable = [
        'title',
        'genre',
        'min_players',
        'max_players',
        'available_copies',
        'status',
    ];
}