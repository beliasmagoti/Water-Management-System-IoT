<?php

namespace App\Events;

use App\Models\Reading;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ReadingCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Reading $reading;

    /**
     * Create a new event instance.
     */
    public function __construct(Reading $reading)
    {
        $this->reading = $reading;
    }

    /**
     * Broadcast channel.
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('devices'),
        ];
    }

    /**
     * Event name.
     */
    public function broadcastAs(): string
    {
        return 'reading.created';
    }
}