<?php

namespace App\Listeners\Notification;

use App\Events\Device\AcPumpSwinged;
use App\Events\Device\AcSwinged;
use App\Models\Admin;
use App\Models\DevicesControlPump;
use App\Models\Hole;
use Illuminate\Support\Carbon;
use Kavoshgaran\Services\NotificationService;

class SendAcSwingedNotifications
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
     * @param AcPumpSwinged $event
     * @return void
     */
    public function handle(AcPumpSwinged $event)
    {
        $device=DevicesControlPump::query()->find($event->device_id);
        $hole=Hole::query()->find($event->hole_id);
        if (!$device) return;
        if (!$hole) return;
        $ids = [];
        $delay = Carbon::parse($event->timestamp)->format('H:i');

        foreach ($hole->owners()->join('users', 'owners.Mobile1', 'users.mobile')->pluck('users.id') as $id) {
            NotificationService::acPumpSwingEvent($id, $hole['Name'], $delay);
            $ids[] = $id;
        }

        foreach ($hole->owners()->join('users', 'owners.Mobile2', 'users.mobile')->pluck('users.id') as $id) {
            NotificationService::acPumpSwingEvent($id, $hole['Name'], $delay);
            $ids[] = $id;
        }
        foreach ($hole->agents()->join('users', 'agents.Mobile', 'users.mobile')->pluck('users.id') as $id) {
            if (!in_array($id, $ids)) {
                NotificationService::acPumpSwingEvent($id, $hole['Name'], $delay);
                $ids[] = $id;
            }
        }

        foreach (Admin::query()->join('users', 'admins.Mobile', 'users.mobile')->pluck('users.id') as $id) {
            NotificationService::acPumpSwingEvent($id, $hole['Name'], $delay);
            $ids[] = $id;
        }

    }
}
