<?php

namespace App\Listeners\Notification;

use App\Events\OnlineLearning\OnlineLearningAdded;
use App\Models\Agricul;
use App\Models\OnlineLearning;
use App\Models\User;
use Kavoshgaran\Notification\NotificationMaker;

class SendOnlineLearningAdded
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

    public function handle(OnlineLearningAdded $event)
    {
        $learning = OnlineLearning::query()->find($event->learning_id);

        $agName = Agricul::query()->find($learning->agricul_id)->getName();
        $text = "$agName یک آموزش جدید ثبت کرده است. لطفا برای بررسی و تائید یا رد آن اقدام نمایید.";

        NotificationMaker::make(User::getOrCreateUserRecord('09133922491')->id, 2077, $text)->register();
    }
}
