<?php

namespace App\Listeners\Notification;

use App\Events\Device\LowWaterLevelDetected;
use App\Events\Device\MaxWindSpeedDetected;
use App\Events\Device\WindChangeDirection;
use App\Models\Device;
use App\Models\DevicesWaterLevel;
use App\Models\Hole;
use Illuminate\Support\Carbon;
use Kavoshgaran\Services\NotificationService;

class SendLowWaterLevelNotifications
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param WindChangeDirection $event
     * @return void
     */
    public function handle(LowWaterLevelDetected $event)
    {
        $hole = Hole::query()->find( $event->hole_id);
        $device = DevicesWaterLevel::query()->find($event->device_id);
        $name=$device->name;

        $delay = Carbon::parse($event->timestamp)->format('H:i');
        if (!$hole) return;
        if (!$device) return;

        foreach ($hole->owners()->join('users', 'owners.Mobile1', 'users.mobile')->pluck('users.id') as $id) {
            NotificationService::LowWaterLevel($id,$name ,$delay);
        }
    }
}
