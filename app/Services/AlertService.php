<?php

namespace App\Services;

use App\Interface\AlertRepositoryInterface;

class AlertService
{
    public function __construct(
        private AlertRepositoryInterface $alertRepository
    ) {}

    public function createAlert(
        int $deviceId,
        string $type,
        string $message
    ) {
        return $this->alertRepository->create([
            'device_id' => $deviceId,
            'type' => $type,
            'message' => $message,
            'is_resolved' => false,
            'timestamp' => now(),
        ]);
    }

    public function getAllAlerts()
    {
        return $this->alertRepository->getAll();
    }

    public function resolveAlert(int $id)
    {
        return $this->alertRepository->markAsResolved($id);
    }
}