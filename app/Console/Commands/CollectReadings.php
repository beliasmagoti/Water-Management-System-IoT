<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Device;
use App\Services\ReadingService;

class CollectReadings extends Command
{
    protected $signature = 'flow:collect';

    protected $description = 'Collect readings from all devices';

    public function handle(ReadingService $readingService)
    {
        $devices = Device::all();

        foreach ($devices as $device) {
            // pass an empty options array as the second argument to satisfy the
            // ReadingService::collect method which requires two parameters
            $readingService->collect($device, []);
        }

        $this->info('Readings collected successfully.');
    }
}