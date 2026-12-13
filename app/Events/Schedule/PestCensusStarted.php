<?php

namespace App\Events\Schedule;

use DateTimeImmutable;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PestCensusStarted
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $pest_id;
    public int $product_id;
    public DateTimeImmutable $timestamp;

    /**
     * Create a new event instance.
     *
     * @param int $pest_id
     * @param int $product_id
     * @param DateTimeImmutable $timestamp
     */
    public function __construct(int $pest_id, int $product_id, DateTimeImmutable $timestamp)
    {
        $this->pest_id = $pest_id;
        $this->product_id = $product_id;
        $this->timestamp = $timestamp;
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
