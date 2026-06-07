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
            $readingService->collect($device);
        }

        $this->info('Readings collected successfully.');
    }
}