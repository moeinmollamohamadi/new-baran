<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\SendConfig;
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
class PhoneSms extends Controller
{
    const APIKEY = 'bs5a57ih@niTTu3@vyi4cr@uuiiuisj@fnrtsi@2323';

    public function validateAPIKey()
    {
        if (request('key', '') !== self::APIKEY) abort(403, 'Wrong Api Key');

    }
    public function WeatherNow(Request $request)
    {
        $this->validateAPIKey();
        $validatedPhone = Mobile::refactor($request['mobile']);
        if (!$validatedPhone) {
            return response()->json([
                'success' => false,
                'message' => 'شماره تماس یافت نشد.',
            ], 404);
        }

        $owner = Owner::query()->where('Mobile1', $validatedPhone)
            ->orWhere('Mobile2', $validatedPhone)
            ->inRandomOrder()
            ->first();
        if (!isset($owner)) {
            $responseText='کشاورزی با این شماره یافت نشد.';
            sendSMS([$validatedPhone], $responseText);
            return response()->json([
                'success' => false,
                'message' => 'کشاورزی با این شماره یافت نشد.',
            ], 404);
        }
        $hole=$owner->hole;
        if (isset($hole)){

            $temp = round($hole->LastTemp, 2);
            $rotoobat = round($hole->LastRotobat, 2);
            $wind = round($hole->LastWindSpeed, 2);
            $hname = $hole->Name;
            $district = $hole->District;
            $verta = Verta::parse($hole->getLastTempDateTimeText());;
            $dateupdate=$verta->format('Y/m/d');
            $timeupdate=$verta->format('H:i');

            $last_pressure = $hole->GetLastPressureValue();
            $last_light = $hole->GetLastLightValue();
            $last_wind_degrees = $hole->GetLastWindDegreesValue();
            $sum_rain = \App\Repository\TempRepository::GetSumRain($hole->id);
            $sum_rain_today = \App\Repository\TempRepository::GetSumRainToday($hole->id);

            $responseText = "طبق آخرین اطلاعات دریافتی از ایستگاه  $hname واقع در $district در تاریخ $dateupdate ساعت $timeupdate";
            $responseText .= "\n";
            $responseText .=" دمای هوا، $temp ";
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
            $responseText .=" سرعت باد، $wind ";
            $responseText .= "\n";
            if ($last_wind_degrees){
                $responseText .="و جهت باد $last_wind_degrees  ";
                $responseText .= "\n";
            }
            $responseText .="  مجموع بارش امروز، $sum_rain_today ";
            $responseText .= "\n";
            $responseText .=" همچنین مجموع بارندگی از مهرماه برای این ایستگاه $sum_rain  ";
            $responseText .= "\n";
            $responseText .="گزارش شده است.";

            }else{
                $responseText = "باعرض پوزش ایستگاه مورد نظر یافت نشد.";

            }

        // بررسی وجود اطلاعات کشاورز
        if (!isset($responseText)) {
            $responseText='کشاورزی با این شماره یافت نشد.';
        }

        sendSMS([$validatedPhone], $responseText);

            // برگرداندن اطلاعات کشاورز
            return response()->json([
                'success' => true,
                'data' => $responseText,
            ]);
        }

    public function pumpControl(Request $request)
    {
        $this->validateAPIKey();
        $validatedPhone = Mobile::refactor($request['mobile']);
        if (!$validatedPhone) {
                    return response()->json([
                        'success' => false,
                        'message' => 'شماره تماس یافت نشد.',
                    ], 404);
                }

        $owner = Owner::query()->where('Mobile1', $validatedPhone)
            ->orWhere('Mobile2', $validatedPhone)
            ->inRandomOrder()
            ->first();
        if (!isset($owner)) {
            $responseText='کشاورزی با این شماره یافت نشد.';
            sendSMS([$validatedPhone], $responseText);
            return response()->json([
                'success' => false,
                'message' => 'کشاورزی با این شماره یافت نشد.',
            ], 404);
        }
        $hole=$owner->hole;
        if (!isset($hole)) {
            $responseText='ایستگاهی برای این کشاورز یافت نشد.';
            sendSMS([$validatedPhone], $responseText);
            return response()->json([
                'success' => false,
                'message' => 'ایستگاهی برای این کشاورز یافت نشد.',
            ], 404);
        }

        if (isset($hole)){
            $district = $hole->District;
            $hname=$hole->Name;

            $control_pump=DevicesControlPump::query()->where("hole_id", $hole->id)->first();
            if (isset($control_pump)){
                $last_date_control_pump=$control_pump->GetLastStatus();
                $acStatus = $last_date_control_pump->power ? 'وصل' : 'قطع';
                $pumpStatus = $last_date_control_pump->status ? 'روشن' : 'خاموش';
                $date = verta($last_date_control_pump->updated_at)->format('Y/m/d');
                $time = verta($last_date_control_pump->updated_at)->format('H:i');
                $responseText = "طبق آخرین اطلاعات ارسالی از کنترل پمپ ایستگاه ";
                $responseText .=$hname;
                $responseText .=" در تاریخ $date ساعت $time موتور پمپ  $pumpStatus و برق چاه $acStatus میباشد .";

            }else{
                $responseText = "برای ایستگاه $hole->Name واقع در $district هیچ کنترل پمپی ثبت نشده است. ";

            }

            }else{
                $responseText = "باعرض پوزش ایستگاه مورد نظر یافت نشد.";

            }

        // بررسی وجود اطلاعات کشاورز
        if (!isset($responseText)) {
            $responseText='کشاورزی با این شماره یافت نشد.';
        }
        sendSMS([$validatedPhone], $responseText);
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
        $owner = Owner::query()->where('Mobile1', $validatedPhone)->orWhere('Mobile2', $validatedPhone)
            ->inRandomOrder()
            ->first();
        if (!isset($owner)) {
            $responseText='کشاورزی با این شماره یافت نشد.';
            sendSMS([$validatedPhone], $responseText);
            return response()->json([
                'success' => false,
                'message' => 'کشاورزی با این شماره یافت نشد.',
            ], 404);
        }
        $hole=$owner->hole;
        if (!isset($hole)) {
            $responseText='ایستگاهی برای این کشاورز یافت نشد.';
            sendSMS([$validatedPhone], $responseText);
            return response()->json([
                'success' => false,
                'message' => 'ایستگاهی برای این کشاورز یافت نشد.',
            ], 404);
        }

        if ($validatedPhone&&$hole) {
                $now = now();
                $pumpStatus = ($hole->PumpStatus == true ? 'روشن' : 'خاموش');

                if (isset($owner)){
                    $personal=$owner->toArray();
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
            $responseText='کشاورزی با این شماره یافت نشد.';
        }
        sendSMS([$validatedPhone], $responseText);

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
        if (!$validatedPhone) {
            return response()->json([
                'success' => false,
                'message' => 'شماره تماس یافت نشد.',
            ], 404);
        }
        $owner = Owner::query()->where('Mobile1', $validatedPhone)->orWhere('Mobile2', $validatedPhone)
            ->inRandomOrder()
            ->first();

        if (!isset($owner)) {
            $responseText='کشاورزی با این شماره یافت نشد.';
            sendSMS([$validatedPhone], $responseText);
            return response()->json([
                'success' => false,
                'message' => 'کشاورزی با این شماره یافت نشد.',
            ], 404);
        }
        $hole=$owner->hole;
        if (!isset($hole)) {
            $responseText='ایستگاهی برای این کشاورز یافت نشد.';
            sendSMS([$validatedPhone], $responseText);
            return response()->json([
                'success' => false,
                'message' => 'ایستگاهی برای این کشاورز یافت نشد.',
            ], 404);
        }

        if ($validatedPhone&&$hole) {

            $responseText='کشاورز ایستگاه ';
            $responseText.=$hole->Name;
            if ($validatedPhone){

                if (isset($owner)){
                    foreach (Piece::query()->where('owner_id', $owner->id)->where('hole_id', $hole->id)->get() as $piece) {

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
                $responseText = 'شماره تلفن وارد شده نادرست است.';
            }

        }else{
            $responseText = "باعرض پوزش اطلاعات ارسال شده نادرست است.";
        }

        // بررسی وجود اطلاعات کشاورز
        if (!isset($responseText)) {
            $responseText='کشاورزی با این شماره یافت نشد.';
        }

        sendSMS([$validatedPhone], $responseText);
        // برگرداندن اطلاعات کشاورز
        return response()->json([
            'success' => true,
            'data' => $responseText,
        ]);
    }

}
