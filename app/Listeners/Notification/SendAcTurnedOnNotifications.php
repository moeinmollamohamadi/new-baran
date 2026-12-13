<?php

namespace App\Listeners\Notification;

use App\Events\Device\AcTurnedOn;
use App\Models\Hole;
use App\Models\HoleStatus;
use Illuminate\Support\Carbon;
use Kavoshgaran\Services\NotificationService;

class SendAcTurnedOnNotifications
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
     * @param AcTurnedOn $event
     * @return void
     */
    public function handle(AcTurnedOn $event)
    {
        $hole = Hole::query()->where('Dev_Id', $event->device_id)->first();

        if (!$hole) return;
        $delay = Carbon::parse($event->timestamp)->format('H:i');

//        $delay = $this->khamoshi($hole['id']);

        $ids = [];

        foreach ($hole->owners()->join('users', 'owners.Mobile1', 'users.mobile')->pluck('users.id') as $id) {
            NotificationService::acOnEvent($id, $hole['Name'], $delay);
            $ids[] = $id;
        }

        foreach ($hole->agents()->join('users', 'agents.Mobile', 'users.mobile')->pluck('users.id') as $id) {
            if (!in_array($id, $ids)) {
                NotificationService::acOnEvent($id, $hole['Name'], $delay);
                $ids[] = $id;
            }
        }
    }

//    private function khamoshi($hole_id)
//    {
//        $last_off = HoleStatus::query()->where('Status', 'OFF')->where('hid', $hole_id)->orderBy('id', 'desc')->value('created_at');
//        $last_on = HoleStatus::query()->where('Status', 'ON')->where('hid', $hole_id)->orderBy('id', 'desc')->value('created_at');
//
//        $delya = verta($last_off)->formatDifference(verta($last_on));
//
//        return str_replace([" بعد", " قبل"], ["", ""], $delya);
//    }
}
