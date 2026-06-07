<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ReadingService;

class ReadingController extends Controller
{
    public function __construct(
        private ReadingService $readingService
    ) {}

    public function history($deviceId)
    {
        return response()->json(
            $this->readingService->getDeviceReadings($deviceId)
        );
    }

    public function latest($deviceId)
    {
        return response()->json(
            $this->readingService->getLatestReading($deviceId)
        );
    }
}