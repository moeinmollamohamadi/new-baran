<?php

namespace App\Listeners\Notification;

use App\Events\Device\AcTurnedOff;
use App\Models\DevicesControlPump;
use App\Models\Hole;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Kavoshgaran\Services\NotificationService;

class SendAcTurnedOffNotifications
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
     * @param AcTurnedOff $event
     * @return void
     */
    public function handle(AcTurnedOff $event)
    {
        $hole = Hole::query()->where('Dev_Id', $event->device_id)->first();


        if (!$hole) return;

        $ids = [];

        $delay = Carbon::parse($event->timestamp)->format('H:i');
        foreach ($hole->owners()->join('users', 'owners.Mobile1', 'users.mobile')->pluck('users.id') as $id) {
            NotificationService::acOffEvent($id, $hole['Name'],$delay);
            $ids[] = $id;
        }

        foreach ($hole->agents()->join('users', 'agents.Mobile', 'users.mobile')->pluck('users.id') as $id) {
            if (!in_array($id, $ids)) {
                NotificationService::acOffEvent($id, $hole['Name'],$delay);
                $ids[] = $id;
            }
        }
    }
}
