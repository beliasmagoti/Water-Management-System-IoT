<?php

namespace App\Services;

use App\Models\Device;
use App\Models\Reading;
use App\Models\Alert;
use Carbon\Carbon;

class DashboardService
{
    public function getStats()
    {
        $today = Carbon::today();

        return [
            // DEVICE STATS
            'devices' => [
                'total' => Device::count(),
                'online' => Device::where('is_online', true)->count(),
                'offline' => Device::where('is_online', false)->count(),
            ],

            // READING STATS
            'readings' => [
                'today_total_volume' => Reading::whereDate('created_at', $today)
                    ->sum('total_volume'),

                'avg_flow_rate' => Reading::avg('flow_rate'),

                'max_flow_rate' => Reading::max('flow_rate'),
            ],

            // ALERT STATS
            'alerts' => [
                'total' => Alert::count(),
                'unresolved' => Alert::where('resolved', false)->count(),
            ],

            // LATEST ACTIVITY
            'latest' => [
                'last_reading' => Reading::latest()->first(),
                'last_alert' => Alert::latest()->first(),
            ],
        ];
    }
}