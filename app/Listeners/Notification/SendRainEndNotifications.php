<?php

namespace App\Listeners\Notification;

use App\Events\Device\MinSimCreditDetected;
use App\Events\Device\RainBeginDetected;
use App\Events\Device\RainEndDetected;
use App\Models\Hole;
use App\Models\User;
use Hekmatinasser\Verta\Verta;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Kavoshgaran\Services\NotificationService;

class SendRainEndNotifications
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
     * @param RainEndDetected $event
     * @return void
     */
    public function handle(RainEndDetected $event)
    {
        $hole = Hole::query()->where('Dev_Id', $event->device_id)->first();

        if (!$hole) return;

        $period = Carbon::parse($event->started_at)->diffInMinutes($event->finished_at);

        foreach (User::query()->whereIn('mobile', $hole->owners()->pluck('Mobile1'))->pluck('id') as  $id) {
            NotificationService::rainEndEvent($id, $hole['id'], $hole['Name'], abs($period), $event->mm);
        }
    }
}
