<?php

namespace App\Services;

use App\Models\Device;
use App\Interface\DeviceRepositoryInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class DeviceService
{
    public function __construct(
        private DeviceRepositoryInterface $deviceRepository
    ) {}

    /**
     * Get all devices with pagination
     */
    public function getAllDevices(int $perPage = 15)
    {
        return $this->deviceRepository->paginate($perPage);
    }

    /**
     * Get a single device by ID
     */
    public function getDevice(int $id): ?Device
    {
        $device = $this->deviceRepository->find($id);
        
        if (!$device) {
            throw new ModelNotFoundException("Device with ID {$id} not found");
        }
        
        return $device;
    }

    /**
     * Create a new device
     */
    public function createDevice(array $data): Device
    {
        // Validate the data
        $validated = validator($data, [
            'device_id' => 'required|string|unique:devices,device_id|max:50',
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:500',
            'ip_address' => 'nullable|ip',
            'mqtt_topic' => 'required|string|max:100',
            'mqtt_broker_host' => 'required|string|max:255',
            'mqtt_broker_port' => 'required|integer',
            'serial_number' => 'required|string|max:255|unique:devices,serial_number',
            'slave_id' => 'required|integer', 
            'is_online' => 'nullable|boolean',
            
        ])->validate();

        // Auto-generate MQTT topic if not provided
        if (empty($validated['mqtt_topic'])) {
            $validated['mqtt_topic'] = 'urprod/' . $validated['device_id'];
        }

        // Set default status if not provided
        if (empty($validated['status'])) {
            $validated['status'] = 'active';
        }

        $device = $this->deviceRepository->create($validated);

        Log::info('Device created successfully', [
            'device_id' => $device->device_id,
            'name' => $device->name,
            'location' => $device->location,
            'mqtt_topic' => $device->mqtt_topic,
            'mqtt_broker_host' => $device->mqtt_broker_host,
            'mqtt_broker_port' => $device->mqtt_broker_port,
        ]);

        return $device;
    }

    /**
     * Update an existing device
     */
    public function updateDevice(int $id, array $data): Device
    {
        // Check if device exists
        $device = $this->getDevice($id);

        // Validate update data
        $validated = validator($data, [
            'name' => 'sometimes|string|max:255',
            'location' => 'sometimes|string|max:500',
            'mqtt_topic' => 'sometimes|string|max:100',
            'mqtt_broker_host' => 'sometimes|string|max:255',
            'mqtt_broker_port' => 'sometimes|integer',
    
            'is_online' => 'nullable|boolean',
            'last_seen_at' => 'nullable|date',
        ])->validate();

        $updatedDevice = $this->deviceRepository->update($id, $validated);

        Log::info('Device updated successfully', [
            'device_id' => $updatedDevice->device_id,
            'changes' => array_keys($validated),
            'mqtt_broker_host' => $updatedDevice->mqtt_broker_host,
            'mqtt_broker_port' => $updatedDevice->mqtt_broker_port,
        ]);

        return $updatedDevice;
    }

    /**
     * Delete a device
     */
    public function deleteDevice(int $id): bool
    {
        $device = $this->getDevice($id);
        
        $deleted = $this->deviceRepository->delete($id);
        
        Log::warning('Device deleted', [
            'device_id' => $device->device_id,
            'name' => $device->name,
            'location' => $device->location,
            'mqtt_topic' => $device->mqtt_topic,
            'mqtt_broker_host' => $device->mqtt_broker_host,
            'mqtt_broker_port' => $device->mqtt_broker_port,
        ]);
        
        return $deleted;
    }

    /**
     * Get device by external device_id
     */
    public function getDeviceByDeviceId(string $deviceId): ?Device
    {
        return $this->deviceRepository->findByDeviceId($deviceId);
    }

    /**
     * Get active devices only
     */
    public function getActiveDevices()
    {
        return $this->deviceRepository->getActiveDevices();
    }

    /**
     * Update device last seen timestamp
     */
    public function updateLastSeen(int $id): void
    {
        $this->deviceRepository->update($id, ['last_seen_at' => now()]);
    }

    /**
     * Get device with its latest reading
     */
    public function getDeviceWithLatestReading(int $id): array
    {
        $device = $this->getDevice($id);
        $latestReading = $device->readings()->latest()->first();
        
        return [
            'device' => $device,
            'latest_reading' => $latestReading,
            'status' => $device->status,
            'last_communication' => $device->last_seen_at ?? $latestReading?->created_at
        ];
    }

    /**
     * Get device statistics
     */
    public function getDeviceStats(int $id): array
    {
        $device = $this->getDevice($id);
        
        $readingsCount = $device->readings()->count();
        $totalVolume = $device->readings()->sum('total_volume');
        $avgFlowRate = $device->readings()->avg('flow_rate');
        $lastReading = $device->readings()->latest()->first();
        
        return [
            'total_readings' => $readingsCount,
            'total_volume' => round($totalVolume, 2),
            'average_flow_rate' => round($avgFlowRate ?? 0, 2),
            'last_reading' => $lastReading ? [
                'flow_rate' => $lastReading->flow_rate,
                'total_volume' => $lastReading->total_volume,
                'recorded_at' => $lastReading->created_at
            ] : null,
            'active_days' => $readingsCount > 0 ? ceil($device->created_at->diffInDays(now())) : 0
        ];
    }

    /**
     * Bulk create devices
     */
    public function bulkCreateDevices(array $devices): array
    {
        $created = [];
        $failed = [];
        
        foreach ($devices as $deviceData) {
            try {
                $created[] = $this->createDevice($deviceData);
            } catch (\Exception $e) {
                $failed[] = [
                    'data' => $deviceData,
                    'error' => $e->getMessage()
                ];
            }
        }
        
        Log::info('Bulk device creation completed', [
            'created' => count($created),
            'failed' => count($failed)
        ]);
        
        return [
            'created' => $created,
            'failed' => $failed
        ];
    }
}