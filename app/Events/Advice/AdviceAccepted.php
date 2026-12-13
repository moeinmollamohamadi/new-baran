<?php

namespace App\Events\Advice;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AdviceAccepted
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $advice_id;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(int $advice_id)
    {
        $this->advice_id = $advice_id;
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
