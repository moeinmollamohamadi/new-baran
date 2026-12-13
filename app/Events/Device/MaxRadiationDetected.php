<?php

namespace App\Events\Device;

use DateTimeImmutable;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MaxRadiationDetected
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $device_id;
    public DateTimeImmutable $timestamp;
    public float $radiation;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(int $device_id, DateTimeImmutable $timestamp, float $radiation)
    {
        $this->device_id = $device_id;
        $this->timestamp = $timestamp;
        $this->radiation = $radiation;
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
