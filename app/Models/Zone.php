<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Zone extends Model
{
    protected $fillable = [
        'stadium_id',
        'name',
        'capacity',
    ];

    public function stadium()
    {
        return $this->belongsTo(Stadium::class);
    }

    public function matchZones()
    {
        return $this->hasMany(MatchZone::class);
    }
}