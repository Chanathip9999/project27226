<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'room_id',
        'tenant_name',
        'type',   // reserve | checkin | checkout
        'date',
        'notes',
    ];

    public function room()
    {
        return $this->belongsTo(Rooms::class);
    }
}