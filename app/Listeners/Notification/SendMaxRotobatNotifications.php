<?php

namespace App\Listeners\Notification;

use App\Events\Device\MaxRotobatDetected;
use App\Models\Hole;
use Kavoshgaran\Services\NotificationService;

class SendMaxRotobatNotifications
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
     * @param MaxRotobatDetected $event
     * @return void
     */
    public function handle(MaxRotobatDetected $event)
    {
        $hole = Hole::query()->where('Dev_Id', $event->device_id)->first();

        if (!$hole) return;

        foreach ($hole->owners()->join('users', 'owners.Mobile1', 'users.mobile')->pluck('users.id') as $id) {
            NotificationService::maxRotobatEvent($id, $hole['Name'], $event->rotobat);
        }
    }
}
