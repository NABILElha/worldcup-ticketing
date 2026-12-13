<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SportMatch extends Model
{
    protected $fillable = [
        'stadium_id',
        'admin_id',
        'home_team',
        'away_team',
        'match_date',
        'stage',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'match_date' => 'datetime',
        ];
    }

    public function stadium()
    {
        return $this->belongsTo(Stadium::class);
    }

    public function matchZones()
    {
        return $this->hasMany(MatchZone::class);
    }
}