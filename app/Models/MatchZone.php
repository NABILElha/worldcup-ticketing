<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatchZone extends Model
{
    protected $fillable = [
        'sport_match_id',
        'zone_id',
        'price',
        'available_seats',
    ];

    public function sportMatch()
    {
        return $this->belongsTo(SportMatch::class);
    }

    public function zone()
    {
        return $this->belongsTo(Zone::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}