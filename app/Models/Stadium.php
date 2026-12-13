<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stadium extends Model
{
    protected $table = 'stadiums';

    protected $fillable = [
        'name',
        'city',
        'address',
        'total_capacity',
    ];

    public function zones()
    {
        return $this->hasMany(Zone::class);
    }

    public function matches()
    {
        return $this->hasMany(SportMatch::class);
    }
}