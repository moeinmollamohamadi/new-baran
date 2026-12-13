<?php

namespace App\Events\Admin;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class APIHoleRemoved
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $hole_id;
    public int $api_id;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(int $api_id, int $hole_id)
    {
        $this->hole_id = $hole_id;
        $this->api_id = $api_id;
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
