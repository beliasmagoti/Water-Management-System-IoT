<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reading extends Model
{

    protected $fillable = [
        'device_id',
        'temperature',
        'pressure',
        'flow_rate',
        'total_volume',
       
        
    ];
    public function device()
{
    return $this->belongsTo(Device::class);
}
}

