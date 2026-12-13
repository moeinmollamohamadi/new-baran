<?php

namespace App\Listeners\Notification;

use App\Events\OnlineLearning\OnlineLearningAccepted;
use App\Models\OnlineLearning;
use App\Models\User;
use Kavoshgaran\Notification\NotificationMaker;

class SendOnlineLearningAccepted
{
    public function __construct()
    {
        //
    }

    public function handle(OnlineLearningAccepted $event)
    {
        $learning = OnlineLearning::query()->find($event->learning_id);

//        $hole = Hole::query()->find($this->hole_id);

        $agName = $learning->agricul->getName();

        $text = "یک آموزش جدید توسط کارشناس";
        $text .= " {$agName} ";
        $text .= "ثبت شد.";

//        $user_ids = User::query()->whereIn('mobile', $hole->owners()->pluck('Mobile1'));
        foreach (User::query()->pluck('id') as $id) {
            NotificationMaker::make($id, 4001, $text)->register();
        }
    }
}
