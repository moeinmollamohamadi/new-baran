<?php

namespace App\Console\Commands;

use App\Models\Hole;
use App\Models\Owner;
use Illuminate\Console\Command;

class checkWind extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Wind:Alert';


    protected $description = 'Check all holes with api sms when wind is high';


    public function __construct()
    {
        parent::__construct();
    }


    public function handle()
    {
        $allHoles = Hole::all();


        foreach ($allHoles as $hole) {

            $high_wind = false;
            $hName = $hole->Name;
            $wind = null;
            $dt = null;

            for ($i = 0; $i <= 12; $i++) {

                $dt = now()->addHours($i);
                $wind =$hole->forecastHourly($dt->toDateTimeImmutable())['wind_speed'];

                if ($wind > 15) {
                    $high_wind = true;
                    break;
                }
            }

            if ($high_wind) {

                $ownerHoles = Owner::query()->where("hid", $hole->id)->get();

                foreach ($ownerHoles as $owner) {

                    $text = "بر اساس آخرین پیشبینی  ";
                    $text .= " سرعت باد در ایستگاه ";
                    $text .= "$hName";
                    $text .= " در ساعت";
                    $text .= "{$dt->format('H')}";
                    $text .= ",";
                    $text .= "{$wind}";
                    $text .= "کیلومتر بر ساعت است";

                    sendSMS([$owner->Mobile1], $text);
                }
            }
        }

    }
}
