<?php

namespace App\Listeners\Notification;

use App\Events\Device\MaxPressureDetected;
use App\Models\Hole;
use Kavoshgaran\Services\NotificationService;

class SendMaxPressureNotifications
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
     * @param MaxPressureDetected $event
     * @return void
     */
    public function handle(MaxPressureDetected $event)
    {
        $hole = Hole::query()->where('Dev_Id', $event->device_id)->first();

        if (!$hole) return;

        foreach ($hole->owners()->join('users', 'owners.Mobile1', 'users.mobile')->pluck('users.id') as $id) {
            NotificationService::maxPressureEvent($id, $hole['Name'], $event->pressure);
        }
    }
}
