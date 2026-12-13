<?php

namespace App\Jobs;

use App\Models\DataControlPump;
use App\Models\DeviceConfigHistory;
use App\Models\DevicesControlPump;
use App\Models\Hole;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;

class HoleForecastHourly implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    public function __construct($id)
    {
//        Cache::get("WeatherForecast:HoleForecastHourly:$id:CacheValue", []);

    }

    public function handle()
    {



    }
}
