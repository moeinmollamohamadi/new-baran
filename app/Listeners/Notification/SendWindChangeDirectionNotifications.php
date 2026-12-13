<?php

namespace App\Listeners\Notification;

use App\Events\Device\MaxWindSpeedDetected;
use App\Events\Device\WindChangeDirection;
use App\Models\Hole;
use Illuminate\Support\Carbon;
use Kavoshgaran\Services\NotificationService;

class SendWindChangeDirectionNotifications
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
    public function handle(WindChangeDirection $event)
    {
        $hole = Hole::query()->where('Dev_Id', $event->device_id)->first();
        $delay = Carbon::parse($event->timestamp)->format('H:i');
        if (!$hole) return;
        if (in_array(verta()->month, [12,1,2])) {
        foreach ($hole->owners()->join('users', 'owners.Mobile1', 'users.mobile')->pluck('users.id') as $id) {
            NotificationService::WindChangeDirectionEvent($id, $hole['id'], $hole['Name'], $delay);
        }
        }
    }
}
