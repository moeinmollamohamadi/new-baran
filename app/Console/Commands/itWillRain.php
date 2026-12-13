<?php

namespace App\Console\Commands;

use App\Models\Hole;
use App\Models\Owner;
use Illuminate\Console\Command;

class itWillRain extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Rain:Alert';


    protected $description = 'Check all holes with api sms when rain';


    public function __construct()
    {
        parent::__construct();
    }


    public function handle()
    {

        foreach (Hole::query()->cursor() as $hole) {

            $will_ir_rain = false;

            for ($i = 0; $i <= 12; $i++) {

                $dt = now()->addHours($i);
                $chance = (float) $hole->forecastHourly($dt->toDateTimeImmutable())['rain_chance'];

                if ($chance > 0.7) {
                    $will_ir_rain = true;
                    break;
                }
            }

            if ($will_ir_rain) {

                $ownerHoles = Owner::query()->where("hid", $hole->id)->get();

                foreach ($ownerHoles as $owner) {

                    $text = "امروز در ایستگاه {$hole->Name}
 احتمال بارش باران وجود دارد.";
                    sendSMS([$owner->Mobile1], $text);
                }
            }
        }

    }
}
