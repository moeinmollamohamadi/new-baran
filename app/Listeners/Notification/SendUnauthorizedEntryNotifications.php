<?php

namespace App\Listeners\Notification;

use App\Events\Device\UnathorizedEntryDetected;
use App\Events\Device\UnauthorizedEntryDetected;
use App\Models\Hole;
use Kavoshgaran\Services\NotificationService;

class SendUnauthorizedEntryNotifications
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
     * @param UnauthorizedEntryDetected $event
     * @return void
     */
    public function handle(UnauthorizedEntryDetected $event)
    {
        $hole = Hole::query()->where('Dev_Id', $event->device_id)->first();

        if (!$hole) return;

        foreach ($hole->agents()->join('users', 'agents.Mobile', 'users.mobile')->pluck('users.id') as $id) {
            NotificationService::unauthorizedEntryEvent($id, $hole['Name']);
        }
    }
}
