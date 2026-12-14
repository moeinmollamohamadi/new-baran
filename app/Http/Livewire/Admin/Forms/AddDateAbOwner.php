<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\ab_histoty;
use App\Models\AbPieces;
use App\Models\Hole;
use App\Models\Owner;
use App\Models\Piece;
use Kavoshgaran\Session\SessionManager;
use Livewire\Component;
use Hekmatinasser\Verta\Verta;
class AddDateAbOwner extends Component
{
    public $owner;
    public $hole;

    public $addHour = 0;
    public $HourSum = 0;
    public $sum_second ;
    public $session ;
    public $abs_time = [];
    public $arry = [];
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

    public function divideByArea()
    {
        $pieces = Piece::query()
            ->where('owner_id', $this->owner->id)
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
        $pieces = Piece::query()->where('owner_id', $this->owner->id)->get();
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

    public function mount(Owner $owner)
    {
        $this->owner = $owner;
        $this->hole=$owner->hole;

        $this->HourSum = $this->owner->HourSum;

        $this->divideByHistory();
        $this->arry=$this->getIrrigationSchedule($this->owner->DateAbBadi,$this->owner->PriodDay,$this->owner->HourSum);


    }
    public function getIrrigationSchedule($dateAbBadi, $periodDay, $hourSum)
    {
        if (!$dateAbBadi || $periodDay <= 0 || $hourSum <= 0) {
            return [];
        }

        // تبدیل تاریخ میلادی دیتابیس به تاریخ شمسی
        $dateAbBadi = Verta::instance(
            \Carbon\Carbon::parse($dateAbBadi)
        );

        // سال و ماه شمسی
        $year = $dateAbBadi->year;
        $month = $dateAbBadi->month;

        // تعیین سال آبی
        $startYear = $month >= 7 ? $year : $year - 1;

        // اول مهر سال آبی
        $startDate = Verta::createJalali($startYear, 7, 1, 0, 0, 0);

        $result = [];

        $currentDate = clone $dateAbBadi;

        while (true) {

            // توقف در صورت رسیدن به قبل از اول مهر
            if (
                $currentDate->year < $startDate->year ||
                (
                    $currentDate->year == $startDate->year &&
                    $currentDate->month < $startDate->month
                ) ||
                (
                    $currentDate->year == $startDate->year &&
                    $currentDate->month == $startDate->month &&
                    $currentDate->day < $startDate->day
                )
            ) {
                break;
            }

            $startIrrigation = clone $currentDate;

            $endIrrigation = (clone $startIrrigation)->addMinutes(
                (int) round($hourSum * 60)
            );

            $result[] = [
                'StartDate' => $startIrrigation->format('Y/m/d H:i'),
                'EndDate' => $endIrrigation->format('Y/m/d H:i'),
                'HourSum' => $hourSum,
                'abs_time' => $this->abs_time,
            ];

            // رفتن به نوبت قبلی
            $currentDate = (clone $currentDate)->subDays((int) $periodDay);
        }

        return array_reverse($result);
    }
    protected function getMessages()
    {
        return [
            'arry.*.abs_time.*.minutes.required' => 'خالی نبودن دقیقه الزامی میباشد.',
            'arry.*.abs_time.*.hour.required' => 'خالی نبودن ساعت الزامی میباشد.',
        ];
    }
    protected function getRules()
    {
        $rules = [];

        foreach ($this->arry as $j => $arr) {

            foreach ($arr['abs_time'] as $i => $item) {

                $rules["arry.$j.abs_time.$i.piece_id"] = "required|numeric";

                $rules["arry.$j.abs_time.$i.hour"] = "required|numeric|min:0";

                $rules["arry.$j.abs_time.$i.decimaltime"] = "required";

                $rules["arry.$j.abs_time.$i.minutes"] = "required|numeric|min:0|max:59";
            }
        }

        return $rules;
    }
    public function store()
    {
        $this->validate();
        $AbdehiParvaneh=$this->hole->AbdehiParvaneh;

        foreach ($this->arry as $j => $a) {
            foreach ($a['abs_time'] as $i => $item) {
                $value = $this->hoursMinutesToDecimal($item['hour'], $item['minutes']);
                $this->arry[$j]['abs_time'][$i]['decimaltime'] = $value;
            }
        }

        foreach ($this->arry as $j => $arr) {
            $sum_decimaltime = round(array_sum(array_column($arr['abs_time'], 'decimaltime')),3);


            if ($sum_decimaltime!=$this->HourSum){
                session()->flash('error'.$j, 'جمع ساعات آبیاری تقسیم شده با مجموع ساعات آبیاری شما برابر نیست.');

            } else {

                if (!$AbdehiParvaneh) {
                    session()->flash('AbdehiParvaneh', 'آبدهی چاه شما ثبت نشده لطفا به پشتیبانی اطلاع دهید.(درحال حاضر امکان تقسیم آب برای شما فراهم میباشد)');
                }


                $ab_histori_check = ab_histoty::query()
                    ->where('oid', $this->owner->id)
                    ->where('time', Verta::parse($arr['StartDate'])->formatGregorian('H:i:s'))
                    ->where('Created_at', Verta::parse($arr['StartDate'])->datetime())
                    ->latest()->first();

                if (!$ab_histori_check){
                    $date = Verta::parse($arr['StartDate'])->datetime();
                    $ab_history = ab_histoty::query()
                        ->create([
                            'oid' => $this->owner->id,
                            'recived_ab' => 1,
                            'time' =>  Verta::parse($arr['StartDate'])->formatGregorian('H:i:s'),
                            'Created_at' => $date,
                            'Updated_at' => $date,
                        ]);
                    //save
                    foreach ($a['abs_time'] as $i => $item) {

                        $ab = AbPieces::query()
                            ->where('is_defulat', 1)
                            ->where('ab_id', $ab_history->id)
                            ->where('piece_id', $item['piece_id'])
                            ->latest()->first();

                        if (isset($ab)) {

                            $ab->update([
                                'sumHour' => $item['decimaltime'],
                                'sumAb' => $item['decimaltime'] * $AbdehiParvaneh * 3600,
                                'Created_at' => $date,
                                'Updated_at' => $date,

                            ]);
                        } else {
                            AbPieces::query()
                                ->where('piece_id', $item['piece_id'])
                                ->update([
                                    'is_defulat'=>0,
                                ]);

                            AbPieces::create([
                                'piece_id' => $item['piece_id'],
                                'ab_id' => $ab_history->id,
                                'is_defulat' => 1,
                                'sumHour' => $item['decimaltime'],
                                'sumAb' => $item['decimaltime'] * $AbdehiParvaneh * 3600,
                                'Created_at' => $date,
                                'Updated_at' => $date,

                            ]);


                        }
                    }
                }
        }
            session()->flash('success', 'مجموع ساعات آبیاری با موفقیت ثبت شد.');
            $this->redirectRoute('nAdmin.owners');
        }

    }

    public function render()
    {
        return view('livewire.admin.forms.add-date-ab-owner',[
            'hole' => $this->hole,

        ])->layout('layouts.tailwind-admin');
    }
}
