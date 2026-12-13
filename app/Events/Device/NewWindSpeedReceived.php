<?php

namespace App\Events\Device;

use DateTimeImmutable;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewWindSpeedReceived
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $deviceId;
    public DateTimeImmutable $timestamp;
    public float $speed;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(int $deviceId, DateTimeImmutable $timestamp, float $speed)
    {
        $this->deviceId = $deviceId;
        $this->timestamp = $timestamp;
        $this->speed = $speed;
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
