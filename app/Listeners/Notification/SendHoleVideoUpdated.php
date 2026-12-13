<?php

namespace App\Listeners\Notification;

use App\Events\Admin\HoleVideoUpdated;
use App\Models\Hole;
use Kavoshgaran\Notification\NotificationMaker;

class SendHoleVideoUpdated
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
     * @param HoleVideoUpdated $event
     * @return void
     */
    public function handle(HoleVideoUpdated $event)
    {
        $hole = Hole::query()->find($event->hole_id);

        if (!$hole) return;

        foreach ($hole->owners()->join('users', 'owners.Mobile1', 'users.mobile')->pluck('users.id') as $id) {

            $txt = "فیلم چاه {$hole['Name']} بروزرسانی شد.";

            NotificationMaker::make($id, 6011, $txt)->register();
        }
    }
}
