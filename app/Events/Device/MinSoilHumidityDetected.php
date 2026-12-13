<?php

namespace App\Events\Device;

use DateTimeImmutable;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MinSoilHumidityDetected
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public  $device_id;
    public  $hole_id;
    public  $piece_id;
    public  $rotobat;
    public DateTimeImmutable $timestamp;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct( $device_id,$piece_id,$hole_id,$rotobat, DateTimeImmutable $timestamp)
    {
        $this->hole_id = $hole_id;
        $this->device_id = $device_id;
        $this->piece_id = $piece_id;
        $this->rotobat = $rotobat;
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
