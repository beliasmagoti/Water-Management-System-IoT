<?php

namespace App\Repositories;

use App\Models\Reading;
use App\Interface\ReadingRepositoryInterface;

class ReadingRepository implements ReadingRepositoryInterface
{
    public function create(array $data)
    {
        return Reading::create($data);
    }

    public function latestByDevice(int $deviceId)
    {
        return Reading::where('device_id', $deviceId)
            ->latest()
            ->first();
    }

    public function getByDevice(int $deviceId)
    {
        return Reading::where('device_id', $deviceId)
            ->latest()
            ->paginate(20);
    }
}