<?php

namespace App\Listeners\Notification;

use App\Events\Advice\AdviceAdded;
use App\Models\Advice;
use App\Models\Agent;
use App\Models\Agricul;
use App\Models\User;
use Kavoshgaran\Notification\NotificationMaker;

class SendAdviceAddedNotification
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

    public function handle(AdviceAdded $event): void
    {

        $advice = Advice::query()->find($event->advice_id);

        if ($advice->agent_id) {
            $agent = Agent::query()->find($advice->agent_id);
            $agName = $agent ? $agent->getName() : '';
        }

        if ($advice->agri_id) {
            $agricul = Agricul::query()->find($advice->agri_id);
            $agName = $agricul ? $agricul->getName() : '';
        }

        $text = "$agName یک توصیه جدید ثبت کرده است. لطفا برای بررسی آن اقدام نمایید.";

        NotificationMaker::make(User::getOrCreateUserRecord('09133922491')->id, 2074, $text)->register();
    }
}
