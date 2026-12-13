<?php

namespace App\Http\Controllers\Api;

use App\CodeBase\Repositories\Giah\GrowLevelRepository;
use App\Events\Device\MinBatteryChargeDetected;
use App\Events\Device\PumpTurnedOn;
use App\Http\Controllers\Controller;
use App\Models\DevicesControlPump;
use App\Models\Hole;
use App\Models\Owner;
use App\Models\Piece;
use App\Models\User;
use App\Repository\TempRepository;
use App\tbasoft\DBFunction;
use Carbon\Carbon;
use Hekmatinasser\Verta\Verta;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Kavoshgaran\Notification\NotificationMaker;
use Kavoshgaran\Services\UserNotificationsConfigService;
use Kavoshgaran\Services\WaterNeedRepository;

class LumenSmsCliController extends Controller
{
    const APIKEY = 'bs5aih@ni4823hhswu3@vyi4cr@iiuisj@fnrtsi@2323';

    public function validateAPIKey()
    {
        if (request('key', '') !== self::APIKEY) abort(403, 'Wrong Api Key');
    }
    private function oneTimeLimiter($identifier, $ttl, $callback): void
    {
        cache()->remember(__NAMESPACE__ . __CLASS__ . $identifier, $ttl, $callback);
    }

    public function help($key, $mobile)
    {
        $text = "راهنمای سامانه پیامکی\n";
        $text .= "آب: مدیریت آبیاری\n";
        $text .= "باغ: اطلاعات باغ‌ها\n";
        $text .= "هوا: گزارش هواشناسی\n";
        $text .= "پمپ: وضعیت عملکرد پمپ\n";
        $text .= " یکی از گزینه‌های بالا را به شماره 10005645 ارسال کنید.";


// کش ۱۰ دقیقه‌ای برای جلوگیری از ارسال تکراری
        $identifier = __METHOD__ . '_help_sms_' . $mobile;

        if (!Cache::has($identifier)) {

            Cache::put(
                $identifier,
                true,
                now()->addMinutes(10)
            );

            sendSMS($mobile, $text);
        }
        return response($text, 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function offAllAlert($key, $mobile)
    {
        $user_id = User::getOrCreateUserRecord($mobile)['id'];

        foreach (config('notifications.setting') as $code => $cfg) {
            UserNotificationsConfigService::setNotificationConfig($user_id, $code, NotificationMaker::CHANNEL_PUSH, false);
            UserNotificationsConfigService::setNotificationConfig($user_id, $code, NotificationMaker::CHANNEL_SMS, false);
            UserNotificationsConfigService::setNotificationConfig($user_id, $code, NotificationMaker::CHANNEL_CALL, false);
        }

        $text = "سیستم اطلاع رسانی به طور کامل برای شما غیرفعال شد.";

        sendSMS($mobile, $text);

        return response('ok', 200);
    }

    public function onAllAlert($key, $mobile)
    {
        $user_id = User::getOrCreateUserRecord($mobile)['id'];

        UserNotificationsConfigService::setConfig($user_id);

        $text = "سیستم اطلاع رسانی در تمامی ساعات برای شما فعال شد.";

        sendSMS($mobile, $text);

        return response('ok', 200);
    }

    public function water($key, $mobile)
    {
        $this->validateAPIKey();
        $owners = Owner::query()
            ->where('Mobile1', $mobile)
            ->orWhere('Mobile2', $mobile)
            ->with('hole')
            ->get();

        if ($owners->isEmpty()) {
            return response('ok', 200);
        }

// انتخاب تصادفی یک ایستگاه
        $owner = $owners->random();

        if (empty($owner->hole)) {
            return response('ok', 200);
        }

        $hole = $owner->hole;
        if (isset($hole)) {

            if ($owner) {
                $text = '';

                $dt = verta($owner->DateAbBadi)->format('Y/m/d');
                $time = verta($owner->DateAbBadi)->format('H:i');

                $text .= "ایستگاه {$hole->Name}\n";
                $text .= "نوبت آبیاری شما تاریخ {$dt} ساعت {$time} است.\n";
            }
            $pieces = Piece::query()
                ->where('owner_id', $owner['id'])
                ->where('hole_id', $hole->id)
                ->with('hole')->get();

            if (isset($pieces)) {
                foreach ($pieces as $key => $piece) {
                    if ($key == 3)
                        break;
                    $text .= " نیاز آبی باغ ";
                    $niaz = WaterNeedRepository::niazText($piece, date('Y-m-d'));

                    $text .= $piece['Name'];
                    $text .= " : ";
                    $text .= $niaz;
                    $text .= "\n";



                }

                $identifier = __METHOD__ . 'watersms' . $mobile . '@';

                if (!Cache::has($identifier)) {
                    Cache::put($identifier, true, now()->addSeconds(600));
                    sendSMS($mobile, trim($text));
                }


            }

        }

        return response($text, 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');

    }

    public function weather($key, $mobile)
    {
        $this->validateAPIKey();
        $owners = Owner::query()
            ->where('Mobile1', $mobile)
            ->orWhere('Mobile2', $mobile)
            ->with('hole')
            ->get();

        if ($owners->isEmpty()) {
            return response('ok', 200);
        }

// انتخاب تصادفی یک ایستگاه
        $owner = $owners->random();

        if (!$owner->hole) {
            return response('ok', 200);
        }

        $text =null;
        if (isset($owner['hole']))
            $hole=$owner['hole'];
        else
            return response('ok', 200);

        if (isset($hole)) {

                $temp = round($hole->LastTemp, 2);
                $rotoobat = round($hole->LastRotobat, 2);
                $wind = round($hole->LastWindSpeed, 2);
                $hname = $hole->Name;
//                $verta = Verta::parse($hole->getLastTempDateTimeText());;
//                $dateupdate=$verta->format('Y/m/d');
//                $timeupdate=$verta->format('H:i');
//                $last_pressure = $hole->GetLastPressureValue();
//                $last_wind_degrees = $hole->GetLastWindDegreesValue();

                $last_light = $hole->GetLastLightValue();

                $sum_rain = \App\Repository\TempRepository::GetSumRain($hole->id);
                $sum_rain_today = \App\Repository\TempRepository::GetSumRainToday($hole->id);

                $sum_high_temp =TempRepository::sumHighTempEmsalInHours($hole->id);
                $sum_zero_to_7 = TempRepository::sumNiazSarmaieTempInHours($hole->id);
                 $zero_hour = TempRepository::sumZirSefrTempInHours($hole->id);

//
//                $sum_high_temp = Cache::remember("sum_high_temp_{$hole->id}_" . date('Y-m-d'), now()->addHours(6), function () use ($hole) {
//                    return TempRepository::sumHighTempEmsalInHours($hole->id);
//                });
//
//
//                $sum_zero_to_7 = Cache::remember("sum_zero_to_7_{$hole->id}__" . date('Y-m-d'), now()->addHours(6), function () use ($hole) {
//                    return TempRepository::sumNiazSarmaieTempInHours($hole->id);
//                });
//
//            $zero_hour = Cache::remember("sum_zero_{$hole->id}_" . date('Y-m-d'), now()->addHours(6), function () use ($hole) {
//                    return TempRepository::sumZirSefrTempInHours($hole->id);
//                });
//

            $text = "هم اکنون ایستگاه {$hname}\n";

            $text .= "دمای هوا {$temp} و رطوبت {$rotoobat}%";

            $text .= "سرعت باد {$wind}";

            if ($last_light) {
                $text .= "شدت نور {$last_light}";
            }

//                if ($last_wind_degrees) {
//                    $text .= " و جهت باد {$last_wind_degrees}";
//                }

            $text .= "بارش امروز {$sum_rain_today}  و مجموع سال {$sum_rain} است.";

            $text .= "نیاز گرمایی {$sum_high_temp} و نیاز سرمایی {$zero_hour} و تعداد ساعات دمای زیر صفر {$sum_zero_to_7}  است.";



            }else{
                $text = "باعرض پوزش ایستگاه مورد نظر یافت نشد.";

            }
        $identifier = __METHOD__ . 'weathersms'. $mobile . '@' ;

        if (!Cache::has($identifier)) {
            Cache::put($identifier, true, now()->addSeconds(600)); // تا ۶۰۰ ثانیه قفل
            sendSMS($mobile, $text);
        }




        return response($text, 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function pump($key, $mobile)
    {
        $this->validateAPIKey();
        $owners = Owner::query()
            ->where('Mobile1', $mobile)
            ->orWhere('Mobile2', $mobile)
            ->with('hole')
            ->get();

        if ($owners->isEmpty()) {
            return response('ok', 200);
        }

// انتخاب تصادفی یک ایستگاه
        $owner = $owners->random();

        if (!$owner->hole) {
            return response('ok', 200);
        }

        $hole = $owner->hole;

        $controlPump = DevicesControlPump::query()
            ->where('hole_id', $hole->id)
            ->first();

        if ($controlPump) {

            $lastStatus = $controlPump->GetLastStatus();

            if ($lastStatus) {
                $owners = Owner::query()
                    ->where('hid', $hole->id)
                    ->orderBy('DateAbBadi','desc')
                    ->get();

                $today = now();
                $currentOwner = null;

                foreach ($owners as $own) {


                    // تاریخ شروع آبیاری (میلادی)
                    $start = Carbon::parse($own->DateAbBadi);

                    // پایان آبیاری بر اساس مدت زمان آبیاری
                    $end = Carbon::parse($own->DateAbBadi)->addHours($own->HourSum);


                    if ($today->between($start, $end)) {
                        $currentOwner = $own;
                        break;
                    }
                }

                $acStatus = $lastStatus->power ? 'وصل' : 'قطع';
                $pumpStatus = $lastStatus->status ? 'روشن' : 'خاموش';

                $date = verta($lastStatus->updated_at)->format('Y/m/d');
                $time = verta($lastStatus->updated_at)->format('H:i');

                $text  = "ایستگاه {$hole->Name}\n";
                $text .= "ساعت {$time} موتور پمپ {$pumpStatus} و برق چاه {$acStatus} است.\n";
                if ($currentOwner){
                    $text .= "اکنون نوبت آبیاری ";
                    $text .= $currentOwner->getFullNameAttribute();
                    $text .= " می باشد";
                }

            } else {

                $text  = "ایستگاه {$hole->Name}\n\n";
                $text .= "هنوز اطلاعاتی از کنترل پمپ این ایستگاه ثبت نشده است.";
            }

        } else {

            $text  = "ایستگاه {$hole->Name}\n";
            $text .= "برای این ایستگاه کنترل پمپ ثبت نشده است.";
        }

        $identifier = __METHOD__ . 'pumpsms' . $mobile . '@';
        if (!Cache::has($identifier)) {
            Cache::put($identifier, true, now()->addSeconds(600));
            sendSMS($mobile, $text);
        }

        return response($text, 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function piece($key, $mobile)
    {
        $this->validateAPIKey();

        $owners = Owner::query()
            ->where('Mobile1', $mobile)
            ->orWhere('Mobile2', $mobile)
            ->with('hole')
            ->get();

        if ($owners->isEmpty()) {
            return response('ok', 200);
        }

        // انتخاب تصادفی یک ایستگاه
        $owner = $owners->random();

        if (!$owner->hole) {
            return response('ok', 200);
        }

        $hole = $owner->hole;

        $text='';
        $pieces = Piece::query()
            ->where('owner_id', $owner['id'])
            ->where('hole_id',$hole->id)
            ->with('hole')->get();
        if (isset($pieces)) {
//            $text  = "ایستگاه {$hole->Name}\n";
            foreach ($pieces as $key => $piece){
                if ($key==3)
                    break;
                $name = $piece->Name;
                $title = $piece->level['title'] ?? 'مرحله یافت نشد!';

                $text = "باغ ";
                $text .= $name;
                $text .= " از چاه ";
                $text .= $piece->hole['Name'];
                $text .= " در مرحله رشد ";
                $text .= $title;
                $text .= "\n";

            }
            $text .= "میباشد. ";

            $identifier = __METHOD__ . 'piecesms'. $mobile . '@' ;
            if (!Cache::has($identifier)) {
                Cache::put($identifier, true, now()->addSeconds(600)); // تا ۶۰۰ ثانیه قفل
                sendSMS($mobile, $text);
            }

        }
        return response($text, 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');

    }


}
