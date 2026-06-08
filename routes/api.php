<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\DeviceController;
use App\Http\Controllers\Api\ReadingController;
use App\Http\Controllers\Api\AlertController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\UserController;
use App\Services\ModbusService;
use App\Services\ReadingService;
use App\Models\Device;

Route::apiResource('devices', DeviceController::class);

Route::get(
    'devices/{device}/readings',
    [ReadingController::class, 'history']
);

Route::get(
    'devices/{device}/latest-reading',
    [ReadingController::class, 'latest']
);

Route::get(
    'alerts',
    [AlertController::class, 'index']
);

Route::patch(
    'alerts/{id}/read',
    [AlertController::class, 'markAsRead']
);

Route::apiResource(
    'users',
    UserController::class
);

Route::get('/dashboard/stats', [DashboardController::class, 'stats']);







Route::get('/test-zlan', function (ModbusService $modbusService) {
    // This executes your actual ModbusTcpClient packets over your ZLAN gateway
    $data = $modbusService->readFlowMeter();

    return response()->json([
        'status' => 'success',
        'data'   => $data,
        'meta'   => [
            'gateway_ip' => '192.168.118.200',
            'polled_at'  => now()->toIso8601String()
        ]
    ]);
});




Route::get('/dashboard/live-metrics', function (ReadingService $readingService) {
    // 1. Fetch your device (or default to device ID 1)
    $device = Device::first() ?? new Device(['id' => 1]);

    // 2. Query your repository for the latest record inserted by the MQTT worker
    $latestReading = $readingService->getLatestReading($device->id);

    if (!$latestReading) {
        return response()->json([
            'status' => 'waiting',
            'message' => 'No telemetry data received from EMQX yet.'
        ]);
    }

    // 3. Return the real, historical PostgreSQL data to your frontend
    return response()->json([
        'status'  => 'success',
        'metrics' => [
            'temperature'  => (float) $latestReading->temperature,
            'pressure'     => (float) $latestReading->pressure,
            'flow_rate'    => (float) $latestReading->flow_rate,
            'total_volume' => (float) $latestReading->total_volume,
        ],
        'timestamp' => $latestReading->created_at->toIso8601String()
    ]);
});
