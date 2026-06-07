<?php

namespace App\Services;

class ModbusService
{
    public function readFlowMeter()
    {
        return [
            'temperature'  => rand(20, 35),
            'pressure'     => rand(1, 10),
            'flow_rate'    => rand(10, 100),
            'total_volume' => rand(1000, 5000),
        ];
    }
}