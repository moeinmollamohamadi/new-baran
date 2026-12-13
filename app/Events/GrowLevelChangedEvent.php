<?php

namespace App\Events;

use App\Models\Piece;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class GrowLevelChangedEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Piece $piece;
    public int $afterLevelId;

    public function __construct(Piece $piece, int $afterId)
    {
        $this->piece = $piece;
        $this->afterLevelId = $afterId;
    }

    public function broadcastOn()
    {
        return new PrivateChannel('channel-name');
    }
}
