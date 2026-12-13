<?php

namespace App\Events\Device;

use DateTimeImmutable;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MaxRotobatDetected
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $device_id;
    public DateTimeImmutable $timestamp;
    public float $rotobat;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(int $device_id, DateTimeImmutable $timestamp, float $rotobat)
    {
        $this->device_id = $device_id;
        $this->timestamp = $timestamp;
        $this->rotobat = $rotobat;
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
