<?php

namespace App\Listeners\Notification;

use App\Events\Advice\AdviceAccepted;
use App\Models\Advice;
use App\Models\Hole;
use App\Models\Notification;
use App\Models\User;

class SendAdviceAcceptedNotification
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

    public function handle(AdviceAccepted $event): void
    {
        $advice = Advice::query()->find($event->advice_id);

        $holes = Hole::query()->where('id', $advice->hole_id)->get() ?? Hole::query()->where('Ostan', $advice->ostan)->where('City', $advice->city)->get();

//        $agName = $this->getAuthorName();

        foreach ($holes as $hole) {

            $phones = $hole->owners()->pluck('Mobile1');

//            $date = verta($this->date)->formatDate();
//            $type = $this->hole_id ? 'تخصصی' : 'عمومی';

            $text = "توصیه جدید با موضوع ";
            $text .= " {$advice->GetTitle()} ";
            $text .= " برای ایستگاه ";
            $text .= " {$hole->Name} ";
            $text .= "ثبت شد.";

            $user_ids = User::query()->whereIn('mobile', $phones)->pluck('id');

            foreach ($user_ids as $id) Notification::addInfo($id, $text, 'ثبت توصیه', date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
        }
    }
}
