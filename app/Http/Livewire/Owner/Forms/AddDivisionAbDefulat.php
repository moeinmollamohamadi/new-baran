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
use Carbon\CarbonInterval;

class AddDivisionAbDefulat extends Component
{
    public $addHour = 0;
    public $HourSum = 0;
    public $hole ;
    public $sum_second ;
    public $session ;
    public $abs_time = [];
    protected $listeners = ['setAbiariTime','AiDivisionDefult'];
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

        $this->HourSum = Owner::query()->find(SessionManager::getOwnerId())->HourSum;

        $this->hole=Hole::query()->find(SessionManager::getHoleId());

        $this->divideByHistory();
    }
    public function divideByArea()
    {
        $pieces = Piece::query()
            ->where('owner_id', SessionManager::getOwnerId())
            ->get();

        $sum_area_pieces = $pieces->sum('area');

        $max_piece_area = -1;

        $this->abs_time = [];
        $this->sum_second = 0;

        foreach ($pieces as $i => $piece) {

            $this->abs_time[$i]['Name'] = $piece->Name;
            $this->abs_time[$i]['piece_area'] = $piece->area;
            $this->abs_time[$i]['piece_id'] = $piece->id;

            if ($max_piece_area < $this->abs_time[$i]['piece_area']) {
                $max_piece_area = $this->abs_time[$i]['piece_area'];
            }


            // فقط تقسیم بر اساس مساحت
            $hoursDecimal = ($piece->area / $sum_area_pieces) * $this->HourSum;

            $time = $this->convertMinutesToHoursMinutes($hoursDecimal * 60);

            $this->sum_second += $time['second'];

            $this->abs_time[$i]['second'] = $time['second'];
            $this->abs_time[$i]['minutes'] = $time['minutes'];
            $this->abs_time[$i]['hour'] = $time['hours'];

            $this->abs_time[$i]['decimaltime'] =
                $this->hoursMinutesToDecimal(
                    $this->abs_time[$i]['hour'],
                    $this->abs_time[$i]['minutes']
                );
        }


        // اصلاح اختلاف زمان روی بزرگترین باغ
        $time_second = $this->convertMinutesToHoursMinutes($this->sum_second / 60);

        if ($time_second['minutes']) {

            $piece_areas = array_column($this->abs_time, 'piece_area');
            $max_key = array_search($max_piece_area, $piece_areas);

            $time = $this->convertMinutesToHoursMinutes(
                ($this->abs_time[$max_key]['hour'] * 60) +
                ($this->abs_time[$max_key]['minutes'] + $time_second['minutes'])
            );

            $this->abs_time[$max_key]['minutes'] = $time['minutes'];
            $this->abs_time[$max_key]['hour'] = $time['hours'];

            $this->abs_time[$max_key]['decimaltime'] =
                $this->hoursMinutesToDecimal(
                    $this->abs_time[$max_key]['hour'],
                    $this->abs_time[$max_key]['minutes']
                );

            $this->sum_second = $time_second['second'];
        }


        // اصلاح اختلاف نهایی
        $defer = $this->HourSum - array_sum(array_column($this->abs_time, 'decimaltime'));

        if ($defer) {

            $piece_areas = array_column($this->abs_time, 'piece_area');
            $max_key = array_search($max_piece_area, $piece_areas);

            $hoursDecimal = $defer + $this->abs_time[$max_key]['decimaltime'];

            $time = $this->convertMinutesToHoursMinutes($hoursDecimal * 60);

            $this->sum_second -= $this->abs_time[$max_key]['second'];
            $this->sum_second += $time['second'];

            $this->abs_time[$max_key]['second'] = $time['second'];
            $this->abs_time[$max_key]['minutes'] = $time['minutes'];
            $this->abs_time[$max_key]['hour'] = $time['hours'];

            $this->abs_time[$max_key]['decimaltime'] =
                $this->hoursMinutesToDecimal(
                    $this->abs_time[$max_key]['hour'],
                    $this->abs_time[$max_key]['minutes']
                );
        }
    }
    public function divideByHistory()
    {
        $pieces = Piece::query()->where('owner_id', SessionManager::getOwnerId())->get();
        $this->abs_time = [];
        $this->sum_second = 0;

        foreach ($pieces as $i => $piece) {

            $ab = AbPieces::query()
                ->where('piece_id', $piece->id)
                ->where('is_defulat', 1)
                ->latest()
                ->first();

            // اگر پیشینه برای باغ وجود نداشت
            if (!$ab) {
                $this->divideByArea();
                return false;
            }

            $time = $this->convertMinutesToHoursMinutes($ab->sumHour * 60);

            $this->sum_second += $time['second'];

            $this->abs_time[$i] = [
                'Name' => $piece->Name,
                'piece_area' => $piece->area,
                'piece_id' => $piece->id,
                'second' => $time['second'],
                'minutes' => $time['minutes'],
                'hour' => $time['hours'],
                'decimaltime' => $this->hoursMinutesToDecimal(
                    $time['hours'],
                    $time['minutes']
                )
            ];
        }

        return true;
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
                    ->where('is_defulat', 1)
                    ->where('ab_id', null)
                    ->where('piece_id', $ab_time['piece_id'])
                    ->latest()->first();
                if (isset($ab)) {

                    $ab->update([
                        'sumHour' => $ab_time['decimaltime'],
                        'sumAb' => $ab_time['decimaltime'] * $AbdehiParvaneh * 3600,
                    ]);
                } else {
                    AbPieces::query()
                        ->where('piece_id', $ab_time['piece_id'])
                        ->update([
                            'is_defulat'=>0,
                        ]);

                    AbPieces::create([
                        'piece_id' => $ab_time['piece_id'],
                        'ab_id' => null,
                        'is_defulat' => 1,
                        'sumHour' => $ab_time['decimaltime'],
                        'sumAb' => $ab_time['decimaltime'] * $AbdehiParvaneh * 3600,
                    ]);


                }
            }
            session()->flash('success', 'مجموع ساعات آبیاری با موفقیت ثبت شد.');
//            sleep(30);
            $this->redirect(url('/owner/division_ab'));

        }
    }


    public function render()
    {
        return view('livewire.owner.forms.add-division-ab-defulat', [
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

}
