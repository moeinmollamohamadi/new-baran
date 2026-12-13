<?php

namespace App\Http\Controllers\Api;

use App\Events\Device\AcPumpSwinged;
use App\Events\Device\AcSwinged;
use App\Events\Device\AcTurnedOff;
use App\Events\Device\AcPumpTurnedOn;
use App\Events\Device\AcTurnedOn;
use App\Events\Device\FullWaterLevelDetected;
use App\Events\Device\LowWaterLevelDetected;
use App\Events\Device\MaxLightDetected;
use App\Events\Device\MaxPressureDetected;
use App\Events\Device\MaxRadiationDetected;
use App\Events\Device\MaxRotobatDetected;
use App\Events\Device\MaxTempDetected;
use App\Events\Device\MaxWindSpeedDetected;
use App\Events\Device\MinBatteryChargeDetected;
use App\Events\Device\MinBatteryChargeDetectedPump;
use App\Events\Device\MinSimCreditDetected;
use App\Events\Device\MinSoilHumidityDetected;
use App\Events\Device\PumpTurnedOff;
use App\Events\Device\PumpTurnedOn;
use App\Events\Device\AcPumpTurnedOff;
use App\Events\Device\RainBeginDetected;
use App\Events\Device\RainDetected;
use App\Events\Device\RainEndDetected;
use App\Events\Device\RepairTurnedOff;
use App\Events\Device\RepairTurnedOn;
use App\Events\Device\TempRange0to7Detected;
use App\Events\Device\TempUnderZeroDetected;
use App\Events\Device\UnauthorizedEntryDetected;
use App\Events\Device\UnderZeroTempSoil;
use App\Events\Device\WindChangeDirection;
use App\Http\Controllers\Controller;
use App\Jobs\SendConfig;
use App\Models\Config;
use App\Models\DataControlPump;
use App\Models\DevicesControlPump;
use App\Models\DevicesSoilmoisture;
use App\Models\DevicesWaterLevel;
use App\Models\Hole;
use Carbon\Carbon;
use DateTimeImmutable;
use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class LumenEventController extends Controller
{
    const HALF_A_DAY_CACHE_TTL = 1 * 12 * 60 * 60;

    public function validateAPIKey()
    {
        $keys = Config::where('key', 'token')->pluck('value')->toArray();
        if (! in_array(request('key', ''), $keys)) {
            abort(403, 'Wrong Api Key');
        }
    }

    public function sendSMS($key, $mobile, $text)
    {
        $this->validateAPIKey();
//        $hole=\App\Models\Hole::query()->find($hole_id);
//        if ($hole){

            sendSMS($mobile, $text,false);

            return response('ok');
//        }else{
//            return response('isnot device controlpump');
//        }


    }

    public function pompOff($key, $hole_id )
    {
        $this->validateAPIKey();
        $hole=\App\Models\Hole::query()->find($hole_id);
        $device=DevicesControlPump::query()->where('hole_id',$hole->id)->first();
        if ($device && $hole) {

            $key = __METHOD__ . ':cachePumpOff:' . $hole->id . ':' . $device->id;

            if (Cache::add($key, true, now()->addSeconds(600))) {
                event(new PumpTurnedOff(
                    $hole->Dev_Id,
                    $device->id,
                    new DateTimeImmutable('now')
                ));
            }

            return response('ok');

        } else {
            return response('isnot device controlpump');
        }



    }

    public function pompOn($key, $hole_id )
    {
        $this->validateAPIKey();
        $hole=\App\Models\Hole::query()->find($hole_id);

        $pump=DevicesControlPump::query()->where('hole_id',$hole->id)->first();
        $lastOff = DataControlPump::query()
            ->where('pump_id', $pump->id)
            ->where('status', 0)
            ->orderBy('created_at', 'desc')
            ->first();

        $time=null;
        $createdTimestamp=null;
        if ($lastOff)
        {
            $createdAt = Carbon::parse($lastOff->created_at);

            // زمان ایجاد رکورد به صورت timestamp
            $createdTimestamp = $createdAt->timestamp;

            $time = $createdAt->diff(Carbon::now())->format('%H:%I:%S ');
        }

        $identifier = __METHOD__ . 'cachpompOn'. $hole->id . '@' . $pump->id;
        try {
            $this->oneTimeLimiter($identifier, 600, function () use ($pump,$hole,$createdTimestamp,$time) {

                if ($pump){
                    event(new PumpTurnedOn($hole['Dev_Id'],$pump->id,$createdTimestamp,$time, new DateTimeImmutable('now')));

                    return response('ok');
                }else{
                    return response('isnot device controlpump');
                }
            });
        } catch (Exception $e) {
            Log::error($e->getMessage(), $e->getTrace());
        }

    }

    public function acpompOff($key, $hole_id )
    {
        $this->validateAPIKey();
        $hole=\App\Models\Hole::query()->find($hole_id);

        $device=DevicesControlPump::query()->where('hole_id',$hole->id)->first();
        if ($device&&$hole){

            event(new AcPumpTurnedOff($device->id,$hole->id, new DateTimeImmutable('now')));

            return response('ok');
        }else{
            return response('isnot device controlpump');
        }

    }

    public function acpompOn($key, $hole_id )
    {
        $this->validateAPIKey();
        $hole=\App\Models\Hole::query()->find($hole_id);

        $device=DevicesControlPump::query()->where('hole_id',$hole->id)->first();
        if ($device&&$hole){

            event(new AcPumpTurnedOn($device->id,$hole->id, new DateTimeImmutable('now')));

             return response('ok');
        }else{
            return response('isnot device controlpump');
        }

}
    public function acOff($key, $hole_id )
    {
        $this->validateAPIKey();
        $hole=\App\Models\Hole::query()->find($hole_id);
        if ($hole){

            event(new AcTurnedOff($hole['Dev_Id'], new DateTimeImmutable('now')));

            return response('ok');
        }else{
            return response('isnot device controlpump');
        }

    }

    public function acOn($key, $hole_id )
    {
        $this->validateAPIKey();
        $hole=\App\Models\Hole::query()->find($hole_id);


        if ($hole){

            event(new AcTurnedOn($hole['Dev_Id'], new DateTimeImmutable('now')));

            return response('ok');
        }else{
            return response('isnot hole ');
        }

    }
    public function acPompSwing($key, $hole_id )
    {
        $this->validateAPIKey();
        $hole=\App\Models\Hole::query()->find($hole_id);

        $device=DevicesControlPump::query()->where('hole_id',$hole->id)->first();
        if ($device&&$hole){

            event(new AcPumpSwinged($device->id,$hole->id, new DateTimeImmutable('now')));

            return response('ok');
        }else{
            return response('isnot device controlpump');
        }
    }

    public function repairOff($key, $hole_id )
    {
        $this->validateAPIKey();
        $hole=\App\Models\Hole::query()->find($hole_id);
        event(new RepairTurnedOff($hole['Dev_Id'], new DateTimeImmutable('now')));

        return response('ok');
    }

    public function repairOn($key, $hole_id )
    {
        $this->validateAPIKey();
        $hole=\App\Models\Hole::query()->find($hole_id);
        event(new RepairTurnedOn($hole['Dev_Id'], new DateTimeImmutable('now')));

        return response('ok');
    }

    public function unauthorizedEntry($key, $hole_id )
    {
        $this->validateAPIKey();
        $hole=\App\Models\Hole::query()->find($hole_id);

        try {
            event(new UnauthorizedEntryDetected($hole['Dev_Id'], new DateTimeImmutable('now')));

        } catch (Exception $e) {
            Log::error($e->getMessage(), $e->getTrace());
        }

        return response('ok');
    }

    public function lowWaterLevel($key, $hole_id, $dev_id)
    {
        $this->validateAPIKey();
        $hole=\App\Models\Hole::query()->find($hole_id);

        $device=DevicesWaterLevel::query()
            ->where('hole_id',$hole->id)
            ->where('id',$dev_id)
            ->first();

        if ($device&&$hole){

            event(new LowWaterLevelDetected($device->id,$hole->id, new DateTimeImmutable('now')));

            return response('ok');
        }else{
            return response('isnot device WaterLevel');
        }
    }
    public function FullWaterLevel($key, $hole_id, $dev_id)
    {
        $this->validateAPIKey();
        $hole=\App\Models\Hole::query()->find($hole_id);

        $device=DevicesWaterLevel::query()
            ->where('hole_id',$hole->id)
            ->where('id',$dev_id)
            ->first();

        if ($device&&$hole){

            event(new FullWaterLevelDetected($device->id,$hole->id, new DateTimeImmutable('now')));

            return response('ok');
        }else{
            return response('isnot device WaterLevel');
        }
    }

    public function maxWind($key, $hole_id )
    {
        $this->validateAPIKey();
        $hole=\App\Models\Hole::query()->find($hole_id);
        $identifier = __METHOD__ . $hole['id'] . '@' . intval($hole['LastWindSpeed'] ?? '0');

        try {
            $this->oneTimeLimiter($identifier, self::HALF_A_DAY_CACHE_TTL, function () use ($hole) {

                event(new MaxWindSpeedDetected($hole['Dev_Id'], new DateTimeImmutable('now')));

                return true;
            });
        } catch (Exception $e) {
            Log::error($e->getMessage(), $e->getTrace());
        }

        return response('ok');
    }
    public function ChangeDirectionWind($key, $hole_id )
    {
        $this->validateAPIKey();
        $hole=\App\Models\Hole::query()->find($hole_id);
        $wind_direction=$hole->GetLastWindDegreesValue();
        if ($hole) {
            $identifier = __METHOD__ . $hole['id'] . '@' . $wind_direction;

            try {
                $this->oneTimeLimiter($identifier, self::HALF_A_DAY_CACHE_TTL, function () use ($hole) {

                    event(new WindChangeDirection($hole['Dev_Id'], $hole->id, new DateTimeImmutable('now')));
                });
            } catch (Exception $e) {
                Log::error($e->getMessage(), $e->getTrace());
            }

            return response('ok');
        }else{
            return response('isnot hole ');
        }
    }

    private function oneTimeLimiter($identifier, $ttl, $callback): void
    {
        cache()->remember(__NAMESPACE__ . __CLASS__ . $identifier, $ttl, $callback);
    }

    public function maxTemp($key, $hole_id)
    {
        $this->validateAPIKey();
        $hole=\App\Models\Hole::query()->find($hole_id);

        $identifier = __METHOD__ . $hole['id'];

        try {
            $this->oneTimeLimiter($identifier, self::HALF_A_DAY_CACHE_TTL, function () use ($hole) {

                event(new MaxTempDetected($hole['Dev_Id'], new DateTimeImmutable('now')));

                return true;
            });
        } catch (Exception $e) {
            Log::error($e->getMessage(), $e->getTrace());
        }

        return response('ok');
    }
    public function underZeroTemp($key, $hole_id )
    {
        $this->validateAPIKey();
        $hole=\App\Models\Hole::query()->find($hole_id);
        $identifier = __METHOD__ . $hole->id;
        try {
            $this->oneTimeLimiter($identifier, self::HALF_A_DAY_CACHE_TTL, function () use ($hole) {

                event(new TempUnderZeroDetected($hole['Dev_Id'],$hole->id, new DateTimeImmutable('now')));

                return true;
            });
        } catch (Exception $e) {
            Log::error($e->getMessage(), $e->getTrace());
        }
        return response('ok');
    }

    public function minBatteryCharge($key, $hole_id )
    {
        $this->validateAPIKey();
        $hole=\App\Models\Hole::query()->find($hole_id);
        $identifier = __METHOD__ . $hole['id'];

        try {
            $this->oneTimeLimiter($identifier, self::HALF_A_DAY_CACHE_TTL, function () use ($hole) {

                event(new MinBatteryChargeDetected($hole['Dev_Id'], new DateTimeImmutable('now')));

                return true;
            });
        } catch (Exception $e) {
            Log::error($e->getMessage(), $e->getTrace());
        }

        return response('ok');
    }
    public function minBatteryChargePump($key, $hole_id)
    {
        $this->validateAPIKey();
        $hole=\App\Models\Hole::query()->find($hole_id);

        $device=DevicesControlPump::query()->where('hole_id',$hole->id)->first();
        if ($device&&$hole){
            event(new MinBatteryChargeDetectedPump($device->id,$hole->id, new DateTimeImmutable('now')));

            return response('ok');
        }else{
            return response('isnot device controlpump');
        }


    }

    public function BetWeen0to7Temp($key, $hole_id , $temp)
    {
        $this->validateAPIKey();
        $hole=\App\Models\Hole::query()->find($hole_id);
        $identifier = __METHOD__ . $hole->id;


        try {
           $this->oneTimeLimiter($identifier, self::HALF_A_DAY_CACHE_TTL, function () use ($hole, $temp) {
                event(new TempRange0to7Detected($hole['Dev_Id'],$hole->id, new DateTimeImmutable('now'), $temp));

                return true;
           });
        } catch (Exception $e) {
            Log::error($e->getMessage(), $e->getTrace());
        }

        return response('ok');
    }

    public function underZeroTempSoil($key, $hole_id, $dev_id,$temp)
    {
        $this->validateAPIKey();
        $hole = \App\Models\Hole::query()->find($hole_id);

        $device = DevicesSoilmoisture::query()->find($dev_id);

        if ($device && $hole) {

            $identifier = __METHOD__ . $hole['id'];

            try {
//                $this->oneTimeLimiter($identifier, self::HALF_A_DAY_CACHE_TTL, function () use ($hole,$device,$temp) {

                    event(new UnderZeroTempSoil($device->id,$device->piece_id,$hole->id,$temp, new DateTimeImmutable('now')));

//                    return true;
//                });
            } catch (Exception $e) {
                Log::error($e->getMessage(), $e->getTrace());
            }
            return response('ok');
        }else{
            return response('isnot device DevicesSoilmoisture');
        }

    }
    public function minSoilHumidity($key, $hole_id, $dev_id, $rotobat)
    {
        $this->validateAPIKey();
        $hole = \App\Models\Hole::query()->find($hole_id);

        $device = DevicesSoilmoisture::query()->find($dev_id);

        if ($device && $hole) {

            $identifier = __METHOD__ . $hole['id'];

            try {
//                $this->oneTimeLimiter($identifier, self::HALF_A_DAY_CACHE_TTL, function () use ($hole,$device,$rotobat) {

                    event(new MinSoilHumidityDetected($device->id,$device->piece_id,$hole->id,$rotobat, new DateTimeImmutable('now')));

//                    return true;
//                });
            } catch (Exception $e) {
                Log::error($e->getMessage(), $e->getTrace());
            }
            return response('ok');
        }else{
            return response('isnot device DevicesSoilmoisture');
        }

    }

    public function maxRotobat($key, $hole_id , $rotobat)
    {
        $this->validateAPIKey();
        $hole=\App\Models\Hole::query()->find($hole_id);

        $identifier = __METHOD__ . $hole['id'];

        try {
            $this->oneTimeLimiter($identifier, self::HALF_A_DAY_CACHE_TTL, function () use ($hole, $rotobat) {

                event(new MaxRotobatDetected($hole['Dev_Id'], new DateTimeImmutable('now'), $rotobat));

                return true;
            });
        } catch (Exception $e) {
            Log::error($e->getMessage(), $e->getTrace());
        }
        return response('ok');
    }

    public function maxPressure($key, $hole_id, $pressure)
    {
        $this->validateAPIKey();
        $hole=\App\Models\Hole::query()->find($hole_id);

        $identifier = __METHOD__ . $hole['id'];

        try {
            $this->oneTimeLimiter($identifier, self::HALF_A_DAY_CACHE_TTL, function () use ($hole, $pressure) {

                event(new MaxPressureDetected($hole['Dev_Id'], new DateTimeImmutable('now'), $pressure));

                return true;
            });
        } catch (Exception $e) {
            Log::error($e->getMessage(), $e->getTrace());
        }
        return response('ok');
    }

    public function maxLight($key, $hole_id, $light)
    {
        $this->validateAPIKey();
        $hole=\App\Models\Hole::query()->find($hole_id);

        $identifier = __METHOD__ . $hole['id'];

        try {
            $this->oneTimeLimiter($identifier, self::HALF_A_DAY_CACHE_TTL, function () use ($hole, $light) {

                event(new MaxLightDetected($hole['Dev_Id'], new DateTimeImmutable('now'), $light));

                return true;
            });
        } catch (Exception $e) {
            Log::error($e->getMessage(), $e->getTrace());
        }

        return response('ok');
    }

    public function maxRadiation($key, $hole_id, $radiation)
    {
        $this->validateAPIKey();
        $hole=\App\Models\Hole::query()->find($hole_id);

        $identifier = __METHOD__ . $hole['id'];

        try {
            $this->oneTimeLimiter($identifier, self::HALF_A_DAY_CACHE_TTL, function () use ($hole, $radiation) {

                event(new MaxRadiationDetected($hole['Dev_Id'], new DateTimeImmutable('now'), $radiation));

                return true;
            });
        } catch (Exception $e) {
            Log::error($e->getMessage(), $e->getTrace());
        }
        return response('ok');
    }

    public function minSimCredit($key, $hole_id, $remain)
    {
        $this->validateAPIKey();
        $hole=\App\Models\Hole::query()->find($hole_id);

        $identifier = __METHOD__ . $hole['id'];

        try {
            $this->oneTimeLimiter($identifier, self::HALF_A_DAY_CACHE_TTL, function () use ($hole, $remain) {

                event(new MinSimCreditDetected($hole['Dev_Id'], new DateTimeImmutable('now'), $remain));

                return true;
            });
        } catch (Exception $e) {
            Log::error($e->getMessage(), $e->getTrace());
        }

        return response('ok');
    }

    public function rainBegin($key, $hole_id, $started_at)
    {
        $this->validateAPIKey();
        $hole=\App\Models\Hole::query()->find($hole_id);

        $identifier = __METHOD__ . $hole['id'];

        try {
            $this->oneTimeLimiter($identifier, self::HALF_A_DAY_CACHE_TTL, function () use ($hole, $started_at) {

                event(new RainBeginDetected($hole['Dev_Id'],$hole['id'], new DateTimeImmutable($started_at)));

                return true;
            });
        } catch (Exception $e) {
            Log::error($e->getMessage(), $e->getTrace());
        }

        return response('ok');
    }

    public function rainEnd($key, $hole_id, $started_at, $finished_at, $mm)
    {
        $this->validateAPIKey();
        $hole=\App\Models\Hole::query()->find($hole_id);
        try {

                event(new RainEndDetected($hole['Dev_Id'], new DateTimeImmutable($started_at), new DateTimeImmutable($finished_at), $mm));

        } catch (Exception $e) {
            Log::error($e->getMessage(), $e->getTrace());
        }


        return response('ok');
    }
}
