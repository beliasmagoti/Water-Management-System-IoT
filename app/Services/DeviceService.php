<?php

namespace App\Services;

use App\Interface\DeviceRepositoryInterface;

class DeviceService
{
    public function __construct(
        private DeviceRepositoryInterface $deviceRepository
    ) {}

    public function getAllDevices()
    {
        return $this->deviceRepository->getAll();
    }

    public function getDevice(int $id)
    {
        return $this->deviceRepository->findById($id);
    }

    public function createDevice(array $data)
    {
        return $this->deviceRepository->create($data);
    }

    public function updateDevice(int $id, array $data)
    {
        return $this->deviceRepository->update($id, $data);
    }

    public function deleteDevice(int $id)
    {
        return $this->deviceRepository->delete($id);
    }
}