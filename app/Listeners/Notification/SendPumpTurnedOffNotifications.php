<?php

namespace App\Listeners\Notification;

use App\Events\Device\PumpTurnedOff;
use App\Models\DevicesControlPump;
use App\Models\Hole;
use Illuminate\Support\Facades\Log;
use Kavoshgaran\Services\NotificationService;

class SendPumpTurnedOffNotifications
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
     * @param PumpTurnedOff $event
     * @return void
     */
    public function handle(PumpTurnedOff $event)
    {
        $pump=DevicesControlPump::query()->find($event->pump_id);
        if (!$pump) return;
        $hole = Hole::query()->find($pump->hole_id);
        if (!$hole) return;


//        $hole = Hole::query()->where('Dev_Id', $event->device_id)->first();
//
//        if (!$hole) return;
//
//        $device=DevicesControlPump::query()->where('hole_id',$hole->id)->first();
//        if (!$device) return;

        $ids = [];


        foreach ($hole->owners()->join('users', 'owners.Mobile1', 'users.mobile')->pluck('users.id') as $id) {
            NotificationService::pumpOffEvent($id, $hole['Name']);
            $ids[] = $id;
        }

        foreach ($hole->owners()->join('users', 'owners.Mobile2', 'users.mobile')->pluck('users.id') as $id) {
            NotificationService::pumpOffEvent($id, $hole['Name']);
            $ids[] = $id;
        }

        foreach ($hole->agents()->join('users', 'agents.Mobile', 'users.mobile')->pluck('users.id') as $id) {
            if (!in_array($id, $ids)) {
                NotificationService::pumpOffEvent($id, $hole['Name']);
                $ids[] = $id;
            }
        }
    }
}
