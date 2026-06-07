<?php

namespace App\Repositories;

use App\Interface\DeviceRepositoryInterface;
use App\Models\Device;


class DeviceRepository implements DeviceRepositoryInterface
{
    public function getAll()
    {
        return Device::all();
    }

    public function findById(int $id)
    {
        return Device::findOrFail($id);
    }

    public function create(array $data)
    {
        return Device::create($data);
    }

    public function update(int $id, array $data)
    {
        $device = Device::findOrFail($id);

        $device->update($data);

        return $device;
    }

    public function delete(int $id)
    {
        return Device::destroy($id);
    }
}