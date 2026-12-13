<?php

namespace App\Listeners;

use Kavoshgaran\Notification\NotificationMaker;

class SendWrongPasswordNotifyListener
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
     * @param object $event
     * @return void
     */
    public function handle($event)
    {
        $text = 'یک تلاش ناموفق برای ورود به حساب کاربری شما شناسایی گردید.';

        NotificationMaker::make($event->user->id, 2037, $text)->register();
    }
}
