<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Hole;
use App\Models\Owner;
use App\Models\Piece;
use App\Repository\TempRepository;
use Carbon\Carbon;
use Hekmatinasser\Verta\Verta;
use Illuminate\Http\Request;
use Kavoshgaran\Services\WaterNeedRepository;
use Kavoshgaran\Validators\Mobile;

class CallControllerBackup extends Controller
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

        foreach ($owners as $owner) $this->holes[] = $owner->hole;

        $this->owner = $owners[0];
    }

    public function showIndex()
    {

        if ($this->guest == true) return $this->indexGuest();

//        $text = "سلام، شما با شرکت دانش بنیان کاوشگران آب و پایش گران هوا تماس گرفته اید. لطفا";
//        $options = [
//            "جهت ارتباط با ایستگاه هوشمند عدد 1",
//            "ارتباط با کارشناس فروش  ایستگاه هوشمند عدد 2",
//            "ارتباط با مشاور آبشناسی عدد 3",
//            "آموزش عدد 4",
//            " پشتیبانی فنی ایستگاه عدد 5",
//            "روابط عمومی عدد 6",
//            "فکس عدد 7",
//            // "پیام گیر عدد 8" ,
//            "اپراتور عدد 0",
//
//            'و جهت تکرار متن کلید مربع را بفشارید.',
//        ];

        $ivrBranchs = [
            $this->station(),
            $this->salesExpert(),
            $this->hydrologyConsultant(),
            $this->training(),
            $this->stationTechnicalSupport(),
            $this->publicRelations(),
            $this->Fax(),
            // $this->messenger() ,
            $this->showOperator(),

            $this->getIvrBranchHangup(),
        ];

        return response()->json(
            $this->IvrTree(
                'لطفا کلید گزینه موردنظر خود را بفشارید',//$this->concatinateTextAndOptions($text, $options),
                '',
                $ivrBranchs,
                false
            )
        );
    }

    /**
     * @return array|string[]
     */
    public function indexGuest(): array
    {
        $text = "شماره شما در سیستم ثبت نشده است. جهت دریافت اطلاعات هواشناسی عمومی میتوانید از سامانه هوشمند باران استفاده کنید. برای دریافت اطلاعات هواشناسی عمومی کد شهرستان را وارد کنید و یا";

        $options = [];
        $nexts = [];

        foreach ($this->holes as $key => $hole) {
            $k = $key + 1;
            $options[] = "برای دریافت اطلاعات هواشناسی ایستگاه {$hole->Name} {$hole->District} عدد {$k} ";
        }

        foreach ($this->holes as $key => $hole) {

            $tree = $this->IvrTree(
                'برای دریافت اطلاعات حال جوی عدد 1 و برای دریافت اطلاعات آینده جوی عدد 2',
                '',
                [
                    $this->nowAir($hole->id, '1'),
                    $this->nextAir($hole->id, '2'),

                ]);

            $nexts[] = $this->IvrBranch($key + 1, false, $tree);

        }

        return $this->IvrTree($this->concatinateTextAndOptions($text, $options), '', $nexts);
    }

    private function IvrTree(string $Value, string $NextCode, array $IvrBranchs = [], bool $BackAndHangup = true)
    {
        if (!empty($NextCode) && (!empty($Value) || !empty($IvrBranchs))) {

            return ['error' => 'invalid IvrTree!!'];
        }

        if (empty($NextCode) && $BackAndHangup) {

            $IvrBranchs[] = $this->getIvrBranchBack();
            $IvrBranchs[] = $this->getIvrBranchHangup();

            $Value .= "، جهت برگشت کلید ستاره و جهت تکرار متن کلید مربع را بفشارید.";
        }

        if (!empty($NextCode)) {

            $Value = '';
            $IvrBranchs = [];
        }

        $data = [];

        if (!empty($Value)) $data['Value'] = $Value;
        if (!empty($NextCode)) $data['NextCode'] = $NextCode;
        if (!empty($IvrBranchs)) $data['IvrBranchs'] = $IvrBranchs;

        return $data;

    }

    /**
     * @return array
     */
    private function getIvrBranchBack(): array
    {
        return $this->IvrBranch('*', false, $this->IvrTree('', 'Callback'));
    }

    private function IvrBranch(string $Key, $IsBack = false, $IvrTree = [])
    {
        if (empty($IvrTree) && !$IsBack) return ['error' => 'every branch should have IvrTree!!'];

        $branch = [
            "Key" => $Key,
            "IsBack" => $IsBack,
        ];

        if (!$IsBack) $branch['IvrTree'] = $IvrTree;

        return $branch;
    }

    /**
     * @return array
     */
    private function getIvrBranchHangup(): array
    {
        return $this->IvrBranch('#', true);
    }

    public function nowAir($hid, $k, $branchs = [])
    {

        $hole = Hole::query()->find($hid);
        $temp = round($hole->LastTemp, 2);
        $rotoobat = round($hole->LastRotobat, 2);
        $wind = round($hole->LastWindSpeed, 2);

        $hname = $hole->Name;
        $district = $hole->District;

        $text = "هم اَکنون در $hname $district دمای هوا $temp درجه سانتیگراد ، رطوبت هوا $rotoobat % و سرعت باد $wind کیلومتر بر ساعت گزارش شده است";
        $options = [];

        return $this->IvrBranch(
            $k,
            false,
            $this->IvrTree(
                $this->concatinateTextAndOptions($text, $options),
                "",
                $branchs
            )
        );
    }

    //index code 1

    private function concatinateTextAndOptions($text, $options)
    {

        return $text . " " . implode('، ', $options);
    }

    public function nextAir($hid, $k, $branchs = [])
    {

        $hole = Hole::query()->find($hid);

        $dt = now()->setTime(0, 0)->addDays(1);
        $forecast = $hole->forecastDaily($dt->toDateTimeImmutable())??[];



        $windSpeed = round($forecast['wind_speed'] ?? 0, 1);
        $temperatureLow = round($forecast['min_temp'] ?? 0, 1);
        $temperatureLowTime = Carbon::createFromTimestamp($forecast['extra_accuweather']['Date'] ?? time())->format('H:i');
        $rain = (int) ($forecast['rain_chance'] );

        $hname = $hole->Name;
        $district = $hole->District;

        $text = " فردا در $hname $district حداکثر سرعت باد $windSpeed  کیلومتر بر ساعت ،";
        $text .= " حداقل دما {$temperatureLow} درجه سانتیگراد در ساعت $temperatureLowTime و ";
        $text .= "احتمال بارندگی $rain % می باشد";
        $options = [];

        return $this->IvrBranch(
            $k,
            false,
            $this->IvrTree(
                $this->concatinateTextAndOptions($text, $options),
                "",
                $branchs
            )
        );
    }

    public function station()
    {

        $holes = $this->holes;
        $count = count($holes);
        $text = "برای شما $count عدد ایستگاه هوشمند ثبت شده است. جهت ارتباط با ";
        $options = [];
        $optionsLvrTree = [];

        foreach ($holes as $key => $hole) {
            $keyHandler = $key + 1;
            array_push($options, "ایستگاه $hole->Name عدد {$keyHandler} ");
            array_push($optionsLvrTree, $this->showStationOptions($hole->Name, $keyHandler, $hole->id));

        }

        return $this->IvrBranch(
            "1",
            false,
            $this->IvrTree(
                $this->concatinateTextAndOptions($text, $options),
                "",
                $optionsLvrTree
            )
        );

    }

    //station code 1

    public function showStationOptions($holeName, $key, $hid)
    {

        $text = "شما ایستگاه $holeName را انتخاب کرده اید.";
        $options = [
            "جهت مدیریت هوشمند آبیاری عدد 1",
            "هواشناسی هوشمند کشاورزی عدد 2",
            "مدیریت هوشمند باغ عدد 3",
            "اطلاع از وضعیت موتور پمپ ایستگاه عدد 4",
            "ارتباط با کارشناسان کشاورزی ایستگاه $holeName عدد 5",
        ];

        return $this->IvrBranch(
            "$key",
            false,
            $this->IvrTree(
                $this->concatinateTextAndOptions($text, $options),
                "", [
                    $this->irrigationManagement($hid),
                    $this->agriculturalMeteorology($hid),
                    $this->gardenManagement($hid, 3),
                    $this->pumpMotor($hid),
                    $this->communicationWithExperts($hid)
                ]

            )
        );

    }

    //station code 2

    public function irrigationManagement($hid)
    {

        $hole = Hole::query()->find($hid);
        $pumpStatus = ($hole->PumpStatus == true ? 'روشن' : 'خاموش');

        $now = now();
        $personal = Owner::query()->where('hid', $hid)->first()->toArray();

        $dtb  = new Carbon($personal['DateAbGhabli']);
        $dateAbNext  = new Carbon($personal['DateAbBadi']);

        $dateDiffLastAb = intval($now->diffInMinutes($dtb) / 1440);
        $dateDiffNextAb = intval($now->diffInMinutes($dateAbNext) / 1440);
        $dateJalaliNextAb = Verta::parse($personal['DateAbBadi'])->formatJalaliDate();
        $timeJalaliNextAb = explode(' ', $personal['DateAbBadi'])[1];

        $text = " هم اَکنون موتور پمپ $pumpStatus است $dateDiffLastAb   روز از اخرین آبیاری شما گذشته و $dateDiffNextAb   روز مانده به آبیاری بعدی نوبت آبیاری شما  در تاریخ  $dateJalaliNextAb در ساعَتِ $timeJalaliNextAb است";

        foreach (Piece::query()->where('owner_id', $personal['id'])->get() as $piece) {

            $niazAbi = WaterNeedRepository::niazText($piece, date('Y-m-d'));

            $text .= " , نیاز آبی  باغ $piece->Name $niazAbi می باشد ";
        }

        $options = [];

        return $this->IvrBranch(
            "1",
            false,
            $this->IvrTree(
                $this->concatinateTextAndOptions($text, $options),
                "",
                []
            )
        );

    }

    public function agriculturalMeteorology($hid)
    {

        $text = "";
        $options = [
            "گذشته جوی 1",
            "حال جوی 2",
            "اینده جوی 3",
        ];

        return $this->IvrBranch(
            "2",
            false,
            $this->IvrTree(
                $this->concatinateTextAndOptions($text, $options),
                "", [
                    $this->pastAir($hid, 1),
                    $this->nowAir($hid, 2),
                    $this->nextAir($hid, 3),
                ]

            )
        );

    }

    public function pastAir($hid, $k)
    {

        $sumHourHigh = round(TempRepository::sumHighTempEmsalInHours($hid) / 60, 2);
        $sumHour0_7 = round(TempRepository::sumSefrTaHaftTempInHours($hid) / 60, 2);
        $sumHourLow = round(TempRepository::sumZirSefrTempInHours($hid) / 60, 2);

        $owner = Owner::query()->where('hid', $hid)->first();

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

            $text = str_replace("\n", '', $text);
        }


        $options = [];

        return $this->IvrBranch(
            $k,
            false,
            $this->IvrTree(
                $this->concatinateTextAndOptions($text, $options),
                "",
                []
            )
        );
    }

    public function gardenManagement($hid, $k)
    {

        $owner = Owner::query()->where('hid', $hid)->first();
        $text = "";

        foreach (Piece::query()->where('owner_id', $owner->id)->get() as $piece) {

            $name = $piece->Name;
            $title = $piece->level['title'] ?? 'مرحله یافت نشد!';

            $text .= " باغ $name  در مرحله رشد $title , ";
        }
        /// todo : drops
//                    $text = "و آفت  x   x%  پیش بینی شده است" ;
        $options = [];

        return $this->IvrBranch(
            $k,
            false,
            $this->IvrTree(
                $this->concatinateTextAndOptions($text, $options),
                ""
            )
        );

    }

    public function pumpMotor($hid)
    {

        $hole = Hole::query()->find($hid);
        $acStatus = $hole->AcStatus == true ? 'وصل' : 'قطع';
        $pumpStatus = $hole->PumpStatus == true ? 'روشن' : 'خاموش';
        $status = $hole->Status == true ? 'عادی' : 'غیر عادی';

        $text = "هم اکنون برق ایستگاه $acStatus ، پمپ چاه $pumpStatus و عملکرد پمپ چاه $status است";
        $options = [];

        return $this->IvrBranch(
            "4",
            false,
            $this->IvrTree(
                $this->concatinateTextAndOptions($text, $options),
                ""
            )
        );

    }

    //station code 4

    public function communicationWithExperts($hid)
    {

        $hole = Hole::query()->find($hid);
        $agriculs = $hole->agriculs;
        $countAgriculs = count($agriculs);
        $holeName = $hole->Name;

        $text = " برای ایستگاه $countAgriculs  $holeName کارشناس کشاورزی ثبت شده است ";
        $options = [];
        $optionsLvrTree = [];

        foreach ($agriculs as $key => $agricul) {
            $agriName = $agricul->getName();
            $keyHandler = $key + 1;
            array_push($options, "ارتباط با کارشناس کشاورزی $agriName عدد $keyHandler");
            array_push($optionsLvrTree, $this->divertAgricul($keyHandler, $agricul->Mobile));
        }


        return $this->IvrBranch(
            "5",
            false,
            $this->IvrTree(
                $this->concatinateTextAndOptions($text, $options),
                "",
                $optionsLvrTree
            )
        );

    }

    //station code 5

    public function divertAgricul($key, $phone)
    {

        return $this->IvrBranch(
            "$key",
            false,
            $this->IvrTree(
                "",
                $this->divertPhone("$phone")
            )
        );

    }

    //communicationWithExperts code agricul

    private function divertPhone($phone)
    {

        return "Dial/9$phone";
    }

    //index code 2

    public function salesExpert()
    {

        return $this->IvrBranch(
            "2",
            false,
            $this->IvrTree(
                "",
                $this->divertPhone('09139676410')  ///todo salesExpert phone not found
            )
        );

    }

    public function hydrologyConsultant()
    {

        return $this->IvrBranch(
            "3",
            false,
            $this->IvrTree(
                "",
                $this->divertPhone('03434268841')
            )
        );

    }

    //index code 4
    public function training()
    {

        return $this->IvrBranch(
            "4",
            false,
            $this->IvrTree(
                "",
                $this->divertPhone('03434253839')
            )
        );

    }

    //index code 5
    public function stationTechnicalSupport()
    {

        return $this->IvrBranch(
            "5",
            false,
            $this->IvrTree(
                "",
                $this->divertPhone('03434268720')
            )
        );

    }

    //index code 6
    public function publicRelations()
    {

        return $this->IvrBranch(
            "6",
            false,
            $this->IvrTree(
                "",
                $this->divertPhone('09139676410')
            )
        );

    }

    //index code 7
    public function Fax()
    {

        return $this->IvrBranch(
            "7",
            false,
            $this->IvrTree(
                "",
                $this->divertPhone('02189784964')
            )
        );

    }

    // //index code 8
    // public function messenger(){

    //     return $this->IvrBranch(
    //         "8" ,
    //         false ,
    //         $this->lvrTree(
    //             "پیغام گیر" ,
    //             "MessengerFunction" ///todo Messenger
    //         )
    //     ) ;

    // }

    //index code 0
    public function showOperator()
    {

        return $this->IvrBranch(
            "0",
            false,
            $this->IvrTree(
                "",
                $this->divertPhone('09139676410')
            )
        );

    }

    public function getStationOptions($key, $phone, $homeNumber, $option)
    {

        switch ($option) {

            case 1 :
                return $this->irrigationManagement($homeNumber);

            case 2 :
                return $this->agriculturalMeteorology($homeNumber);

            case 3 :
                return $this->gardenManagement($homeNumber, 3);

            case 4 :
                return $this->pumpMotor($homeNumber);

            case 5 :
                return $this->communicationWithExperts($homeNumber);

        }

    }

    private function badRequest()
    {

        abort(501, 'Bad Request');
    }


}
