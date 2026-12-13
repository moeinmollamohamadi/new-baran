<?php

namespace App\Listeners\Notification;

use App\Events\Device\MaxLightDetected;
use App\Models\Hole;
use Kavoshgaran\Services\NotificationService;

class SendMaxLightNotifications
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
     * @param MaxLightDetected $event
     * @return void
     */
    public function handle(MaxLightDetected $event)
    {
        $hole = Hole::query()->where('Dev_Id', $event->device_id)->first();

        if (!$hole) return;

        foreach ($hole->owners()->join('users', 'owners.Mobile1', 'users.mobile')->pluck('users.id') as $id) {
            NotificationService::maxLightEvent($id, $hole['Name'], $event->light);
        }
    }
}
