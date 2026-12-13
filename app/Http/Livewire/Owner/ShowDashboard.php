<?php

namespace App\Http\Livewire\Owner;

use App\CodeBase\Repositories\Giah\DailyAverageETC;
use App\Jobs\SendConfig;
use App\Models\ab_histoty;
use App\Models\AbPieces;
use App\Models\Advice;
use App\Models\AdviceOwnerAccept;
use App\Models\DataControlPump;
use App\Models\DevicesControlPump;
use App\Models\DevicesWaterLevel;
use App\Models\DropHole;
use App\Models\DropPublic;
use App\Models\ForecastAgriculPublic;
use App\Models\ForecastAgriculTechnical;
use App\Models\ForecastPublicOwnerAccept;
use App\Models\ForecastTechnicalOwnerAccept;
use App\Models\Hole;
use App\Models\Owner;
use App\Models\Pest;
use App\Models\PestProduct;
use App\Models\PestReport;
use App\Models\Piece;
use App\Models\Product;
use App\Models\ProductGrowLevel;
use App\Models\TrackCommands;
use App\Models\WaterLevelCommands;
use App\Repository\TempRepository;
use App\tbasoft\DBFunction;
use Carbon\Carbon;
use Exception;
use Hekmatinasser\Verta\Verta;
//use Illuminate\Filesystem\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Kavoshgaran\Notification\NotificationMaker;
use Kavoshgaran\Services\WaterNeedRepository;
use Kavoshgaran\Session\SessionManager;
use Livewire\Component;
use Illuminate\Support\Facades\Cache;

class ShowDashboard extends Component
{
    public $now_update = '';
    public $owners;
    public $pieces;
    public $soil;
    public $tabkhir = null;
    public $tabkhirValues = [];


    protected $listeners = [
        'like_forecast_technical',
        'Dis_like_forecast_technical',
        'Delete_like_forecast_technical',
        'like_forecast_public',
        'Dis_like_forecast_public',
        'Dis_like_advice',
        'like_advice',
        'Delete_like_advice',
        'Delete_like_forecast_public',
        'SendCommandsWaterLevel',
    ];
    private function getHole()
    {
        return Hole::query()->find(SessionManager::getHoleId());
    }

    public function refresh()
    {
        if (verta($this->getHole()->updated_at)->diffMinutes() <= 5) {
            $this->now_update = 'به تازگی بروزرسانی شده . بعدا تلاش کنید';
            return;
        }

        $this->sendCommand('st1?*sf');
        $this->now_update = 'درحال بروز رسانی';
        $this->emit('refresh_sent');
    }
    public function SendCommandsWaterLevel(DevicesWaterLevel $device,$command,$int)
    {
        if ($int==1) $this->emit('timerconnand1'.$device->id);
        elseif($int==2) $this->emit('timerconnand2'.$device->id);
        elseif($int==3) $this->emit('timerconnand3'.$device->id);
        elseif($int==4) $this->emit('timerconnand4'.$device->id);

        if (!isset($device) || !$device->sim_number) return;

        $chek_command = WaterLevelCommands::query()
            ->where('mobile',$device->sim_number)
            ->where('lasted_command',$command)
            ->where('created_at', '>=', Carbon::now()->subMinutes(2))
            ->first();

        if (!$chek_command) {
            session()->flash('success', 'دستور با موفقیت ارسال  شد');
            WaterLevelCommands::query()->create([
                'mobile' => $device->sim_number,
                'key' => 'ssfik4fds6f4s5df456842sd6fs',
                'lasted_command' => $command,
                'updated_at' => now(),
                'created_at' => now(),
            ]);
        }else{
            $time=2-now()->diffInMinutes(Carbon::parse($chek_command->updated_at));
            $text='کامند به تازگی برای دستگاه ارسال شده است لطفا';
            $text.=$time;
            $text.='دقیقه صبر کنید';
            session()->flash('error', $text);
        }
    }
    public function refreshSoil()
    {
        $this->emit('refresh_Soil');
        if (verta($this->getHole()->updated_at)->diffMinutes() <= 5) {
            $this->now_update = 'به تازگی بروزرسانی شده . بعدا تلاش کنید';
            return;
        }

        if (isset($this->soil)){
            $this->sendCommand('sol?'.$this->soil->serial_number.'-sf');
            $this->now_update = 'درحال بروز رسانی';


        }
    }

    public function refresh_control_pump($id)
    {
        $control_pump=DevicesControlPump::query()
            ->find($id);
        if ($control_pump){

            $date_control_pump=DataControlPump::query()
                ->where('pump_id',$control_pump->id)
                ->first();
            if (isset($date_control_pump)&&!verta($date_control_pump->updated_at)->diffMinutes() <= 5) {

                if ($control_pump->sim_number)
                {
                    $mobile=$control_pump->sim_number;
                }else{
                    $mobile=$control_pump->Hole()->HoleMobile;
                }

                $hid=$control_pump->hole_id;

                SendConfig::dispatch($mobile, 'st1?'.$control_pump->number.'*cp', $hid, 'new', auth()->id());


                $this->emit('refresh_sent3');

            }
            else{
                session()->flash('error', 'اطلاعات به تازگی بروزرسانی شده اند.');
            }

        }else{
            session()->flash('error', 'کنترل پمپ یافت نشد.');

        }



    }

    private function sendCommand($command)
    {
        $hole = $this->getHole();
        SendConfig::dispatch($hole->HoleMobile, $command, $hole->id, 'new', auth()->id());
    }

    public function like_forecast_technical(ForecastAgriculTechnical $id)
    {
        $ad = ForecastTechnicalOwnerAccept::query()->where('owner_id', SessionManager::getOwnerId())->where('forecast_t_id', $id->id)->first();

        if ($ad) {
            $ad->like = 1;
            $ad->save();
            return;
        }

        ForecastTechnicalOwnerAccept::create([
            'owner_id' => SessionManager::getOwnerId(),
            'forecast_t_id' => $id->id,
            'like' => 1,
            'Created_at' => now(),
            'Updated_at' => now(),

        ]);
    }

    public function Dis_like_forecast_technical(ForecastAgriculTechnical $id)
    {
        $ad = ForecastTechnicalOwnerAccept::query()->where('owner_id', SessionManager::getOwnerId())->where('forecast_t_id', $id->id)->first();
        if ($ad) {
            $ad->like = 0;
            $ad->save();
            return;
        }

        ForecastTechnicalOwnerAccept::create([
            'owner_id' => SessionManager::getOwnerId(),
            'forecast_t_id' => $id->id,
            'like' => 0,
            'Created_at' => now(),
            'Updated_at' => now(),

        ]);
    }

    public function Delete_like_forecast_technical(ForecastAgriculTechnical $id)
    {
        ForecastTechnicalOwnerAccept::query()->where('owner_id', SessionManager::getOwnerId())->where('forecast_t_id', $id->id)->delete();
    }

    public function like_forecast_public(ForecastAgriculPublic $id)
    {
        $ad = ForecastPublicOwnerAccept::query()->where('owner_id', SessionManager::getOwnerId())->where('forecast_p_id', $id->id)->first();
        if ($ad) {
            $ad->like = 1;
            $ad->save();
            return;
        }

        ForecastPublicOwnerAccept::query()->create([
            'owner_id' => SessionManager::getOwnerId(),
            'forecast_p_id' => $id->id,
            'like' => 1,
            'Created_at' => now(),
            'Updated_at' => now(),

        ]);
    }

    /*    public function Update_At_shamsi($milady_date)
        {
            return Verta::instance(Carbon::parse($milady_date))->formatDifference(verta());
        }*/

    public function Dis_like_forecast_public(ForecastAgriculPublic $forecast)
    {

        $ad = ForecastPublicOwnerAccept::query()->where('owner_id', SessionManager::getOwnerId())->where('forecast_p_id', $forecast->id)->first();
        if ($ad) {
            $ad->like = 0;
            $ad->save();
            return;
        }

        ForecastPublicOwnerAccept::query()->create([
            'owner_id' => SessionManager::getOwnerId(),
            'forecast_p_id' => $forecast->id,
            'like' => 0,
            'Created_at' => now(),
            'Updated_at' => now(),

        ]);
    }

    public function Delete_like_forecast_public(ForecastAgriculPublic $id)
    {
        ForecastPublicOwnerAccept::query()->where('owner_id', SessionManager::getOwnerId())->where('forecast_p_id', $id->id)->delete();
    }

    public function like_advice(Advice $advice)
    {
        $ad = AdviceOwnerAccept::query()->where('owner_id', SessionManager::getOwnerId())->where('advice_id', $advice->id)->first();
        if ($ad) {
            $ad->like = 1;
            $ad->save();
            return;
        }

        AdviceOwnerAccept::query()->create([
            'owner_id' => SessionManager::getOwnerId(),
            'advice_id' => $advice->id,
            'like' => 1,
            'Created_at' => now(),
            'Updated_at' => now(),

        ]);
    }

    public function Dis_like_advice(Advice $advice)
    {
        $ad = AdviceOwnerAccept::query()->where('owner_id', SessionManager::getOwnerId())->where('advice_id', $advice->id)->first();
        if ($ad) {
            $ad->like = 0;
            $ad->save();
            return;
        }

        AdviceOwnerAccept::query()->create([
            'owner_id' => SessionManager::getOwnerId(),
            'advice_id' => $advice->id,
            'like' => 0,
            'Created_at' => now(),
            'Updated_at' => now(),
        ]);
    }

    public function Delete_like_advice(Advice $id)
    {
        AdviceOwnerAccept::query()->where('owner_id', SessionManager::getOwnerId())->where('advice_id', $id->id)->delete();
    }
    public function addOwnerReport($id,$piece)
    {
        $owner = $this->getOwner();
        $pest=Pest::query()->find($id);
        $product=Product::query()->find($piece['product_id']);
        $piece=Piece::query()->find($piece['id']);
        $lat=$piece->location->latitude;
        $lon=$piece->location->longitude;
        if ($owner && $pest && $piece && $product && $lat && $lon){
            $data=[
                'piece_id' => $piece->id,
                'owner_id' => $owner->id,
                'hole_id' => $piece->hole->id,
            ];

            $liked=\App\Models\PestReport::query()
                ->where('object_type','OWNER_REPORT_PIECE')
                ->where('pest_id',$pest->id)
                ->where('object_details',json_encode($data))
                ->first();

            if (!$liked)
                \Kavoshgaran\Services\PestService::addOwnerReportPiece($pest,$product,$owner,$piece,$lat,$lon,now());

        }


    }
    public function remOwnerReport($id)
    {
        PestReport::query()->find($id)->delete();

    }

    public function render()
    {
        $hole = $this->getHole();
        $holeId = $hole->id;
//        $max = DB::table('holetemps')->where("hid", SessionManager::getHoleId())->whereDate('Date', date('Y-m-d'))->max('temp');
//        $min = DB::table('holetemps')->where("hid", SessionManager::getHoleId())->whereDate('Date', date('Y-m-d'))->min('temp');
//        $avg = DB::table('holetemps')->where("hid", SessionManager::getHoleId())->whereDate('Date', date('Y-m-d'))->avg('temp');
        $stats = DB::table('holetemps')
            ->where("hid", SessionManager::getHoleId())
            ->whereDate('Date', today())
            ->selectRaw('MAX(temp) as max, MIN(temp) as min, AVG(temp) as avg')
            ->first();
//        $max = $stats->max;
//        $min = $stats->min;
//        $avg = $stats->avg;


//        $sum_high_temp = TempRepository::sumHighTempEmsalInMinutes(SessionManager::getHoleId());
//        $sum_zero_to_7 = TempRepository::sumSefrTaHaftTempInMinutes(SessionManager::getHoleId());
//        $sum_zero = TempRepository::sumZirSefrTempInMinutes(SessionManager::getHoleId());

        $sum_high_temp = Cache::remember("sum_high_temp_{$holeId}_" . date('Y-m-d'), now()->addHours(6), function () use ($holeId) {
            return TempRepository::sumHighTempEmsalInMinutes($holeId);
        });


        $sum_zero_to_7 = Cache::remember("sum_zero_to_7_{$holeId}__" . date('Y-m-d'), now()->addHours(6), function () use ($holeId) {
            return TempRepository::sumSefrTaHaftTempInMinutes($holeId);
        });

        $sum_zero = Cache::remember("sum_zero_{$holeId}_" . date('Y-m-d'), now()->addHours(6), function () use ($holeId) {
            return TempRepository::sumZirSefrTempInMinutes($holeId);
        });

       
        $max = DB::table('holetemps')->where("hid", SessionManager::getHoleId())->whereDate('Date', date('Y-m-d'))->max('temp');
        $min = DB::table('holetemps')->where("hid", SessionManager::getHoleId())->whereDate('Date', date('Y-m-d'))->min('temp');
        $avg = DB::table('holetemps')->where("hid", SessionManager::getHoleId())->whereDate('Date', date('Y-m-d'))->avg('temp');




        $selectedPiece = Piece::query()->find(SessionManager::getPieceId());



//        try {
//            $water_need =Cache::remember("WaterNeedRepository_hole__{$selectedPiece}_" . date('Y-m-d'), 3600, function () use ($selectedPiece) {
//                return  WaterNeedRepository::niazText($selectedPiece, date('Y-m-d'));
//            });
//
//
//        } catch (Exception $e) {
//            $water_need = "خطا در محاسبه";
//        }
        $water_need = "خطا در محاسبه";

        $owner = $this->getOwner();


        $ow = $owner->toArray();
        $ab['DateAb'] = $selectedPiece->last_ab_at??0;
        $ab['sumAb'] = $selectedPiece->last_ab_sum??0;
        //dd($selectedPiece,$selectedPiece->last_ab_sum);

        $abss[] = $ab;
        $ab['DateAb'] = $ow['DateAbBadi']??0;
        $ab['sumAb'] = $selectedPiece->last_ab_sum??0;
//        $ab['sumAb'] = ($ow['HourSum'] * $hole->AbdehiParvaneh * 60 * 60) / 1000 ?? 0;

        $abss[] = $ab;

        //=============== start hole tabkhir ===================//
//        $tabkhir = null;
//        try {
//            $startDate = Carbon::parse($selectedPiece->last_ab_at);
//            $tabkhirValues = [];
//            $tabkhir = 0;
//
//            // اگر کمتر از 70 روز گذشته
//            if ($startDate->diffInDays(Carbon::now()) < 70) {
//                $maxIterations = 10; // حداکثر 10 بار (50 روز) برای کاهش فشار
//                $iteration = 0;
//                $startTime = microtime(true); // شروع زمان
//                $timeLimitInSeconds = 35; // حداکثر 3 ثانیه اجازه اجرا داریم
//
//
//                while ($startDate->isPast() && $iteration < $maxIterations) {
//                    // بررسی محدودیت زمان اجرا
//                    if ((microtime(true) - $startTime) > $timeLimitInSeconds) {
//                        break;
//                    }
//
//
//                    $endDate = $startDate->copy()->addDays(5); // 5 روز بعد
//
//                    for ($date = $startDate->copy(); $date->lessThan($endDate) && $date->isPast(); $date->addDay()) {
//                        $dailyValue = DailyAverageETC::etc(
//                            $selectedPiece->id,
//                            $selectedPiece->owner->hid,
//                            $date->format('Y-m-d')
//                        );
//
//
//                        $tabkhir += round($dailyValue, 2);
//
//                        // اگر به سقف رسید، بشکن
//                        if ($tabkhir >= $selectedPiece->last_ab_sum) {
//                            $tabkhir = $selectedPiece->last_ab_sum;
//                            break 2; // خروج از هر دو حلقه
//                        }
//                    }
//
//                    $tabkhirValues[$endDate->format('Y-m-d')] = round($tabkhir,1);
//                    $startDate->addDays(5);
//                    $iteration++;
//                }
//            } else {
//                $tabkhirValues[] = $selectedPiece->last_ab_sum;
//            }
//
//            // اطمینان از این که از سقف بالاتر نرفته
//            if ($tabkhir > $selectedPiece->last_ab_sum) {
//                $tabkhir = $selectedPiece->last_ab_sum;
//            }
//
//        } catch (Exception $e) {
//            $tabkhir = "خطا در محاسبه";
//        }

//
//        //=============== end hole tabkhir ===================//

        $grow_level = $selectedPiece ? $selectedPiece->level['title'] ?? 'نامشخص' : 'نامشخص';


        $growLevels = ProductGrowLevel::query()
            ->where('product_id', $selectedPiece->product_id)
            ->orderBy('sum_gdd')
            ->pluck('title');


        $task =null;
//            = \App\Models\TaskUser::query()
//            ->where('piece_id', $selectedPiece->id)
//            ->where('done_at', 1)
//            ->where('user_id', \Kavoshgaran\Session\SessionManager::getOwnerId())
//            ->orderBy('do_date', 'desc')
//            ->first();

        abort_unless($hole && $owner, 500);




        $ab_histories =
            ab_histoty::query()
                ->where('oid', $owner->id)
                ->orderBy('Created_at', 'desc')->take(10)->get();

        $ab_history = ab_histoty::query()
            ->where('oid', $owner->id)
            ->whereDate('time', ">=", now())
            ->orderBy('time', 'desc')
            ->first();

        $abHasInserted = false;

        if ($ab_history) {

            if (AbPieces::query()->where('ab_id', $ab_history->id)->count() > 0) {

                $abHasInserted = true;
            }
        }


        $this->pieces = Piece::query()->find(SessionManager::getPieceId());
        //$pests = PestProduct::query()->where('product_id', $this->pieces->product_id)->get();


        //=============== end hole available advices ===================//
//        $advices = Advice::query()
//            ->whereDate('expire', '>=', date('Y-m-d'))
//            ->whereDate('start', '<=', today())
//            /*            ->wheredate('created_at','>=',new \Carbon\Carbon('last month') )*/
//            ->orderBy('id', 'desc')
//            //privates
//            ->where('hole_id', $hole->id)
//            //publics
//            ->orWhere(function ($query) {
//                $query
//                    ->where('hole_id', null)
//                    ->where('City', $this->HoleAtribPrint()['City'])
//                    ->where('Ostan', $this->HoleAtribPrint()['Ostan'])
//                    ->whereDate('expire', '>=', date('Y-m-d'))
//                    ->whereDate('start', '<=', today())
//                    /*                    ->wheredate('created_at','>=',new \Carbon\Carbon('last month') )*/
//                    ->orderBy('id', 'desc');
//            })
//            ->get();

        $advices = Cache::remember("advices5_hole_{$holeId}_" . date('Y-m-d'), 66400, function () use ($hole) {
            return Advice::query()
                ->where('is_accept', 1)
                ->whereDate('expire', '>=', date('Y-m-d'))
                ->whereDate('start', '<=', today())
                ->orderBy('id', 'desc')
                ->where('hole_id', $hole->id)
                ->orWhere(function ($query) use ($hole) {
                    $query
                        ->where('hole_id', null)
                        ->where('City', $this->HoleAtribPrint()['City'])
                        ->where('Ostan', $this->HoleAtribPrint()['Ostan'])
                        ->whereDate('expire', '>=', date('Y-m-d'))
                        ->whereDate('start', '<=', today())
                        ->orderBy('id', 'desc');
                })
                ->get();
        });


//link on table device

        $adviceLink = $advices->whereNotNull('link')->where('link', '!=', '')->first()->link ?? '';




        //=============== end hole available advices ===================//

//        $forecastsPublic = ForecastAgriculPublic::query()
//            ->with('hole')
//            ->where("hole_id", $hole->id)
//            ->whereDate('date', '=', today())
//            ->orderBy('id', 'desc')
//            ->get();
//
//        $forecastsTechnical = ForecastAgriculTechnical::query()
//            ->with('hole')
//            ->where("hole_id", $hole->id)
//            ->whereDate('date', '=', today())
//            ->orderBy('id', 'desc')
//            ->get();

        // ====== کش کردن forecasts روزانه (یک روز اعتبار) ======
        $forecastsPublic = Cache::remember("forecasts_public_{$holeId}_" . date('Y-m-d'), 86400, function () use ($hole) {
            return ForecastAgriculPublic::query()
                ->with('hole')
                ->where("hole_id", $hole->id)
                ->whereDate('date', '=', today())
                ->orderBy('id', 'desc')
                ->get();
        });

        $forecastsTechnical = Cache::remember("forecasts_technical_{$holeId}_" . date('Y-m-d'), 86400, function () use ($hole) {
            return ForecastAgriculTechnical::query()
                ->with('hole')
                ->where("hole_id", $hole->id)
                ->whereDate('date', '=', today())
                ->orderBy('id', 'desc')
                ->get();
        });



        $control_pump=DevicesControlPump::query()
            ->where("hole_id", $hole->id)
            ->first();
        $date_control_pump=null;

        if ($control_pump){
            $date_control_pump=DataControlPump::query()
                ->where('pump_id',$control_pump->id)
                ->first();

        }


        $dailyForecast = [];
        $now=now()->toDateTimeImmutable();
        $current= $hole->ForecastCurrent_weatherApi($now);


        $this->soil=\App\Models\DevicesSoilmoisture::query()->where('piece_id',$this->pieces->id)->first();
        $pests=\Kavoshgaran\Services\PestService::getPossibilities($this->pieces,now());
;

        return view('livewire.owner.show-dashboard', [
            'current' => $current,
            'pests' => $pests,
            'owner' => $owner,
            'today' => isset($dailyForecast[0])?$dailyForecast[0]:null,
            'wind' => $this->HoleAtribPrint()['LastWindSpeed'],
            'date_control_pump' => $date_control_pump,
            'control_pump' => $control_pump,
            'temp' => $this->HoleAtribPrint()['LastTemp'],
            'rotobat' => $this->HoleAtribPrint()['LastRotobat'],
            'water_need' => $water_need,
            'niazSarmayiHour' => (int)($sum_zero_to_7 / 60),
            'sum_sefr_7' => TempRepository::minutesToTimeString($sum_zero_to_7),
            'sum_high_temp' => TempRepository::minutesToTimeString($sum_high_temp),
            'sum_high_temp_hour' => (int)($sum_high_temp / 60),
            'sum_zero' => (int)($sum_zero / 60),
            'selectedPiece' => $selectedPiece,
            'max' => $max,
            'min' => $min,
            'maxlevel' => isset($this->pieces->level)? $this->pieces->level->temp_fluctuation_max:'',
            'minlevel' => isset($this->pieces->level)?$this->pieces->level->temp_fluctuation_min:'',
            'avg' => $avg,
            'remain' => $this->RemainDays(),
            'DateAbGhabli' => $this->dateAbGhabli(),

            'hpomp' => $this->HoleAtribPrint()['PumpStatus'] == 1 ? "روشن" : "خاموش",
            'status' => $this->HoleAtribPrint()['AcStatus'],
            'grow_level' => $grow_level,
            'growLevels' => $growLevels,
            //'weekdrop' => DropHole::query()->where('hid', SessionManager::getHoleId())->whereNotNull('start_date')->whereNotNull('end_date')->where('start_date', '<=', date('Y-m-d'))->where('end_date', '>=', date('Y-m-d'))->where('Visiable', 1)->get(),
            //'weekdropPublic' => $this->publicdrops(),
            //'dropsHistory' => $this->show_History_Drop_Dashboard(),
            'oid' => $owner->id,
            'obj' => [],
            'abHasInserted' => $abHasInserted,
            'ab_histories' => $ab_histories,
            'update' => $this->HoleAtribPrint()['updated_at'],

            'link' => $adviceLink,
            'advices' => $advices,
            'forecastsTechnical' => $forecastsTechnical,
            'forecastsPublic' => $forecastsPublic,
            'abs' => $abss,
            'hole' => $hole,
            'piece' => $this->pieces,
            'area' => 0,
            'product_id' => $hole->Type_Product ? Product::query()->where('Name', $hole->Type_Product)->first()->id : '',
            'task' => $task,
            'pressure' => $hole->GetLastPressure(),
            'light' => $hole->GetLastLight(),

        ]);
    }

    public function calculateEvaporation()
    {
        $selectedPiece = Piece::query()->find(SessionManager::getPieceId());
        $this->tabkhir = 0;

        if (!$selectedPiece || !$selectedPiece->last_ab_at) {
            return;
        }

        try {
            $startDate = Carbon::parse($selectedPiece->last_ab_at);
            $now = now();

            // timer
            $startTime = microtime(true);
            $maxExecutionTime = 30; // ثانیه

            $tabkhir = 0;
            $date = $startDate->clone();

            if ($startDate->diffInDays($now) < 70) {

                while ($date->lessThan($now)) {

                    // ⏱ جلوگیری از timeout
                    if (microtime(true) - $startTime >= $maxExecutionTime) {
                        break;
                    }

                    $cacheKey = sprintf(
                        'etc:%d:%s',
                        $selectedPiece->id,
                        $date->toDateString()
                    );

                    $dailyValue = Cache::remember(
                        $cacheKey,
                        now()->addHours(12), // TTL
                        fn () => DailyAverageETC::etc(
                            $selectedPiece->id,
                            $selectedPiece->owner->hid,
                            $date->toDateString()
                        )
                    );

                    $tabkhir += (float) $dailyValue;

//                    if ($tabkhir >= $selectedPiece->last_ab_sum) {
//                        $tabkhir = $selectedPiece->last_ab_sum;
//                        break;
//                    }

                    $date->addDay();
                }

            } else {
                $tabkhir = $selectedPiece->last_ab_sum;
            }

            $this->tabkhir = round($tabkhir, 2);

        } catch (\Throwable $e) {
            $this->tabkhir = '--';
        }
    }

    public function HoleAtribPrint()
    {
        return $HoleAtribs = Hole::query()->where('id', SessionManager::getHoleId())->first()->toArray();
    }

    public function RemainDays()
    {

        $dateAbBadi = $this->personalListPrint()['DateAbBadi'];
        $vertaDate = new Verta($dateAbBadi);
        $daysDifference = Verta::now()->diffDays($vertaDate);

        return $daysDifference;

    }

    public function personalListPrint()
    {
        return Owner::query()->where('id', SessionManager::getOwnerId())->first()->toArray();
    }

    public function dateAbGhabli()
    {
        $selectedPiece = Piece::query()->find(SessionManager::getPieceId());
        if (isset($selectedPiece->last_ab_at)) {

            $vertaDate = new Verta($selectedPiece->last_ab_at);
            $daysDifference = Verta::now()->diffDays($vertaDate);
            return $daysDifference;

        }else{
            return null;
        }

    }

    public function publicdrops()
    {

        return DropPublic::query()->where('active', 1)->where('city', $this->HoleAtribPrint()['City'])->where('ostan', $this->HoleAtribPrint()['Ostan'])->get();
    }

    public function show_History_Drop_Dashboard()
    {
        $drops = $this->drops();
        $all_drop_with_prob = array();

        foreach ($drops as $drop) {

            $all_drop_with_prob[$drop->id] = DBFunction::ShowProb($drop->id);

        }
        arsort($all_drop_with_prob);

        return array_slice($all_drop_with_prob, 0, 1, true);//return 4 end elememt of array

    }

    public function drops()
    {
        $month = verta()->month;
        $day = verta()->day;

        $drops = DB::select("
           select * FROM drops
            WHERE
            (
           ( SPLIT_STRING(startDate,'-',1) <= $day
             AND
            SPLIT_STRING(startDate,'-',2) <= $month
            )
            OR(

            SPLIT_STRING(startDate,'-',2) < $month
            AND
            SPLIT_STRING(startDate,'-',2) > $month+1
            )

            )
             AND
             (
                ( SPLIT_STRING(endDate,'-',1) >= $day
             AND
            SPLIT_STRING(endDate,'-',2) >= $month)

                OR(
                   SPLIT_STRING(endDate,'-',2) > $month
                   AND
                 SPLIT_STRING(endDate,'-',2) <= $month+1) )
");


        return $drops;
        //return $drops=Drop::query()->where('startDate', '<=', date("Y-m-d"))->where('endDate', '>=', date("Y-m-d"))->get();
    }

    private function getOwner()
    {
        return Owner::query()->find(SessionManager::getOwnerId());
    }
}
