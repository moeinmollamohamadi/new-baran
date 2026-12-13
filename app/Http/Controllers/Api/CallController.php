<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DevicesControlPump;
use App\Models\Hole;
use App\Models\Owner;
use App\Models\Piece;
use App\Repository\TempRepository;
use Carbon\Carbon;
use Exception;
use Hekmatinasser\Verta\Verta;
use Illuminate\Http\Request;
use Kavoshgaran\Services\WaterNeedRepository;
use Kavoshgaran\Validators\Mobile;

class CallController extends Controller
{

    protected $owner;
    protected $holes;
    protected $guest;

    public function __construct(Request $request)
    {

        $this->middleware('voip');

        $this->holes = [];
        $this->guest = false;

        $phoneNumber = Mobile::refactor($request->PhoneNumber);

        $owners = Owner::query()->where('Mobile1', $phoneNumber)->orWhere('Mobile2', $phoneNumber)->get();

        if ($owners->count() == 0) {
            $this->guest = true;
            $owners = Owner::query()->limit(1)->where('hid', '2125')->get();
        }


        foreach ($owners as $owner) {
            if (count($this->holes) >= 10) {
                break;
            }
            $this->holes[] = $owner->hole;
        }


        $this->owner = $owners[0];
    }

    public function index()
    {
        return response()->json($this->guest ? $this->guestIndex() : $this->stationsNode());
//        return response()->json($this->guest ? $this->guestIndex() : $this->ownerIndex());
    }

    public function ownerIndex()
    {
        $text = <<<TXT
                با سلام.
                شما با شرکت کاوشگران آب و پایش گران هوا تماس گرفته اید.
                برای ارتباط با
                
                ایستگاه هوشمند عدد 1
                کارشناس فروش  ایستگاه هوشمند عدد 2
                مشاور آبشناسی عدد 3
                آموزش عدد 4
                پشتیبانی فنی ایستگاه عدد 5
                روابط عمومی عدد 6
                فکس عدد 7
                
                و
                
                اپراتور عدد 0
                           
                را شماره گیری نمایید.
                TXT;


        return $this->DynamicIvrNode($text, [
            $this->actionKey("1", $this->stationsNode()),
            $this->actionKey("2", $this->salesNode()),
            $this->actionKey("3", $this->hydrologyNode()),
            $this->actionKey("4", $this->trainingNode()),
            $this->actionKey("5", $this->technicalSupportNode()),
            $this->actionKey("6", $this->publicRelationsNode()),
            $this->actionKey("7", $this->faxNode()),
            $this->actionKey("0", $this->operatorNode()),
        ]);
    }

    public function guestIndex(): array
    {
        $options = "";
        $nextActions = [];

        foreach ($this->holes as $idx => $hole) {
            $key = $idx + 1;
            $options .= " " . "{$hole->Name} {$hole->District} عدد {$key}";
            $nextActions[] = $this->actionKey("$key", $this->showStationOptions($hole));
        }

        $text = <<<TXT
                برای شما هیچ ایستگاه هوشمندی ثبت نشده است
                برای دریافت اطلاعات هواشناسی ایستگاه
                $options
                را شماره گیری نمایید.
                TXT;


        return $this->DynamicIvrNode($text, $nextActions);
    }

    private function currentCondition(Hole $hole): array
    {

        $temp = round($hole->LastTemp, 2);
        $rotoobat = round($hole->LastRotobat, 2);
        $wind = round($hole->LastWindSpeed, 2);
        $hname = $hole->Name;
        $district = $hole->District;
         $verta = Verta::parse($hole->getLastTempDateTimeText());;
        $dateupdate=$verta->format('Y/m/d');
        $timeupdate=$verta->format('H:i');

        $text = "طبق آخرین اطلاعات دریافتی از ایستگاه  $hname واقع در $district در تاریخ $dateupdate ساعت $timeupdate دمای هوا $temp درجه سانتیگراد ، رطوبت هوا $rotoobat % و سرعت باد $wind کیلومتر بر ساعت گزارش شده است";

        return $this->DynamicIvrNode($text, null);
    }

    private function forecast(Hole $hole)
    {
        $now=now()->toDateTimeImmutable();
//        $current= $hole->ForecastCurrent_weatherApi($now);
//        $hourlyForecast=$hole->ForecastHourly_weatherApi($now);

        $daily=$hole->ForecastDaily_weatherApi($now);
        $tomorrow=$daily?$daily[1]:null;


        $windSpeed = round($tomorrow['wind_speed'] ?? 0, 1);

        $temperatureLow = round($tomorrow['min_temp'] ?? 0, 1);

        $temperatureLowTime = Carbon::createFromTimestamp($tomorrow['updated_at'] ?? time())->format('H:i');

        $rain = isset($forecast['rain_chance'])?(int)($forecast['rain_chance']):0;
        $hname = $hole->Name;
        $district = $hole->District;

        $text = " فردا در ایستگاه $hname واقع در $district حداکثر سرعت باد $windSpeed  کیلومتر بر ساعت ،";
        $text .= " حداقل دما {$temperatureLow} درجه سانتیگراد و ";
        $text .= "احتمال بارندگی $rain % پیشبینی شده است ";

        return $this->DynamicIvrNode($text, null);
    }

    public function stationsNode()
    {
        $options = "";
        $actions = [];
        $count=count($this->holes);

        foreach ($this->holes as $key => $hole) {
            $keyHandler = $key + 1;
            $options .= " " . "ایستگاه $hole->Name عدد {$keyHandler} ";
            $actions[] = $this->actionKey($keyHandler, $this->showStationOptions($hole));
        }

        $text = <<<Text
                برای شما 
                $count
                 
                 ایستگاه هوشمند
                ثبت شده است.
                لطفا برای انتخاب
                
                $options
                
                را بفشارید.
                Text;


        return $this->DynamicIvrNode($text, $actions);
    }

    public function showStationOptions(Hole $hole)
    {
        $text = <<<Text
            شما ایستگاه
            {$hole->Name}
            را انتخاب کرده اید.
            
            برای
            
            مدیریت هوشمند آبیاری عدد 1
            هواشناسی هوشمند کشاورزی عدد 2
            مدیریت هوشمند باغ عدد 3
            اطلاع از وضعیت موتور پمپ ایستگاه عدد 4
            
            و
            
            برای ارتباط با کارشناسان کشاورزی عدد 5
            
            را بفشارید.
            Text;

        return $this->DynamicIvrNode($text, [
            //
            $this->actionKey("1", $this->irrigationManagement($hole)),
            $this->actionKey("2", $this->agriculturalMeteorology($hole)),
            $this->actionKey("3", $this->pieceManagement($hole)),
            $this->actionKey("4", $this->pumpManagement($hole)),
            $this->actionKey("5", $this->communicationWithExperts($hole)),
        ]);
    }

    public function irrigationManagement(Hole $hole)
    {
        $now = now();

        $status_control_pump=null;
        $pumpStatus=' نامشخص ';
        $control_pump=DevicesControlPump::query()
            ->where("hole_id", $hole->id)
            ->first();
        if (isset($control_pump))
        $status_control_pump=$control_pump->GetLastStatus();

        if (isset($control_pump)&&isset($status_control_pump))
        $pumpStatus = ($status_control_pump->status == true ? 'روشن' : 'خاموش');

        $personal = Owner::query()->where('hid', $hole->id)->first()->toArray();

        $dtb = new Carbon($personal['DateAbGhabli']);
        $dateAbNext = new Carbon($personal['DateAbBadi']);

        $dateDiffLastAb = intval($now->diffInMinutes($dtb) / 1440);
        $dateDiffNextAb = intval($now->diffInMinutes($dateAbNext) / 1440);
        $dateJalaliNextAb = \verta($personal['DateAbBadi'])->formatJalaliDate();
        $timeJalaliNextAb = explode(' ', $personal['DateAbBadi'])[1];


        $text = " هم اَکنون موتور پمپ $pumpStatus است $dateDiffLastAb   روز از اخرین آبیاری شما گذشته و $dateDiffNextAb   روز مانده به آبیاری بعدی نوبت آبیاری شما  در تاریخ  $dateJalaliNextAb در ساعَتِ $timeJalaliNextAb است";

//        foreach (Piece::query()->where('owner_id', $personal['id'])->get() as $piece) {
//
//            $niazAbi = WaterNeedRepository::niazText($piece, date('Y-m-d'));
//
//            $text .= " , نیاز آبی  باغ $piece->Name $niazAbi می باشد ";
//        }

        return $this->DynamicIvrNode($text, null);

    }

    public function agriculturalMeteorology(Hole $hole)
    {
        $text = <<<Text
                برای
                
                گزارش گذشته جوی عدد 1
                گزارش حال جوی عدد 2
                
                و
                
                برای گزارش آینده جوی عدد 3
                
                را بفشارید.
                Text;

        return $this->DynamicIvrNode($text, [
            $this->actionKey("1", $this->sumConditions($hole)),
            $this->actionKey("2", $this->currentCondition($hole)),
            $this->actionKey("3", $this->forecast($hole)),
        ]);
    }

    public function sumConditions(Hole $hole)
    {

        $sumHourHigh = round(TempRepository::sumHighTempEmsalInHours($hole->id) / 60, 2);
        $sumHour0_7 = round(TempRepository::sumSefrTaHaftTempInHours($hole->id) / 60, 2);
        $sumHourLow = round(TempRepository::sumZirSefrTempInHours($hole->id) / 60, 2);

        $owner = $hole->owners()->first();
        $text = "";

        foreach (Piece::query()->where('owner_id', $owner->id)->get() as $piece) {
            $product = $piece->product;
            $name = $product->Name;
            $percentHigh = intval(($sumHourHigh / $product->coolNeed) * 100);
            $percentZire0 = intval(($sumHour0_7 / $product->coolNeed) * 100);
            $percentLow = intval(($sumHourLow / $product->coolNeed) * 100);

            $text .= "مجموع نیاز گرمای $sumHourHigh  ساعت برای محصول $name   $percentHigh%   تامین شده است ";
            $text .= " مجموع سرمای زیر صفر $sumHourLow  ساعت و برای محصول $name   $percentLow%   تامین شده است ";
            $text .= " مجموع نیاز سرمایی $sumHour0_7 ساعت و برای محصول $name   $percentZire0%   تامین شده است  گزارش شده است ";

            $text = str_replace(" ", '', $text);
        }

        return $this->DynamicIvrNode($text, null);
    }

    public function pieceManagement(Hole $hole)
    {

        $owner = Owner::query()->where('hid', $hole->id)->first();
        $text = "";

        foreach (Piece::query()->where('owner_id', $owner->id)->get() as $piece) {

            $name = $piece->Name;
            $title = $piece->level['title'] ?? 'مرحله یافت نشد!';

            $text .= " باغ $name  در مرحله رشد $title , ";


            /// todo : drops
//                    $text = "و آفت  x   x%  پیش بینی شده است" ;
        }
        $text .= " میباشند. ";

        return $this->DynamicIvrNode($text, null);
    }

    public function pumpManagement(Hole $hole)
    {
        $hname = $hole->Name;
        $district = $hole->District;

        $control_pump=DevicesControlPump::query()->where("hole_id", $hole->id)->first();
        if (isset($control_pump)){
            $last_date_control_pump=$control_pump->GetLastStatus();
            if (isset($last_date_control_pump)){
                $acStatus = $last_date_control_pump->power ? 'وصل' : 'قطع';
                $pumpStatus = $last_date_control_pump->status ? 'روشن' : 'خاموش';
                $date = verta($last_date_control_pump->updated_at)->format('Y/m/d');
                $time = verta($last_date_control_pump->updated_at)->format('H:i');
                $text = "طبق آخرین اطلاعات ارسالی از کنترل پمپ ایستگاه در تاریخ $date ساعت $time موتور پمپ  $pumpStatus و برق چاه $acStatus میباشد .";

            }else{
                $text = "برای ایستگاه $hname واقع در $district آخرین وضعیت کنترل پمپ نامشخص است. ";
            }

        }else{
            $text = "برای ایستگاه $hname واقع در $district هیچ کنترل پمپی ثبت نشده است. ";

        }

        return $this->DynamicIvrNode($text, null);
    }

    public function communicationWithExperts(Hole $hole)
    {

        $agriculs = $hole->agriculs;

        $text = " برای ارتباط با ";
        $actions = [];

        foreach ($agriculs as $key => $agricul) {
            $agriName = $agricul->getName();
            $keyHandler = $key + 1;
            $text .= " $agriName عدد $keyHandler ";

            $actions[] = $this->actionKey($keyHandler, $this->AsteriskDialNode($agricul->Mobile));
        }

        $text .= "بفشارید";


        return $this->DynamicIvrNode($text, $actions);

    }

    public function salesNode(): array
    {
        return $this->AsteriskDialNode('09139676410');
    }

    public function hydrologyNode(): array
    {
        return $this->AsteriskDialNode('03434268841');
    }

    public function trainingNode(): array
    {
        return $this->AsteriskDialNode('03434253839');
    }

    public function technicalSupportNode(): array
    {
        return $this->AsteriskDialNode('03434268720');
    }

    public function publicRelationsNode(): array
    {
        return $this->AsteriskDialNode('09139676410');
    }

    public function faxNode(): array
    {
        return $this->AsteriskDialNode('02189784964');
    }

    public function operatorNode(): array
    {
        return $this->AsteriskDialNode('09139676410');
    }

    private function actionKey(string $key, array $nextNode): array
    {
        return [
            "Key" => $key,
            "IsBack" => "false",
            "NextNode" => $nextNode,
        ];
    }

    private function actionBack(string $key): array
    {
        return [
            "Key" => "1",
            "IsBack" => "true",
            "NextNode" => null,
        ];
    }

    /**
     * @throws Exception
     */
    private function actionHangout(string $key): array
    {
        throw new Exception('not implemented');
    }

    private function DynamicIvrNode(string $voiceText, array|null $actions): array
    {
        return [
            'Type' => 'DynamicIvr',
            'VoiceText' => $voiceText,
            'Actions' => $actions,
        ];
    }

    private function AsteriskDialNode(string $destination): array
    {
        return [
            "Type" => "AsteriskNode",
            "DestinationType" => "Dial",
            "DestinationCode" => $destination,
        ];
    }
}
