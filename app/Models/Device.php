<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{

    protected $fillable = [
        'name',
        'location',
         'mqtt_topic',
         'mqtt_broker_host',
         'mqtt_broker_port',
        'serial_number',
        'ip_address',
        'created_at',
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





