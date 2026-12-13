<?php

namespace App\Jobs\Hour24;

use App\Models\Config;
use App\Models\Device;
use App\Models\HoleTemp;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Kavoshgaran\Notification\NotificationMaker;

class AlertForDisconnectedDevices implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    public function __construct()
    {
        //
    }


    public function handle()
    {

        // todo:check devid for hole --> dastgah entesab dadde shode bashe

        $adminNum = Config::query()->where('key', 'Device_Admin_Number')->first()['value'];

        Device::query()->where('IsConfiged', 1)->chunk(100, function ($devices) use ($adminNum) {

            foreach ($devices as $d) {

                $last = HoleTemp::query()->where('Dev_id', $d->id)->orderBy('Date', 'desc')->orderBy('Time', 'desc')->first();

                if(!$last) continue;

                if (Carbon::parse($last->Date . ' ' . $last->Time)->diffInHours(now(), true) > 23) {

                    $text = "دستگاه {$d->DType}:{$d->id} با شماره سریال {$d->Serial} ارتباط خود با سامانه را از دست داده است .";

                    NotificationMaker::make(User::getOrCreateUserRecord($adminNum)->id, 2078, $text);
                }
            }
        });
    }
}
