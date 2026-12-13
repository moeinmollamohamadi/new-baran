<?php

namespace App\Listeners\Notification;

use App\Events\Device\MaxWindSpeedDetected;
use App\Models\Hole;
use Kavoshgaran\Services\NotificationService;

class SendMaxWindSpeedNotifications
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
     * @param MaxWindSpeedDetected $event
     * @return void
     */
    public function handle(MaxWindSpeedDetected $event)
    {
        $hole = Hole::query()->where('Dev_Id', $event->device_id)->first();

        if (!$hole) return;
        if (in_array(verta()->month, [1,2,3,4,5,6,7,8])) {
        foreach ($hole->owners()->join('users', 'owners.Mobile1', 'users.mobile')->pluck('users.id') as $id) {
            NotificationService::maxWindSpeedEvent($id, $hole['id'], $hole['Name'], $hole['LastWindSpeed']);
        }
        }
    }
}
