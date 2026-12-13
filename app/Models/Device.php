<?php

namespace App\Models;

use App\CodeBase\Coordinates\LLCoordiante;
use App\CodeBase\Coordinates\LLOBJInterface;
use App\CodeBase\Coordinates\UTMtoLLConverter;
use App\Repository\TempRepository;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class
Device extends Model
{
    public const ALERTS = [
        'MIN_07_TEMP' => 'حداقل دمای صفر تا هفت',
        'MAX_WIND' => 'حداکثر باد',
        'MAX_TEMP' => 'حدکتر دما',
        'MIN_SIM_CHARGE' => 'حداقل شارژ سیم کارت',
        'MIN_BATTRY' => 'حداقل باتری',
        'MIN_DOWN_ZERO_TEMP' => 'حداقل دمای زیر صفر',
        'ACOFF' => 'قطع برق',
        'ACON' => 'وصل برق',
    ];
    protected $table = "devices";
    protected $guarded = ['id'];

    public function hole()
    {
        return $this->hasOne(Hole::class, 'Dev_Id');
    }

    public function type()
    {
        return $this->belongsTo(DeviceType::class, 'type_id');
    }

    public function getLat()
    {

        return $this->getLLOBJInterface()->getLat();
    }

    public function getLLOBJInterface(): LLOBJInterface
    {
        $llObj = (new LLCoordiante($this->Lat, $this->Lan));

        if (!$llObj->isValidated()) {
            $this->updateLatLon();
            $llObj = (new LLCoordiante($this->Lat, $this->Lan));
        }

        return $llObj;
    }

    public function updateLatLon()
    {

        $llobj = UTMtoLLConverter::convert($this->utmx ?? 0, $this->utmy ?? 0, $this->zone);

        $this->update([

            'Lat' => $llobj->getLat(),
            'Lan' => $llobj->getLong(),
        ]);
    }

    public function getLon()
    {

        return $this->getLLOBJInterface()->getLong();
    }

    public function Repeat1516()
    {

        $from = $this->hole ? $this->hole['HoleMobile'] : null;

        if ($from != "منتصب نشده") {

            $sms8ends = RecivedSmsLog::query()->where('from', $from)->orderBy('id', 'desc')->limit(8)->get();

            $numOf15_16 = 0;

            foreach ($sms8ends as $sms) {
                if ($sms->text == '15_1' || $sms->text == '16_1')
                    $numOf15_16++;
            }

            if ($numOf15_16 > 4) return 1;

            return 0;
        }
        //NO ASSGIN HOLE
        return 0;
    }

    //last wind
    public function getLastWind()
    {
        $wind = HoleWind::query()->where('hid', $this->hole['id'])->orderBy('id', 'desc')->first();
        if (!$wind)
            return 'سرعت بادی ثبت نشده';

        return "$wind->windspeed متر بر ثانیه ";
    }

    //last rotoobat
    public function getLastRotoobat()
    {
        $rotoobat = HoleRotobat::query()->where('hid', $this->hole['id'])->orderBy('id', 'desc')->first();

        if (!$rotoobat)
            return 'رطوبتی ثبت نشده';

        return "$rotoobat->rotobat درصد ";
    }

    //last dama
    public function getLastTemp()
    {

        $temp = HoleTemp::query()->where('hid', $this->hole['id'])->orderBy('id', 'desc')->first();
        if ($temp) return " $temp->temp درجه سانتی گراد ";
        else return 'دمایی ثبت نشده';

    }

    //last ertebat
    public function getLastConnection()
    {
        $lastCone = HoleTemp::query()->where('hid', $this->hole['id'])->orderBy('Date', 'desc')->orderBy('Time', 'desc')->first();
        if ($lastCone)
            return $lastCone->Date . ' ' . $lastCone->Time;
        else
            return 'تا به حال ارتباطی نداشته';
    }

    public function isOnline()
    {
        $lastTemp = HoleTemp::query()->where('hid', $this->hole['id'])->orderBy('Date', 'desc')->orderBy('Time', 'desc')->first();

        return (!$lastTemp || Carbon::parse($lastTemp->Date . ' ' . $lastTemp->Time)->diffInHours(now(), true) > 23);
    }

    public function getLastSimChargeAlertDateTime(): string
    {
        $last = DeviceAlert::query()->where('Dev_Id', $this->id)->where('Alart_Type', 'MIN_SIM_CHARGE')->orderByDesc('id')->first();
        if ($last) return $last->Date . ' ' . $last->Time;
        return date('Y-m-d H:i:s', 0);
    }

    public function getLastTempDateTime(): string
    {
        return TempRepository::getLastTempDateTime($this->hole['id']);
    }

    public function getIcon(): string
    {

        $pirAlert = PIRAlert::query()->where('hid', $this['hid'])->where('datetime', '>', now()->subDay())->orderBy('id', 'desc')->count() > 0 ? 1 : 0;
        $hole = $this->hole;

        if (!$hole) return asset('images/icons/0.png');

        $acStatus = $hole['AcStatus'];
        $pumpStatus = $hole['PumpStatus'];
        $status = $hole['Status'];
        $antennaIsGood = $this['Last_Antena_Percent'] > 40 ? 1 : 0;
        $batteryIsGood = $this['Battry_Charge'] > 2.8 ? 1 : 0;
        $simChargeIsGood = $this['Latest_Sim_Charge'] > 100 ? 1 : 0;
        $listRequest = ListRequest::query()->where('hid', $this['hid'])->where('isSeen', 0)->count() > 0 ? 1 : 0;

        $forecast = false;
        $forecast |= ForecastAgriculPublic::query()->where('hole_id', $this['hid'])->whereNotNull('accepted_at')->where('created_at', '>', now()->subDay())->exists();
        $forecast |= ForecastAgriculTechnical::query()->where('hole_id', $this['hid'])->whereNotNull('accepted_at')->where('created_at', '>', now()->subDay())->exists();

        if ($acStatus == 0)
            return asset('images/icons/14.png');

        if ($pumpStatus == 1) {

            if ($antennaIsGood == 0) //anten
                return asset('images/icons/1.png');

            if ($batteryIsGood == 0) //battery
                return asset('images/icons/3.png');

            if ($status == 1) //addi
                return asset('images/icons/4.png');

            if ($forecast) // hoshdar havashenasi
                return asset('images/icons/5.png');

            if ($batteryIsGood == 0) //battery
                return asset('images/icons/6.png');

            if ($simChargeIsGood = 0) //hoshdar etebar
                return asset('images/icons/10.png');

            if ($pirAlert) //hoshdar dozdgir chah
                return asset('images/icons/11.png');

            if ($listRequest) //darkhast sabt shod
                return asset('images/icons/12.png');

//            if (false) //todo : hoshdar kambood ab
//                return asset('images/icons/13.png');
//
//            if (false) //todo : hoshdar ghabz bargh chah
//                return asset('images/icons/15.png');
//
//            if (false) //todo : navasanate bargh
//                return asset('images/icons/16.png');

            return asset('images/icons/16.png');

        } else {

            if ($antennaIsGood == 0) //anten
                return asset('images/icons/2.png');

            if ($batteryIsGood == 0) //battery
                return asset('images/icons/8.png');

            if ($status == 1)
                return asset('images/icons/7.png');

            if ($simChargeIsGood = 0) //hoshdar etebar
                return asset('images/icons/9.png');

        }

        return asset('images/IconInfo.png');
    }

    public function getIconstate(): string
    {

        $pirAlert = PIRAlert::where('hid', $this['hid'])->where('datetime', '>', now()->subDay())->orderBy('id', 'desc')->count() > 0 ? 1 : 0;
        $hole = $this->hole;

        if (!$hole) return 'نامشخص';

        $acStatus = $hole['AcStatus'];
        $pumpStatus = $hole['PumpStatus'];
        $status = $hole['Status'];
        $antennaIsGood = $this['Last_Antena_Percent'] > 40 ? 1 : 0;
        $batteryIsGood = $this['Battry_Charge'] > 2.8 ? 1 : 0;
        $simChargeIsGood = $this['Latest_Sim_Charge'] > 100 ? 1 : 0;
        $listRequest = ListRequest::query()->where('hid', $this['hid'])->where('isSeen', 0)->count() > 0 ? 1 : 0;

        $forecast = false;
        $forecast |= ForecastAgriculPublic::query()->where('hole_id', $this['hid'])->whereNotNull('accepted_at')->where('created_at', '>', now()->subDay())->exists();
        $forecast |= ForecastAgriculTechnical::query()->where('hole_id', $this['hid'])->whereNotNull('accepted_at')->where('created_at', '>', now()->subDay())->exists();

        if ($acStatus == 0)
            return 'قطع - خاموش';

        if ($pumpStatus == 1) {

            if ($antennaIsGood == 0) //anten
                return 'وصل-روشن-هشدار آنتن دهی';

            if ($batteryIsGood == 0) //battery
                return 'وصل-روشن-هشدارباطری';

            if ($status == 1) //addi
                return 'وصل-خاموش-هشدارآنتن دهی';

            if ($forecast) // hoshdar havashenasi
                return 'وصل-روشن-عادی';

            if ($batteryIsGood == 0) //battery
                return 'وصل-خاموش-هشدارباتری';

            if ($simChargeIsGood = 0) //hoshdar etebar
                return 'وصل-روشن-هشداراعتبار';

            if ($pirAlert) //hoshdar dozdgir chah
                return 'وصل-روشن-هشداردزدگیر';

            if ($listRequest) //darkhast sabt shod
                return 'وصل-روشن-درخواست ثبت شد';

//            if (false) //todo : hoshdar kambood ab
//                return asset('images/icons/13.png');
//
//            if (false) //todo : hoshdar ghabz bargh chah
//                return asset('images/icons/15.png');
//
//            if (false) //todo : navasanate bargh
//                return asset('images/icons/16.png');

            return 'وصل-روشن-هشدارنوسانات برق';

        } else {

            if ($antennaIsGood == 0) //anten
                return 'وصل-خاموش-هشدارآنتن دهی';

            if ($batteryIsGood == 0) //battery
                return 'وصل-خاموش-هشدارباطری';

            if ($status == 1)
                return 'وصل-خاموش-عادی';

            if ($simChargeIsGood = 0) //hoshdar etebar
                return 'وصل-خاموش-هشداراعتبار';

        }

        return 'دردسترس نیست';
    }


}

