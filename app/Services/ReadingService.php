<?php

namespace App\Services;

use App\Models\Device;
use App\Interface\ReadingRepositoryInterface;

class ReadingService
{
    public function __construct(
        private ModbusService $modbus,
        private ReadingRepositoryInterface $readingRepository
    ) {}

    public function collect(Device $device)
    {
        $data = $this->modbus->readFlowMeter();

        return $this->readingRepository->create([
            'device_id'    => $device->id,
            'temperature'  => $data['temperature'],
            'pressure'     => $data['pressure'],
            'flow_rate'    => $data['flow_rate'],
            'total_volume' => $data['total_volume'],
            'timestamp'    => now(),
        ]);
    }

    public function getLatestReading(int $deviceId)
    {
        return $this->readingRepository->latestByDevice($deviceId);
    }

    public function getDeviceReadings(int $deviceId)
    {
        return $this->readingRepository->getByDevice($deviceId);
    }
}