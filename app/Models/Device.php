<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{

    protected $fillable = [
        'name',
        'location',
        'serial_number',
        'ip_address',
        'slave_id',
        'is_online'
        
        
    ];
    public function readings()
{
    return $this->hasMany(Reading::class);
}

public function alerts()
{
    return $this->hasMany(Alert::class);
}
}
