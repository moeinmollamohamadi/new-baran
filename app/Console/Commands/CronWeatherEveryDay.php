<?php

namespace App\Console\Commands;

use App\Jobs\Calls\CallFullWeather;
use App\Models\Hole;
use App\Models\Owner;
use Illuminate\Console\Command;

class CronWeatherEveryDay extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Call:WeatherEveryDay';


    protected $description = 'Send Weather On 14:05 ///before this not need update weather becuase sended';


    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $holes = Hole::query()->where('Dev_Id', '!=', null)->get();
        foreach ($holes as $hole) {
            $hid = $hole->id;
            $owners = $this->owners($hid);
            //->where() todo:add nafaghe taayid
            foreach ($owners as $owner) {
                // todo rewrite
                dispatch(new CallFullWeather($owner, $hole));
            }


        }
    }

    public function owners($hid)
    {

        $owners = Owner::query()->where('hid', $hid)
            ->where('Is_Active_Call', '1')
            ->where(function ($query) {
                $query->where('Call_Start_Time', null)
                    ->orwhere(function ($query) {
                        $time_now = date("H:i:s");
                        $query->where('Call_Start_Time', "<=", $time_now)
                            ->where('Call_End_Time', ">=", $time_now);
                    });
            })
            ->get();

        return $owners;
    }
}
