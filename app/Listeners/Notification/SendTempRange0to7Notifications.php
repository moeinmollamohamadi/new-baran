<?php

namespace App\Listeners\Notification;

use App\Events\Device\TempRange0to7Detected;
use App\Models\Hole;
use Illuminate\Support\Facades\Log;
use Kavoshgaran\Services\NotificationService;

class SendTempRange0to7Notifications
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
     * @param TempRange0to7Detected $event
     * @return void
     */
    public function handle(TempRange0to7Detected $event)
    {
        $hole=Hole::query()->find($event->hole_id);
        if (!$hole) return;

        if (in_array(verta()->month, [9, 10 ,11,12])) {

            foreach ($hole->owners()->join('users', 'owners.Mobile1', 'users.mobile')->pluck('users.id') as $id) {
                NotificationService::between0and7TempEvent($id, $hole['Name'], $event->temp);
            }
        }

//        $hole = Hole::query()->where('Dev_Id', $event->device_id)->first();
//
//        if (!$hole) return;
//
//        if (in_array(verta()->month, [1, 2, 12])) {
//            foreach ($hole->owners()->join('users', 'owners.Mobile1', 'users.mobile')->pluck('users.id') as $id) {
//                NotificationService::between0and7TempEvent($id, $hole['Name'], $event->temp);
//            }
//        }
    }
}
