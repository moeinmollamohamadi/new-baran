<?php

namespace App\Jobs\Calls;

use App\Models\Hole;
use App\Models\HoleSumTemp;
use App\Models\Owner;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CallFullWeather implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $mobile;
    protected $text;

    public function __construct(Owner $sender_owner, Hole $hole)
    {
        $this->mobile = $sender_owner->Mobile1;

        $text = ' با سلام ';

        $text .= " اِمروزْ ";

        $date = Carbon::parse(date("Y-m-d"));

        $persian = verta($date)->formatJalaliDate();

        $date2 = today()->addDay();

        $start_date = HoleSumTemp::query()
            ->where('hid', $hole->id)
            ->orderBy('Date')
            ->first()['Date'] ?? date('Y-m-d');

        $start = Carbon::parse($start_date);

        if ($start->month <= 9 && $start->day <= 23 && $start->year <= ((int)date("Y")) - 1) {

            $today = verta();

            $start = verta()->setDate($today->year - 1, 7, 1)->timestamp;
            $date1 = Carbon::parse($start)->subDay();
        } else {
            $date1 = Carbon::parse($start_date)->subDay();
        }

        $sum_high_temp = (int)HoleSumTemp::
        where([
            ['hid', $hole->id],
            ['is_High', '1'],
        ])->whereBetween('Date', array($date1->toDateString(), $date2->toDateString()))->sum('sumday');


        $text .= $persian . "هَم اَکنون  دَمایِ  هَوا دَرحَوالیِ ایستگاه " . $hole['Name'] . " " . $hole['LastTemp'] . "دَرَجه یِ سانتی گِراد و رطوبت هوا "
            . $hole['LastRotobat'] . " " . "درصد و سرعت باد " . $hole['LastWindSpeed'] . " میباشد." . "همچنین جهت باد از شمال به جنوب و مجموع گرمای بالای 37 درجه " . $this->timer($sum_high_temp) . " گزارش شده است.";
        $text .= " گروه کاوشگران آب و هواشناسی رفسنجان";
        $this->text = $text;

    }

    public function HoleAtribPrint($hole)
    {
        return $personal = Hole::query()->where('id', $hole)->first()->toArray();
    }

    public function timer($job)
    {
        if ($job > 60) {
            $hours = floor($job / 60); // No. of mins/60 to get the hours and round down
            $mins = $job % 60; // No. of mins/60 - remainder (modulus) is the minutes
            return $hours . " ساعت " . $mins . " دقیقه ";
        } else {
            return $job . " دقیقه ";
        }

    }

    public function handle()
    {
        sendCall($this->text, $this->mobile);
    }
}
