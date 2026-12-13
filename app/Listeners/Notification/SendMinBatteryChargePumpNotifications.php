<?php

namespace App\Listeners\Notification;

use App\Events\Device\MinBatteryChargeDetected;
use App\Events\Device\MinBatteryChargeDetectedPump;
use App\Models\DevicesControlPump;
use App\Models\Hole;
use App\Models\User;
use Illuminate\Support\Carbon;
use Kavoshgaran\Services\NotificationService;

class SendMinBatteryChargePumpNotifications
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
     * @param MinBatteryChargeDetectedPump $event
     * @return void
     */
    public function handle(MinBatteryChargeDetectedPump $event)
    {
        $device=DevicesControlPump::query()->find($event->device_id);
        $hole=Hole::query()->find($event->hole_id);
        if (!$device) return;
        if (!$hole) return;
        $ids = [];
        $delay = Carbon::parse($event->timestamp)->format('H:i');

        foreach ($hole->owners()->join('users', 'owners.Mobile1', 'users.mobile')->pluck('users.id') as $id) {
            if (!in_array($id, $ids)) {
                NotificationService::minBatteryChargeEventPmp($id,  $hole['Name'],$delay);
                $ids[] = $id;
            }
        }

        foreach ($hole->agents()->join('users', 'agents.Mobile', 'users.mobile')->pluck('users.id') as $id) {
            if (!in_array($id, $ids)) {
                NotificationService::minBatteryChargeEventPmp($id, $hole['Name'],$delay);
                $ids[] = $id;
            }
        }
    }
}
