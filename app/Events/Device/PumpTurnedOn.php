<?php

namespace App\Events\Device;

use DateTimeImmutable;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PumpTurnedOn
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $device_id;
    public int $pump_id;
    public  $time_off;
    public  $date_time_off;
    public DateTimeImmutable $timestamp;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(int $device_id,$pump_id,$date_time_off,$time_off, DateTimeImmutable $timestamp)
    {
        $this->device_id = $device_id;
        $this->pump_id = $pump_id;
        $this->timestamp = $timestamp;//زمان فعلی به صورت تایم استنپ
        $this->time_off = $time_off;///مدت زمان خاموشی به صورت H:i:s
        $this->date_time_off = $date_time_off;///تاریخ و زمان خاموشی به صورت تایم استنپ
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
