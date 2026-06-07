<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\DeviceController;
use App\Http\Controllers\Api\ReadingController;
use App\Http\Controllers\Api\AlertController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\UserController;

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