<?php

namespace App\Events\TechnicalForecast;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TechnicalForecastAccepted
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $forecast_id;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(int $forecast_id)
    {
        $this->forecast_id = $forecast_id;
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
