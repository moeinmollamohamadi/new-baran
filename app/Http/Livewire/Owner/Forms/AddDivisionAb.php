<?php

namespace App\Http\Livewire\Owner\Forms;

use App\Models\ab_histoty;
use App\Models\AbPieces;
use App\Models\Hole;
use App\Models\Owner;
use App\Models\Piece;
use Illuminate\Support\Facades\Auth;
use Kavoshgaran\Session\SessionManager;
use Livewire\Component;

class AddDivisionAb extends Component
{
    public $addHour = 0;
    public $HourSum = 0;
    public $hole ;
    public $ab_histoty ;
    public $sum_second ;
    public $session ;
    public $abs_time = [];
    protected $listeners = ['setAbiariTime',];
    function decimalToHoursMinutes($decimalHours) {


        //$minutes=$decimalHours*60;
        //$hours = floor($minutes / 60);
        //$remainingMinutes = $minutes % 60;

        if ($decimalHours < 0) {
            return ['hours' => 0, 'minutes' => 0];
        }

        $hours = floor($decimalHours);
        $minutes = floor(($decimalHours - $hours) * 60);

        $minutesDecimal = $minutes / 60;
        $time = $hours.':'. $minutes.':'.round($minutesDecimal,0);

        return $time;

    }
    function hoursMinutesToDecimal($hours, $minutes) {
        // تبدیل ساعت به اعشاری با استفاده از دقت بالا
        $decimalMinutes = bcdiv($minutes, '60', 10); // تقسیم دقیقه بر 60 با دقت 10 رقم اعشار
        $decimalHours = bcadd($hours, $decimalMinutes, 10); // جمع ساعت و دقیقه اعشاری با دقت 10 رقم اعشار

        return $decimalHours;
    }
    function convertMinutesToHoursMinutes($minutes) {
        if ($minutes < 0) {
            return ['hours' => 0, 'minutes' => 0,'second' => 0];
        }

        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;
        $minutesDecimal = $remainingMinutes / 60;
        return ['hours' => $hours, 'minutes' => $remainingMinutes,'second' => round($minutesDecimal,1)];
    }


    public function mount()
    {
        $this->ab_histoty=ab_histoty::query()->find(request('ab_id'));
        if (isset($this->ab_histoty)){
            $pieces = Piece::query()
                ->where('owner_id', SessionManager::getOwnerId())
                ->get();
        $this->HourSum = Owner::query()->find(SessionManager::getOwnerId())->HourSum;

        $this->hole=Hole::query()->find(SessionManager::getHoleId());
        $sum_area_pieces=$pieces->sum('area');

        $max_piece_area=-1;

        foreach ($pieces as $i => $piece) {
            $ab = AbPieces::query()
                ->where('piece_id', $piece->id)
                ->where('ab_id', $this->ab_histoty->id)
                ->latest()->first();

            $this->abs_time[$i]['Name'] = $piece->Name;
            $this->abs_time[$i]['piece_area'] = $piece->area;
            $this->abs_time[$i]['piece_id'] = $piece->id;
            $this->abs_time[$i]['second'] = 0;
            $this->abs_time[$i]['minutes'] = 0;
            $this->abs_time[$i]['hour'] = 0;
            $this->abs_time[$i]['decimaltime'] =0;


            if ($max_piece_area<$this->abs_time[$i]['piece_area'])
                $max_piece_area=$this->abs_time[$i]['piece_area'];

            if (isset($ab)){
                $hoursDecimal = $ab['sumHour'];
                $time=$this->convertMinutesToHoursMinutes($hoursDecimal*60);
                $this->sum_second+=$time['second'];

                $this->abs_time[$i]['second'] = $time['second'];
                $this->abs_time[$i]['minutes'] = $time['minutes'];
                $this->abs_time[$i]['hour'] = $time['hours'];
                $this->abs_time[$i]['decimaltime'] =$this->hoursMinutesToDecimal($this->abs_time[$i]['hour'],$this->abs_time[$i]['minutes']);

            }
        }


        $time_second=$this->convertMinutesToHoursMinutes($this->sum_second/60);
        if ($time_second['minutes']){
            $piece_areas = array_column($this->abs_time, 'piece_area');
            $max_key = array_search($max_piece_area, $piece_areas);

            $time=$this->convertMinutesToHoursMinutes(($this->abs_time[$max_key]['hour']*60)+($this->abs_time[$max_key]['minutes']+$time_second['minutes']));
            $this->abs_time[$max_key]['minutes']=$time['minutes'];
            $this->abs_time[$max_key]['hour']=$time['hours'];
            $this->abs_time[$max_key]['decimaltime'] =$this->hoursMinutesToDecimal($this->abs_time[$max_key]['hour'],$this->abs_time[$max_key]['minutes']);

            $this->sum_second=$time_second['second'];
        }
        $defer=$this->HourSum-array_sum(array_column($this->abs_time, 'decimaltime'));
        if ($defer){

            $piece_areas = array_column($this->abs_time, 'piece_area');
            $max_key = array_search($max_piece_area, $piece_areas);

            $hoursDecimal=$defer+$this->abs_time[$max_key]['decimaltime'];
            $time=$this->convertMinutesToHoursMinutes($hoursDecimal*60);

            $this->sum_second-=$this->abs_time[$max_key]['second'];

            $this->sum_second+=$time['second'];


            $this->abs_time[$max_key]['second'] = $time['second'];

            $this->abs_time[$max_key]['minutes'] = $time['minutes'];
            $this->abs_time[$max_key]['hour'] = $time['hours'];
            $this->abs_time[$max_key]['decimaltime'] =$this->hoursMinutesToDecimal($this->abs_time[$max_key]['hour'],$this->abs_time[$max_key]['minutes']);


        }
        }


    }
    public function updated()
    {
        $this->validate();
    }

    public function store()
    {

        $this->validate();
        $AbdehiParvaneh=$this->hole->AbdehiParvaneh;


        foreach ($this->abs_time as $i => $adb)
        {
            $this->abs_time[$i]['decimaltime']=$this->hoursMinutesToDecimal($this->abs_time[$i]['hour'],$this->abs_time[$i]['minutes']);
        }

        $sum_decimaltime = round(array_sum(array_column($this->abs_time, 'decimaltime')),3);

        if ($sum_decimaltime!=$this->HourSum){
            //dd($this->abs_time,$sum_decimaltime,$this->HourSum);
            session()->flash('error', 'جمع ساعات آبیاری تقسیم شده با مجموع ساعات آبیاری شما برابر نیست.');

        } else {
            if (!$AbdehiParvaneh) {
                session()->flash('AbdehiParvaneh', 'آبدهی چاه شما ثبت نشده لطفا به پشتیبانی اطلاع دهید.(درحال حاضر امکان تقسیم آب برای شما فراهم میباشد)');
            }
            foreach ($this->abs_time as $ab_time) {


                $ab = AbPieces::query()
                    //->where('is_defulat', 1)
                    ->where('ab_id', $this->ab_histoty->id)
                    ->where('piece_id', $ab_time['piece_id'])
                    ->latest()->first();

                if (isset($ab)) {

                    $ab->update([
                        'sumHour' => $ab_time['decimaltime'],
                        'sumAb' => $ab_time['decimaltime'] * $AbdehiParvaneh * 3600,
                        'date' => $this->ab_histoty->Created_at,
                        'time' => $this->ab_histoty->time,

                    ]);

                }
//                else{
//                    AbPieces::query()->create([
//                        'ab_id' => $this->ab_histoty->id,
//                        'piece_id' => $ab_time['piece_id'],
//                        'sumHour' => $ab_time['decimaltime'],
//                        'sumAb' => $ab_time['decimaltime'] * $AbdehiParvaneh * 3600,
//                        'date' => $this->ab_histoty->Created_at,
//                        'time' => $this->ab_histoty->time,
//                    ]);
//                }
                }
            }
            session()->flash('success', 'مجموع ساعات آبیاری با موفقیت ثبت شد.');
//            sleep(30);
            $this->redirect(url('/owner/division_ab'));


    }


    public function render()
    {
        return view('livewire.owner.forms.add-division-ab', [
            'pieces' => Piece::query()->where('owner_id', SessionManager::getOwnerId())->get(),
            'abs_time' => $this->abs_time,
            'hole' => Hole::query()->find(SessionManager::getHoleId()),

        ])->layout('layouts.tailwind-owner');
    }

    protected function getRules()
    {

        foreach ($this->abs_time as $i => $ab) {
            $rules["abs_time.$i.piece_id"] = "required|numeric";
            $rules["abs_time.$i.hour"] = "required|numeric";
            $rules["abs_time.$i.decimaltime"] = "required";
            $rules["abs_time.$i.minutes"] = "required|numeric|min:0|max:59";
        }

        return $rules;
    }

//    public $addHour = 0;
//    public $abs_time = [];
//    public $ab_history;
//
//    public $piece_ids;
//    public $update = 0;
//    protected $listeners = ['Received'];
//
//    public function mount(ab_histoty $ab_histoty)
//    {
//        $pieces = Piece::query()->where('owner_id', SessionManager::getOwnerId())->get();
//        foreach ($pieces as $i => $piece) {
//            $this->abs_time[$i]['piece_id'] = $piece->id;
//        }
//
//
//        $this->ab_history = ab_histoty::query()->where('oid', SessionManager::getOwnerId())->find($ab_histoty->id);
//
//        $abPieces = $this->ab_history->abPieces;
//
//        if ($this->ab_history->hasDivisionedPieces()) {
//            $sum = 0;
//            foreach ($abPieces as $key => $ab) {
//                $this->abs_time[$key]['hour'] = $ab->sumHour;
//                $this->abs_time[$i]['piece_id'] = $ab->piece_id;
//                $sum += $ab->sumHour;
//            }
//            $this->addHour = $sum - Owner::query()->find(SessionManager::getOwnerId())->HourSum;
//        }
//
//    }
//
//    public function personalListPrint()
//    {
//        return Owner::query()->where('id', SessionManager::getOwnerId())->first()->toArray();
//    }
//
//    public function updated()
//    {
//        $this->validate();
//    }
//
//    public function store()
//    {
//        $this->validate();
//
//        $AbdehiParvaneh = Owner::query()->select('owners.id as oid', 'holes.id as id', 'holes.AbdehiParvaneh as AbdehiParvaneh', 'Habbeh', 'holes.Name as hName', 'Scan_Nafaghe_Is_Ok')->where('Mobile1', Auth::user()->mobile)->join('holes', 'holes.id', '=', 'owners.hid')->get()[0]['AbdehiParvaneh'];
//
//
//        if (!$this->ab_history) {
//            session()->flash('error', 'آب مورد تظر یافت نشد.');
//        }
//
//        if ($this->update != 1)
//            if (AbPieces::query()->where('ab_id', $this->ab_history->id)->count() > 0) {
//                session()->flash('error', 'تقسیم آبیاری قبلا ثبت شده است.');
//            }
//
//        $sumhours = 0;
//
//        foreach ($this->abs_time as $key => $ab_time)
//            $sumhours += $ab_time['hour'];
//
//        $sum = Owner::query()->find(SessionManager::getOwnerId())->HourSum + $this->addHour;
//
//        if ($sumhours != $sum) {
//            session()->flash('error', 'جمع ساعات آبیاری درست نیست.');
//            /*        }else{
//                        if ($this->update != 1) {
//                            foreach ($this->abs_time as $ab_time) {
//                                AbPieces::create([
//                                    'piece_id' => $ab_time['piece_id'],
//                                    'ab_id' => $this->ab_history->id,
//                                    'sumHour' => $ab_time['hour'],
//                                    'sumAb' => $ab_time['hour'] * $AbdehiParvaneh * 3600,
//                                    'date' => explode(' ', $this->ab_history->Created_at)[0],
//                                ]);
//                            }*/
//        } else {
//            foreach ($this->abs_time as $ab_time) {
//                $ab = AbPieces::query()->where('piece_id', $ab_time['piece_id'])
//                    ->where('ab_id', $this->ab_history->id)->first();
//                if (isset($ab)) {
//                    $ab->update([
//                        'piece_id' => $ab_time['piece_id'],
//                        'ab_id' => $this->ab_history->id,
//                        'sumHour' => $ab_time['hour'],
//                        'sumAb' => $ab_time['hour'] * $AbdehiParvaneh * 3600,
//                    ]);
//                } else {
//                    AbPieces::create([
//                        'piece_id' => $ab_time['piece_id'],
//                        'ab_id' => $this->ab_history->id,
//                        'sumHour' => $ab_time['hour'],
//                        'sumAb' => $ab_time['hour'] * $AbdehiParvaneh * 3600,
//                    ]);
//                }
//            }
//        }
//
//
//        $this->redirect(url('/owner/division_ab'));
//    }
//
//    public function Received()
//    {
//
//
//        if (!$this->ab_history)
//            session()->flash('error', 'آب مورد تظر یافت نشد.');
//
//
//        $this->ab_history->update(['recived_ab' => 0]);
//
//        $this->redirect(url('/owner/division_ab'));
//    }
//
//    public function render()
//    {
//        return view('livewire.owner.forms.add-division-ab', [
//            'pieces' => Piece::query()->where('owner_id', SessionManager::getOwnerId())->get(),
//            'ab_history' => $this->ab_history,
//            'hole' => Hole::query()->find(SessionManager::getHoleId()),
//            'HourSum' => Owner::query()->find(SessionManager::getOwnerId())->HourSum,
//
//        ])->layout('layouts.tailwind-owner');
//    }
//
//    protected function getRules()
//    {
//
//        $pieces = Piece::query()->where('owner_id', SessionManager::getOwnerId())->get();
//        foreach ($pieces as $i => $piece) {
//            $rules["abs_time.$i.piece_id"] = "required|numeric";
//            $rules["abs_time.$i.hour"] = "required|numeric";
//        }
//
//        return $rules;
//    }
}
