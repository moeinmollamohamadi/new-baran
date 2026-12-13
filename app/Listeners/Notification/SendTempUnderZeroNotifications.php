<?php

namespace App\Listeners\Notification;

use App\Events\Device\TempUnderZeroDetected;
use App\Models\Hole;
use Illuminate\Support\Facades\Log;
use Kavoshgaran\Services\NotificationService;

class SendTempUnderZeroNotifications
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
     * @param TempUnderZeroDetected $event
     * @return void
     */
    public function handle(TempUnderZeroDetected $event)
    {
//        Log::info('TempUnderZeroDetected');
//
//        $hole = Hole::query()->where('Dev_Id', $event->device_id)->first();
//
        $hole=Hole::query()->find($event->hole_id);
        if (!$hole) return;

        if (in_array(verta()->month, [1, 12,2])) {
            foreach ($hole->owners()->join('users', 'owners.Mobile1', 'users.mobile')->pluck('users.id') as $id) {
                NotificationService::underZeroTempEvent($id, $hole['Name']);
            }
        }
    }
}
