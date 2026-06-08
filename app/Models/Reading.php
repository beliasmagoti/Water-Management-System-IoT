<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reading extends Model
{

    protected $fillable = [
        'device_id',
        'flow_rate',
        'total_volume',
       
        
    ];
    protected $casts = [
        'flow_rate' => 'float',
        'total_volume' => 'float',
    ];
    public function device()
{
    return $this->belongsTo(Device::class);
}
}

