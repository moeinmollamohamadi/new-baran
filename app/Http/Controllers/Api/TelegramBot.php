<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DevicesControlPump;
use App\Models\Hole;
use App\Models\HoleTemp;
use App\Models\Owner;
use App\Models\Piece;
use App\Repository\TempRepository;
use Carbon\Carbon;
use Hekmatinasser\Verta\Verta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Kavoshgaran\Validators\Mobile;
class TelegramBot extends Controller
{
    const APIKEY = 'bs5aih@niu3@vyi4cr@iiuisj@fnrtsi@2323';

    public function validateAPIKey()
    {
        if (request('key', '') !== self::APIKEY) abort(403, 'Wrong Api Key');
    }

    public function getFarmerByPhone(Request $request)
    {

        $this->validateAPIKey();
        // اعتبارسنجی شماره موبایل

        $validatedPhone = Mobile::refactor($request['phone']);


        // جستجوی کشاورز در پایگاه داده
        $owners = Owner::query()
            ->where('Mobile1', $validatedPhone)
            ->orWhere('Mobile2', $validatedPhone)
            ->with(['hole'])
            ->get();


        // بررسی وجود اطلاعات کشاورز
        if ($owners->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'کشاورزی با این شماره یافت نشد.',
            ], 404);
        }

        // برگرداندن اطلاعات کشاورز
        return response()->json([
            'success' => true,
            'data' => $owners,
        ]);
    }

    public function getHole(Request $request)
    {
        $this->validateAPIKey();
        // جستجوی چاه در پایگاه داده
        $hole = Hole::query()->find($request['hole_id']);


        // بررسی وجود اطلاعات کشاورز
        if (!isset($hole)) {
            return response()->json([
                'success' => false,
                'message' => 'کشاورزی با این شماره یافت نشد.',
            ], 404);
        }

        // برگرداندن اطلاعات کشاورز
        return response()->json([
            'success' => true,
            'data' => $hole,
        ]);
    }

    public function WeatherNext(Request $request)
    {
        $this->validateAPIKey();
        $hole = Hole::query()->find($request['hole_id']);
        if (isset($hole)) {
            // جستجوی چاه در پایگاه داده
            $now = now()->toDateTimeImmutable();

            $daily = $hole->ForecastDaily_weatherApi($now);
            $tomorrow = $daily ? $daily[1] : null;


            $windSpeed = round($tomorrow['wind_speed'] ?? 0, 1);

            $temperatureLow = round($tomorrow['min_temp'] ?? 0, 1);

            $rain = isset($forecast['rain_chance']) ? (int)($forecast['rain_chance']) : 0;
            $hname = $hole->Name;
            $district = $hole->District;

            $responseText = " فردا در ایستگاه $hname واقع در $district حداکثر سرعت باد $windSpeed  کیلومتر بر ساعت ،";
            $responseText .= " حداقل دما {$temperatureLow} درجه سانتیگراد و ";
            $responseText .= "احتمال بارندگی $rain % پیشبینی شده است. ";

        } else {
            $responseText = 'باعرض پوزش ایستگاه شما یافت نشد.';
        }

        // بررسی وجود اطلاعات کشاورز
        if (!isset($responseText)) {
            return response()->json([
                'success' => false,
                'message' => 'کشاورزی با این شماره یافت نشد.',
            ], 404);
        }

        // برگرداندن اطلاعات کشاورز
        return response()->json([
            'success' => true,
            'data' => $responseText,
        ]);
    }

    public function WeatherLast(Request $request)
    {
        $this->validateAPIKey();
        $validatedPhone = Mobile::refactor($request['mobile']);

        if ($validatedPhone&&$request['hole_id']) {
            $sumHourHigh = round(TempRepository::sumHighTempEmsalInHours($request['hole_id']) / 60, 2);
            $sumHour0_7 = round(TempRepository::sumSefrTaHaftTempInHours($request['hole_id']) / 60, 2);
            $sumHourLow = round(TempRepository::sumZirSefrTempInHours($request['hole_id']) / 60, 2);

            $responseText = "";

            $owner = Owner::query()
                ->where('Mobile1', $validatedPhone)
                ->orWhere('Mobile2', $validatedPhone)
                ->where('hid', $request['hole_id'])
                ->first();

            if (isset($owner)) {

                $pieces=Piece::query()->where('owner_id', $owner->id)
                    ->where('hole_id', $request['hole_id'])->get();
                foreach ( $pieces as $piece) {
                    $product = $piece->product;
                    $name = $product->Name;
                    $percentHigh = intval(($sumHourHigh / $product->coolNeed) * 100);
                    $percentZire0 = intval(($sumHour0_7 / $product->coolNeed) * 100);
                    $percentLow = intval(($sumHourLow / $product->coolNeed) * 100);


                    $responseText .='باغ '.$piece->Name. "\n";
                    $responseText .= "مجموع نیاز گرمای $sumHourHigh  ساعت برای محصول $name   $percentHigh%   تامین شده است. ";
                    $responseText .= " مجموع سرمای زیر صفر $sumHourLow  ساعت و برای محصول $name   $percentLow%   تامین شده است. ";
                    $responseText .= " مجموع نیاز سرمایی $sumHour0_7 ساعت و برای محصول $name   $percentZire0%   تامین شده است.   ";
                    $responseText.= "\n";
//                    $responseText = str_replace("\n", '', $responseText);
                }

            } else {
                $responseText = "باعرض پوزش کشاورزی با این مشخصات یافت نشد.";

            }
        }else{
                $responseText = "باعرض پوزش اطلاعات ارسال شده نادرست است.";
            }

            // بررسی وجود اطلاعات کشاورز
            if (!isset($responseText)) {
                return response()->json([
                    'success' => false,
                    'message' => 'کشاورزی با این شماره یافت نشد.',
                ], 404);
            }

            // برگرداندن اطلاعات کشاورز
            return response()->json([
                'success' => true,
                'data' => $responseText,
            ]);
        }

    public function WeatherNow(Request $request)
    {
        $this->validateAPIKey();
        $hole = Hole::query()->find($request['hole_id']);

        if (isset($hole)){

            $temp = round($hole->LastTemp, 2);
            $rotoobat = round($hole->LastRotobat, 2);
            $wind = round($hole->LastWindSpeed, 2);
            $hname = $hole->Name;
            $district = $hole->District;
            $verta = Verta::parse($hole->getLastTempDateTimeText());
            $dateupdate=$verta->format('Y/m/d');
            $timeupdate=$verta->format('H:i');

            $last_pressure = $hole->GetLastPressureValue();
            $last_light = $hole->GetLastLightValue();
            $last_wind_degrees = $hole->GetLastWindDegreesValue();
            $sum_rain = \App\Repository\TempRepository::GetSumRain($hole->id);
            $sum_rain_today = \App\Repository\TempRepository::GetSumRainToday($hole->id);

            $responseText = "طبق آخرین اطلاعات دریافتی از ایستگاه  $hname واقع در $district در تاریخ $dateupdate ساعت $timeupdate";
            $responseText .= "\n";
            $responseText .=" دمای هوا، $temp درجه سانتیگراد ";
            $responseText .= "\n";
            $responseText .="  رطوبت هوا، $rotoobat % ";
            $responseText .= "\n";
            if ($last_light){
                $responseText .="  شدت نور، $last_light  ";
                $responseText .= "\n";
            }
            if ($last_pressure){
                $responseText .="  فشارهوا، $last_pressure  ";
                $responseText .= "\n";
            }
            $responseText .=" سرعت باد، $wind کیلومتر بر ساعت ";
            $responseText .= "\n";
            if ($last_wind_degrees){
                $responseText .="و جهت باد $last_wind_degrees  ";
                $responseText .= "\n";
            }
            $responseText .="  مجموع بارش امروز، $sum_rain_today میلی متر  ";
            $responseText .= "\n";
            $responseText .=" همچنین مجموع بارندگی از مهرماه برای این ایستگاه $sum_rain میلی متر  ";
            $responseText .= "\n";
            $responseText .="گزارش شده است.";

            }else{
                $responseText = "باعرض پوزش ایستگاه مورد نظر یافت نشد.";

            }

            // بررسی وجود اطلاعات کشاورز
            if (!isset($responseText)) {
                return response()->json([
                    'success' => false,
                    'message' => 'کشاورزی با این شماره یافت نشد.',
                ], 404);
            }

            // برگرداندن اطلاعات کشاورز
            return response()->json([
                'success' => true,
                'data' => $responseText,
            ]);
        }

    public function pumpControl(Request $request)
    {
        $this->validateAPIKey();
        $hole = Hole::query()->find($request['hole_id']);

        if (isset($hole)){
            $district = $hole->District;

            $control_pump=DevicesControlPump::query()->where("hole_id", $hole->id)->first();
            if (isset($control_pump)){
                $last_date_control_pump=$control_pump->GetLastStatus();
                $acStatus = $last_date_control_pump->power ? 'وصل' : 'قطع';
                $pumpStatus = $last_date_control_pump->status ? 'روشن' : 'خاموش';
                $date = verta($last_date_control_pump->updated_at)->format('Y/m/d');
                $time = verta($last_date_control_pump->updated_at)->format('H:i');
                $responseText = "طبق آخرین اطلاعات ارسالی از کنترل پمپ ایستگاه در تاریخ $date ساعت $time موتور پمپ  $pumpStatus و برق چاه $acStatus میباشد .";

            }else{
                $responseText = "برای ایستگاه $hole->Name واقع در $district هیچ کنترل پمپی ثبت نشده است. ";

            }

            }else{
                $responseText = "باعرض پوزش ایستگاه مورد نظر یافت نشد.";

            }

            // بررسی وجود اطلاعات کشاورز
            if (!isset($responseText)) {
                return response()->json([
                    'success' => false,
                    'message' => 'کشاورزی با این شماره یافت نشد.',
                ], 404);
            }

            // برگرداندن اطلاعات کشاورز
            return response()->json([
                'success' => true,
                'data' => $responseText,
            ]);
        }

    public function Irrigation(Request $request)
    {
        $this->validateAPIKey();
        $validatedPhone = Mobile::refactor($request['mobile']);

        if ($validatedPhone&&$request['hole_id']) {
            $hole = Hole::query()->find($request['hole_id']);
                $now = now();
                $pumpStatus = ($hole->PumpStatus == true ? 'روشن' : 'خاموش');
                $personal = Owner::query()
                    ->where('Mobile1', $validatedPhone)
                    ->orWhere('Mobile2', $validatedPhone)
                    ->first();

                if (isset($personal)){
                    $personal=$personal->toArray();
                    $dtb = new Carbon($personal['DateAbGhabli']);
                    $dateAbNext = new Carbon($personal['DateAbBadi']);

                    $dateDiffLastAb = intval($now->diffInMinutes($dtb) / 1440);
                    $dateDiffNextAb = intval($now->diffInMinutes($dateAbNext) / 1440);
                    $dateJalaliNextAb = \verta($personal['DateAbBadi'])->formatJalaliDate();
                    $timeJalaliNextAb = explode(' ', $personal['DateAbBadi'])[1];
                    $responseText = " هم اَکنون موتور پمپ $pumpStatus است و $dateDiffLastAb   روز از اخرین آبیاری شما گذشته و $dateDiffNextAb   روز مانده به آبیاری بعدی، نوبت آبیاری شما  در تاریخ  $dateJalaliNextAb در ساعَتِ $timeJalaliNextAb است";

                }else{
                    $responseText = 'کشاورز یافت نشد.';

                }


        }else{
            $responseText = "باعرض پوزش اطلاعات ارسال شده نادرست است.";
        }

        // بررسی وجود اطلاعات کشاورز
        if (!isset($responseText)) {
            return response()->json([
                'success' => false,
                'message' => 'کشاورزی با این شماره یافت نشد.',
            ], 404);
        }

        // برگرداندن اطلاعات کشاورز
        return response()->json([
            'success' => true,
            'data' => $responseText,
        ]);
    }
    public function Garden(Request $request)
    {
        $this->validateAPIKey();
        $validatedPhone = Mobile::refactor($request['mobile']);

        if ($validatedPhone&&$request['hole_id']) {

            $responseText=null;
            if ($validatedPhone){
                $hole = Hole::query()->find($request['hole_id']);
                $owner = Owner::query()
                    ->where('Mobile1', $validatedPhone)
                    ->orWhere('Mobile2', $validatedPhone)
                    ->where('hid', $hole->id)
                    ->first();


                if (isset($owner)){
                    foreach (Piece::query()->where('owner_id', $owner->id)->where('hole_id', $request['hole_id'])->get() as $piece) {

                        $name = $piece->Name;
                        $title = $piece->level['title'] ?? 'مرحله یافت نشد!';

                        $responseText .= " باغ $name  در مرحله رشد $title , ";
                        $responseText .= "\n";
                    }
                    $responseText.=' میباشند. ';

                }else {
                    $responseText = 'کشاورز یافت نشد.';
                }

            }else
            {
                $responseText = 'شماره تلفن وارد شده نادرست است. لطفاً شماره تلفن خود را به‌درستی وارد کنید یا از دکمه "ارسال شماره تماس" استفاده کنید.';
            }

        }else{
            $responseText = "باعرض پوزش اطلاعات ارسال شده نادرست است.";
        }

        // بررسی وجود اطلاعات کشاورز
        if (!isset($responseText)) {
            return response()->json([
                'success' => false,
                'message' => 'کشاورزی با این شماره یافت نشد.',
            ], 404);
        }

        // برگرداندن اطلاعات کشاورز
        return response()->json([
            'success' => true,
            'data' => $responseText,
        ]);
    }

}
