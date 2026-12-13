<?php

namespace App\Events\OnlineLearning;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OnlineLearningAccepted
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $learning_id;

    public function __construct(int $learning_id)
    {
        $this->learning_id = $learning_id;
    }


    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('channel-name');
    }
}
