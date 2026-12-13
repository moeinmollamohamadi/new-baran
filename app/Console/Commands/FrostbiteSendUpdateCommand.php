<?php

namespace App\Console\Commands;

use App\Models\Hole;
use Illuminate\Console\Command;

class FrostbiteSendUpdateCommand extends Command
{
    protected $signature = 'frostbite:send-update-cmd';
    protected $description = 'Send St1 sms for sarma zadegi scheduled';


    public function __construct()
    {
        parent::__construct();
    }


    public function handle()
    {
        Hole::select('id', 'GpsX', 'GpsY', 'Zone', 'lat', 'lon')->chunk(100, function ($holes) {
            foreach ($holes as $hole) {

//                $sunset = Sun::getSunsetTimeStamp(date('Y-m-d'), $hole->lat, $hole->lon) + 3600 + 3600;

                $cachekey = "kernel-scheduling-sarmazadegi-st1-once-key-for-hole-" . $hole['id'];

//                if (time() > $sunset && !cache($cachekey, false)) {
                if (!cache($cachekey, false)) {

                    cache([$cachekey => true], (11 * 60) + 58); // ttl is 11 hour and 58 minutes

                    sendSMS($hole->HoleMobile, "st1?-sf", false);

                    $hole->update(['ReadCommandRunning' => 1]);
                }
            }
        });
    }
}
