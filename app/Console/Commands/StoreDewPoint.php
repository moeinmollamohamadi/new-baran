<?php

namespace App\Console\Commands;

use App\Models\DewPoint;
use App\Models\Hole;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Kavoshgaran\DewPoint\DewPointCalculator;

class StoreDewPoint extends Command
{
    protected $signature = 'store:dew_point';
    protected $description = 'Command description';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        foreach (Hole::query()->cursor() as $hole) {

            $today_start_timestamp = today()->setTime(0, 0)->timestamp;

            for ($i = 0; $i < 24; $i++) {
                $this->calculateAndStore($hole['id'], $today_start_timestamp + (3600 * $i));
            }
        }

        //fix null timestamps
        foreach (DewPoint::query()->whereNull('timestamp')->cursor() as $dew) {
            $dew->update(['timestamp' => Carbon::parse('created_at')->timestamp]);
        }

        return 0;
    }

    private function calculateAndStore($hole_id, $timestamp)
    {
        $dewPoint = DewPointCalculator::calculate($hole_id, $timestamp);

        if ($dewPoint->hasError()) return;

        $value = $dewPoint->getValue()->getTemperature();

        if ($value) DewPoint::query()
            ->create([
                'hole_id' => $hole_id,
                'timestamp' => $timestamp,
                'value' => $value,
            ]);
    }
}
