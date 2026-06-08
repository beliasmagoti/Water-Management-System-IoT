<?php

namespace App\Interface;

use App\Models\Device;

interface DeviceRepositoryInterface
{
    public function create(array $data): Device;
    public function update(int $id, array $data): ?Device;
    public function find(int $id): ?Device;
    public function findByDeviceId(string $deviceId): ?Device;
    public function paginate(int $perPage = 15);
    public function getActiveDevices();
    public function delete(int $id): bool;
}