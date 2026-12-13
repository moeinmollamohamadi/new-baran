<?php

namespace App\Events\Device;

use DateTimeImmutable;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RainBeginDetected
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $device_id;
    public  $hole_id;
    public DateTimeImmutable $started_at;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(int $device_id,$hole_id, DateTimeImmutable $started_at)
    {
        $this->device_id = $device_id;
        $this->started_at = $started_at;
        $this->hole_id = $hole_id;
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
