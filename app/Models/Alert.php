<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    protected $fillable = [
        'device_id',
        'type',
        'message',
        'resolved',
        'timestamp'
    ];

    public function device()
    {
        return $this->belongsTo(Device::class);
    }
}
