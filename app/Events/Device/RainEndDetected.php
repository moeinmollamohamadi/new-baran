<?php

namespace App\Events\Device;

use DateTimeImmutable;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RainEndDetected
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $device_id;
    public DateTimeImmutable $started_at;
    public DateTimeImmutable $finished_at;
    public string $mm;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(int $device_id, DateTimeImmutable $started_at, DateTimeImmutable $finished_at, string $mm)
    {
        $this->device_id = $device_id;
        $this->started_at = $started_at;
        $this->finished_at = $finished_at;
        $this->mm = $mm;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('channel-name');
    }
}
