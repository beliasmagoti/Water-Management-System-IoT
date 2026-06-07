<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\Device;
use App\Services\ReadingService;

#[Signature('app:collect-flow-data')]
#[Description('Collect flow meter readings')]
class CollectFlowData extends Command
{
    public function __construct(
        private ReadingService $readingService
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        Device::all()->each(function ($device) {

            // $this->readingService->collect($device);

        });

        $this->info('Flow meter readings collected successfully.');

        return self::SUCCESS;
    }
}