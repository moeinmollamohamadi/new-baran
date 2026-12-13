<?php


namespace Kavoshgaran\Services;

use App\Models\Config;
use App\Models\DevicesControlPump;
use App\Models\User;
use Hekmatinasser\Verta\Verta;
use Illuminate\Support\Facades\Log;
use Kavoshgaran\Notification\NotificationMaker;

class NotificationService
{
    public static function ShiftDateAb($user_id, $hole_name,$dateold,$newdate,)
    {
        $txt = "نوبت آبیاری ایستگاه";
        $txt .=" {$hole_name}";
        $txt .= "از";
        $txt .="\n";
        $txt .="{$dateold}";
        $txt .="\n";
        $txt .='به';
        $txt .="\n";
        $txt .="{$newdate}";
        $txt .="\n";
        $txt .='تغییر یافت.';

        NotificationMaker::make($user_id, 2005, $txt)->register();
    }
    public static function pumpOnEvent($user_id, $hole_name,$time_off)
    {
        $date=Verta::now()->format('Y/m/d');
        $time=Verta::now()->format('H:i');
        $txt = "پمپ ";
        $txt .=" {$hole_name} ";
        $txt .=' پس از';
        $txt .=" {$time_off} ";
        $txt .=' خاموشی ';
        $txt .="{$date}";
        $txt .='ساعت';
        $txt .="{$time}";
        $txt .='روشن شد.';

        NotificationMaker::make($user_id, 1001, $txt)->register();
    }

    public static function pumpOffEvent($user_id, $hole_name)
    {
        $date=Verta::now()->format('Y/m/d');
        $time=Verta::now()->format('H:i');
        $txt = "پمپ ایستگاه ";
        $txt .=" {$hole_name} ";
        $txt .=' در تاریخ';
        $txt .="{$date}";
        $txt .='ساعت';
        $txt .="{$time}";
        $txt .='خاموش شد';



        NotificationMaker::make($user_id, 1008, $txt)->register();
    }

    public static function maxWindSpeedEvent($user_id, $hole_id, $hole_name, $speed)
    {

        $txt = "سرعت باد چاه  {$hole_name}، {$speed} (م/ث) می باشد";

        $notification = NotificationMaker::make($user_id, 1003, $txt);
        $notification->register();
    }
    public static function WindChangeDirectionEvent($user_id, $hole_id, $hole_name,$delay)
    {

        $txt = "ساعت {$delay}  جهت باد ایستگاه {$hole_name} 180 درجه تغییر کرده است";

        $notification = NotificationMaker::make($user_id, 1022, $txt);
        $notification->register();
    }

    public static function acPumpOffEvent($user_id, $hole_name,$delay)
    {

        $txt = " درساعت ";
        $txt .="{$delay}";
        $txt .= " برق در محدوده چاه ";
        $txt .=" {$hole_name} ";
        $txt .='قطع شد.';

        NotificationMaker::make($user_id, 1002, $txt)->register();
    }
    public static function acPumpOnEvent($user_id, $hole_name,$delay)
    {
        $txt = " درساعت ";
        $txt .="{$delay}";
        $txt .= " برق در محدوده چاه ";
        $txt .=" {$hole_name} ";
        $txt .='وصل شد.';

        NotificationMaker::make($user_id, 1006, $txt)->register();
    }

    public static function acOffEvent($user_id, $hole_name, $delay)
    {
        $txt = " درساعت ";
        $txt .="{$delay}";
        $txt .= " برق در محدوده ایستگاه ";
        $txt .=" {$hole_name} ";
        $txt .='قطع شد.';

        NotificationMaker::make($user_id, 1044, $txt)->register();
    }
    public static function acOnEvent($user_id, $hole_name, $delay)
    {
        $txt = " درساعت ";
        $txt .="{$delay}";
        $txt .= " برق در محدوده ایستگاه ";
        $txt .=" {$hole_name} ";
        $txt .='وصل شد.';

        NotificationMaker::make($user_id, 1055, $txt)->register();
    }

    public static function repairOffEvent($user_id, $hole_name, $delay)
    {
        $txt = "تعمیرات موتور چاه {$hole_name}باتاخیر {$delay}به پایان رسید.";

        NotificationMaker::make($user_id, 1019, $txt)->register();
    }


    public static function repairOnEvent($user_id, $hole_name)
    {
        $text = "تعمیرات موتور چاه {$hole_name} آغاز شد.";

        NotificationMaker::make($user_id, 1018, $text)->register();
    }

    public static function acPumpSwingEvent($user_id, $hole_name, $delay)
    {
        $txt = " درساعت ";
        $txt .="{$delay}";
        $txt .= " کارکرد موتورپمپ چاه غیرعادی است لطفا برق چاه ";
        $txt .=" {$hole_name} ";
        $txt .='را بررسی نمایید.';
//        $txt = "هم اکنون برق شهری در محدوده چاه {$hole_name} درچار نوسان شد.";

        NotificationMaker::make($user_id, 1010, $txt)->register();
    }

    public static function unauthorizedEntryEvent($user_id, $hole_name)
    {
        $text = "ورود غیرمجاز به چاه {$hole_name} مشاهده گردید.";

        NotificationMaker::make($user_id, 1020, $text)->register();
    }

    public static function lowWaterLevelEvent($user_id, $hole_name)
    {
        $text = "سطح آب چاه {$hole_name} کاهش یافته است.";

        NotificationMaker::make($user_id, 1021, $text)->register();
    }

    public static function maxTempEvent($user_id, $hole_name)
    {
        $txt = "دمای هوا در محدوده چاه {$hole_name} به حداکثر خود رسیده است.";

        NotificationMaker::make($user_id, 1004, $txt)->register();
    }

    public static function minSoilHumidityEvent($user_id, $piece_name,$delay,$rotobat)
    {
        $txt = "ساعت {$delay} 
        رطوبت خاک 
        باغ {$piece_name} 
        {$rotobat}
        %
        است";


        NotificationMaker::make($user_id, 1016, $txt)->register();
    }
    public static function UnderZeroTempSoil($user_id, $piece_name,$delay,$temp)
    {
        $txt = "ساعت {$delay} دما 
        باغ {$piece_name}
         {$temp}
         درجه
          است";

        NotificationMaker::make($user_id, 1015, $txt)->register();
    }
    public static function LowWaterLevel($user_id, $name,$delay)
    {
        $txt = "ساعت {$delay} استخر {$name} خالی شد";

        NotificationMaker::make($user_id, 1026, $txt)->register();
    }
    public static function FullWaterLevel($user_id, $name,$delay)
    {
        $txt = "ساعت {$delay} استخر {$name} پر شد";

        NotificationMaker::make($user_id, 1025, $txt)->register();
    }

    public static function underZeroTempEvent($user_id, $hole_name)
    {
        $txt = "دمای هوا در محدوده چاه {$hole_name} به زیر صفر رسیده است.";

        NotificationMaker::make($user_id, 1005, $txt)->register();
    }

    public static function between0and7TempEvent($user_id, $hole_name, $temp)
    {
        $txt = "دمای هوا ایستگاه {$hole_name} به {$temp} رسیده است.";

        NotificationMaker::make($user_id, 1007, $txt)->register();
    }

    public static function maxRotobatEvent($user_id, $hole_name, $rotobat)
    {
        $txt = "رطوبت هوا چاه {$hole_name} به {$rotobat} رسیده است.";

        NotificationMaker::make($user_id, 1011, $txt)->register();
    }

    public static function maxPressureEvent($user_id, $hole_name, $pressure)
    {
        $txt = "فشار هوا چاه {$hole_name} به {$pressure} رسیده است.";

        NotificationMaker::make($user_id, 1012, $txt)->register();
    }

    public static function maxLightEvent($user_id, $hole_name, $light)
    {
        $txt = "شدت نور چاه {$hole_name} به {$light} رسیده است.";

        NotificationMaker::make($user_id, 1013, $txt)->register();
    }

    public static function maxRadiationEvent($user_id, $hole_name, $tashasho)
    {
        $txt = "تششعات چاه {$hole_name} به {$tashasho} رسیده است.";

        NotificationMaker::make($user_id, 1014, $txt)->register();
    }

    public static function minSimCreditEvent($user_id, $hole_id, $hole_name, $remain)
    {
        $txt = "از شارژ سیم کارت دیتالاگر چاه {$hole_name} تنها {$remain} ریال باقی مانده است.";

        NotificationMaker::make($user_id, 1009, $txt)->register();
    }

    public static function minBatteryChargeEvent($user_id, $hole_id, $hole_name)
    {
        $txt = " شارژ باتری دیتالاگر چاه {$hole_name} به حداقل رسیده است و به زودی دستگاه خاموش میشود.";

        NotificationMaker::make($user_id, 1017, $txt)->register();
    }

    public static function minBatteryChargeEventPmp($user_id, $hole_name,$delay)
    {
        $txt = "ساعت ";
        $txt .="{$delay}";
        $txt .= " برق ایستگاه ";
        $txt .=" {$hole_name} ";
        $txt .= " قطع شده است.(ارائه خدمات تا 5 ساعت)";

        NotificationMaker::make($user_id, 1040, $txt)->register();
    }

    public static function rainBeginEvent($user_id, $hole_id, $hole_name, $started_at): void
    {
        $txt = "بارش باران در ایستگاه {$hole_name}";
        $txt .=' شروع شد. ';
        $txt .= "\n" . "زمان: {$started_at}";
//        $txt .= "\n" . "شماره چاه: {$hole_id}";

        NotificationMaker::make($user_id, 1023, $txt)->register();
    }

    public static function rainEndEvent($user_id, $hole_id, $hole_name, $period, $mm): void
    {
        $txt = " بارش باران در ایستگاه {$hole_name}";
        $txt .= " پایان یافت. ";
        $txt .= "\n" . "مدت (د): {$period}";
        $txt .= "\n" . "مقدار (م م): {$mm}";
//        $txt .= "\n" . "شماره چاه: {$hole_id}";

        NotificationMaker::make($user_id, 1024, $txt)->register();
    }

    public static function informAdminAboutNewOwner($owner, $hole)
    {
        $text = "ثبت نام کشاورز:\n";

        $text .= 'نام: ' . $owner->full_name . "\n";
        $text .= 'چاه: ' . $hole->Name . "\n";

        $text .= verta()->formatJalaliDatetime();

        $adminNumber = Config::query()->where('key', 'Device_Admin_Number')->first()['value'];

        NotificationMaker::make(User::getOrCreateUserRecord($adminNumber), 2070, $text)->register();
    }

    public static function informAdminAboutNewAgent($agent)
    {
        $text = "ثبت نام متصدی:\n";

        $text .= 'نام: ' . $agent->full_name . "\n";

        $text .= verta()->formatJalaliDatetime();

        $adminNumber = Config::query()->where('key', 'Device_Admin_Number')->first()['value'];

        NotificationMaker::make(User::getOrCreateUserRecord($adminNumber), 2073, $text)->register();
    }

    public static function informAdminAboutNewAgricul($agent)
    {
        $text = "ثبت نام کارشناس:\n";

        $text .= 'نام: ' . $agent->full_name . "\n";

        $text .= verta()->formatJalaliDatetime();

        $adminNumber = Config::query()->where('key', 'Device_Admin_Number')->first()['value'];

        NotificationMaker::make(User::getOrCreateUserRecord($adminNumber), 2072, $text)->register();
    }

    public static function informAdminAboutNewApi($api)
    {
        $text = "ثبت نام همکار:\n";

        $text .= 'نام: ' . $api->name . "\n";

        $text .= verta()->formatJalaliDatetime();

        $adminNumber = Config::query()->where('key', 'Device_Admin_Number')->first()['value'];

        NotificationMaker::make(User::getOrCreateUserRecord($adminNumber), 2071, $text)->register();
    }

    public static function welcomeNewUser($user)
    {
        $text = 'با عرضِ سلام و ادب، ' . $user->full_name . ' بزرگوار عضویتِ شما را در سامانه باران تبریک میگوییم';

        NotificationMaker::make($user->id, 2060, $text)->register();
    }

    public static function loginInfo($user)
    {
        $text = 'سلام ' . $user->full_name . ' عضویت شما را در سامانه باران تبریک میگوییم'
            . "\r\n" . 'نام کاربری:' . $user->mobile
            . "\r\n" .
            "ورود به سامانه از طریق آدرس"
            . "\r\n" .
            "http://baran.kavoshgaran.org"
            . "\r\n" ;
//            "دانلود آخرین نسخه اندورید:"
//            . "\r\n" . "http://www.kavoshgaran.org/cdn/latest.apk";

        NotificationMaker::make($user->id, 2061, $text)->register();
    }
}
