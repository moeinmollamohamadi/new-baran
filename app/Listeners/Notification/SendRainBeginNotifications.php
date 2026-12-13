<?php

namespace App\Listeners\Notification;

use App\Events\Device\MinSimCreditDetected;
use App\Events\Device\RainBeginDetected;
use App\Models\Hole;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Kavoshgaran\Services\NotificationService;

class SendRainBeginNotifications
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
     * @param RainBeginDetected $event
     * @return void
     */
    public function handle(RainBeginDetected $event)
    {

        $hole = Hole::query()->where('Dev_Id', $event->device_id)->first();

        if (!$hole) return;

        foreach (User::query()->whereIn('mobile', $hole->owners()->pluck('Mobile1'))->pluck('id') as  $id) {
            NotificationService::rainBeginEvent($id, $hole['id'], $hole['Name'], Carbon::parse($event->started_at)->format('H:i'));
        }
    }
}
