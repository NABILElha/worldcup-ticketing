<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'order_id',
        'match_zone_id',
        'qr_token',
        'status',
        'scanned_at',
    ];

    protected function casts(): array
    {
        return [
            'scanned_at' => 'datetime',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function matchZone()
    {
        return $this->belongsTo(MatchZone::class);
    }

    public function scanLogs()
    {
        return $this->hasMany(ScanLog::class);
    }
}