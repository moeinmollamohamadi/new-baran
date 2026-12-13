<?php

namespace App\Listeners\Notification;

use App\Events\GrowLevelChangedEvent;
use App\Models\ProductGrowLevel;
use Kavoshgaran\Notification\NotificationMaker;

class SendGrowLevelChangedNotification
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

    public function handle(GrowLevelChangedEvent $event)
    {
        $afterTitle = ProductGrowLevel::query()->find($event->afterLevelId)->value('title');

        $txt = "امروز باغ {$event->piece->Name} {$event->piece->hole->Name} به مرحله رشد {$afterTitle} وارد شد.";

        NotificationMaker::make($event->piece->owner->user->id, 2023, $txt)->register();
    }
}
