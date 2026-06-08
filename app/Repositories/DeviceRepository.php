<?php

namespace App\Repositories;

use App\Models\Device;
use App\Interface\DeviceRepositoryInterface;

class DeviceRepository implements DeviceRepositoryInterface
{
    public function create(array $data): Device
    {
        return Device::create($data);
    }

    public function update(int $id, array $data): ?Device
    {
        $device = Device::find($id);
        if ($device) {
            $device->update($data);
            return $device;
        }
        return null;
    }

    public function find(int $id): ?Device
    {
        return Device::find($id);
    }

    public function findByDeviceId(string $deviceId): ?Device
    {
        return Device::where('device_id', $deviceId)->first();
    }

    public function paginate(int $perPage = 15)
    {
        return Device::orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function getActiveDevices()
    {
        return Device::where('status', 'active')
            ->orderBy('name')
            ->get();
    }

    public function delete(int $id): bool
    {
        return Device::destroy($id) > 0;
    }
}