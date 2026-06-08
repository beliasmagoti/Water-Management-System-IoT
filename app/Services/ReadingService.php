<?php

namespace App\Services;

use App\Models\Device;
use App\Events\ReadingCreated;
use App\Interface\ReadingRepositoryInterface;

class ReadingService
{
    public function __construct(
        private ReadingRepositoryInterface $readingRepository
    ) {}

    public function collect(Device $device, array $data)
    {
        $reading = $this->readingRepository->create([
            'device_id'    => $device->id,
            'flow_rate'    => $data['flow_rate'],
            'total_volume' => $data['total_volume'],
        ]);

        event(new ReadingCreated($reading));

        return $reading;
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