<?php

namespace App\Listeners\Notification;

use App\Events\Admin\HoleGifUpdated;
use App\Models\Hole;
use Kavoshgaran\Notification\NotificationMaker;

class SendHoleGifUpdated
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
     * @param HoleGifUpdated $event
     * @return void
     */
    public function handle(HoleGifUpdated $event)
    {
        $hole = Hole::query()->find($event->hole_id);

        if (!$hole) return;

        foreach ($hole->owners()->join('users', 'owners.Mobile1', 'users.mobile')->pluck('users.id') as $id) {

            $txt = "تصویر راداری ایستگاه {$hole['Name']} بروزرسانی شد.";

            NotificationMaker::make($id, 6001, $txt)->register();
        }
    }
}
