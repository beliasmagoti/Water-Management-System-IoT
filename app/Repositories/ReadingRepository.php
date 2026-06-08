<?php

namespace App\Repositories;

use App\Models\Reading;
use App\Interface\ReadingRepositoryInterface;

class ReadingRepository implements ReadingRepositoryInterface
{
    public function create(array $data): Reading
    {
        return Reading::create($data);
    }

    public function latestByDevice(int $deviceId): ?Reading
    {
        return Reading::where('device_id', $deviceId)
            ->latest()
            ->first();
    }

    public function getByDevice(int $deviceId)
    {
        return Reading::where('device_id', $deviceId)
            ->orderBy('created_at', 'desc')
            ->paginate(50);
    }

    public function getByDeviceAndDateRange(int $deviceId, $startDate, $endDate)
    {
        return Reading::where('device_id', $deviceId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at', 'asc')
            ->get();
    }
}