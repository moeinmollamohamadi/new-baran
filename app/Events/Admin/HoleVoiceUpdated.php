<?php

namespace App\Events\Admin;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class HoleVoiceUpdated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $hole_id;

    /**
     * Create a new event instance.
     *
     * @param int $hole_id
     */
    public function __construct(int $hole_id)
    {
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
