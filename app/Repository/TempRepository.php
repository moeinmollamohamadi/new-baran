<?php


namespace App\Repository;


use App\Models\HoleRain;
use App\Models\HoleSumTemp;
use App\Models\HoleTemp;
use Hekmatinasser\Verta\Verta;
use Illuminate\Support\Facades\Date;

class TempRepository
{
    public static function getMinTemp($hole_id, $date)
    {

        return HoleTemp::query()
            ->whereHole($hole_id)
            ->whereDate('Date', $date)
            ->min('temp');
    }

    public static function getMaxTemp($hole_id, $date)
    {
        return HoleTemp::query()
            ->whereHole($hole_id)
            ->whereDate('Date', $date)
            ->max('temp');
    }

    public static function getLastTempDateString($hole_id)
    {
         $hole=HoleTemp::query()
            ->whereHole($hole_id)
            ->orderBy('Date', 'desc')
             ->first();
        return $hole?$hole->Date : null;
    }

    public static function getLastTempDateTimeString($hole_id)
    {
        $rec = HoleTemp::query()
            ->whereHole($hole_id)
            ->orderBy('Date', 'desc')
            ->orderBy('Time', 'desc')
            ->first();
        if (!isset($rec))return null;

        if (!$rec['Date'] || !$rec['Time']) return null;

        return $rec['Date'] . ' ' . $rec['Time'];
    }

    public static function getLastTempDateTime($hole_id): string
    {
        $rec = HoleTemp::query()
            ->whereHole($hole_id)
            ->orderBy('Date', 'desc')
            ->orderBy('Time', 'desc')
            ->first();

        if ($rec) return $rec['Date'] . ' ' . $rec['Time'];

        return date('Y-m-d H:i:s', 0);
    }

    public static function getSumTempZirSefrInHour($hole_id, $date_from, $date_to)
    {
        return intval(self::getSumTempZirSefrInMinutes($hole_id, $date_from, $date_to) / 60);
    }

    public static function getSumTempZirSefrInMinutes($hole_id, $date_from, $date_to)
    {
        return (int)HoleSumTemp::query()
            ->whereHole($hole_id)
            ->whereIsZirSefr()
            ->whereBetween('Date', [$date_from, $date_to])->sum('sumday') ?? 0;
    }

    public static function sumZirSefrTempInHours($hole_id)
    {
        return intval(self::sumZirSefrTempInMinutes($hole_id) / 60);
    }

    public static function sumZirSefrTempInMinutes($hole_id)
    {
        if (isNimeAvvalSaleJalali()) {

            $date1 = mehrParsalDateTime();
            $date2 = farvardinEmsalDateTime();
        } else {
            $date1 = mehrEmsalDateTime();
            $date2 = farvardinSaleBaadlDateTime();
        }

        return self::getSumTempZirSefrInMinutes($hole_id, $date1, $date2);
    }

    public static function sumTempZirSefrTimeString($hole_id): string
    {
        if (isNimeAvvalSaleJalali()) {
            $date1 = mehrParsalDateTime();
            $date2 = farvardinEmsalDateTime();
        } else {
            $date1 = mehrEmsalDateTime();
            $date2 = farvardinSaleBaadlDateTime();
        }

        $minutes = self::getSumTempZirSefrInMinutes($hole_id, $date1, $date2);

        return self::minutesToTimeString($minutes);
    }

    public static function minutesToTimeString(int $minutes): string
    {
        return (int)($minutes / 60) . ":" . substr((int)$minutes % 60, 0, 2);
    }

    public static function getSumTempZirSefrTimeString($hole_id, $date_from, $date_to): string
    {
        $minutes = self::getSumTempZirSefrInMinutes($hole_id, $date_from, $date_to);

        return self::minutesToTimeString($minutes);
    }

    public static function getSumTempSefrTaHaftInHour($hole_id, $date_from, $date_to)
    {
        return intval(self::getSumTempSefrTaHaftInMinutes($hole_id, $date_from, $date_to) / 60);
    }

    public static function getSumTempSefrTaHaftInMinutes($hole_id, $date_from, $date_to)
    {
        return (int)HoleSumTemp::query()
            ->whereHole($hole_id)
            ->whereIsSefrTaHaft()
            ->whereBetween('Date', [$date_from, $date_to])
            ->sum('sumday') ?? 0;
    }

    public static function getSumTempNiazSarmaieTimeString($hole_id, $date_from, $date_to): string
    {
        return self::getSumTempSefrTaHaftTimeString($hole_id, $date_from, $date_to);
    }

    public static function getSumTempSefrTaHaftTimeString($hole_id, $date_from, $date_to): string
    {
        $minutes = self::getSumTempSefrTaHaftInMinutes($hole_id, $date_from, $date_to);

        return self::minutesToTimeString($minutes);
    }

    public static function sumNiazSarmaieTempInMinutes($hole_id)
    {
        return self::sumSefrTaHaftTempInMinutes($hole_id);
    }

    public static function sumSefrTaHaftTempInMinutes($hole_id)
    {
        if (isNimeAvvalSaleJalali()) {
//            $date1 = Verta::createJalaliDate(jYear() - 1, 9, 1)->datetime();
            $date1 = Verta::createJalaliDate(jYear() - 1, 8, 8)->datetime();
            $date2 = Verta::createJalaliDate(jYear() - 1, 12, 25)->datetime();
        } else {
//            $date1 = Verta::createJalaliDate(null, 9, 1)->datetime();
            $date1 = Verta::createJalaliDate(null, 8, 8)->datetime();
            $date2 = Verta::createJalaliDate(null, 12, 25)->datetime();

        }
        return TempRepository::getSumTempSefrTaHaftInMinutes($hole_id, $date1, $date2);
    }

    public static function sumNiazSarmaieTempInHours($hole_id)
    {
        return self::sumSefrTaHaftTempInHours($hole_id);
    }

    public static function sumSefrTaHaftTempInHours($hole_id)
    {
        return intval(self::sumSefrTaHaftTempInMinutes($hole_id) / 60);
    }

    public static function sumNiazSarmaieTempInTimeString($hole_id)
    {
        return self::sumSefrTaHaftTempInTimeString($hole_id);
    }

    public static function sumSefrTaHaftTempInTimeString($hole_id): string
    {
        $minutes = self::sumSefrTaHaftTempInMinutes($hole_id);

        return self::minutesToTimeString($minutes);
    }

    public static function getSumTempHighInHour($hole_id, $date_from, $date_to)
    {
        return intval(self::getSumTempHighInMinutes($hole_id, $date_from, $date_to) / 60);
    }

    public static function getSumTempHighInMinutes($hole_id, $date_from, $date_to)
    {
        return (int)HoleSumTemp::query()
            ->whereHole($hole_id)
            ->whereIsHigh()
            ->whereBetween('Date', [$date_from, $date_to])->sum('sumday') ?? 0;
    }

    public static function getSumTempNiazSarmaieInHour($hole_id, $date_from, $date_to)
    {

        return intval(self::getSumTempNiazSarmaieInMinutes($hole_id, $date_from, $date_to) / 60);
    }

    public static function getSumTempNiazSarmaieInMinutes($hole_id, $date_from, $date_to)
    {
        return self::getSumTempSefrTaHaftInMinutes($hole_id, $date_from, $date_to);
    }

    public static function getSumTempHighTimeString($hole_id, $date_from, $date_to): string
    {

        $minutes = self::getSumTempHighInMinutes($hole_id, $date_from, $date_to);

        return self::minutesToTimeString($minutes);
    }

    public static function sumHighTempEmsalInHours($hole_id)
    {
        return intval(TempRepository::sumHighTempEmsalInMinutes($hole_id) / 60);
    }

    public static function sumHighTempEmsalInMinutes($hole_id)
    {
        $date = Verta::createJalaliDate(null, 1, 15)->datetime();
        return TempRepository::getSumTempHighInMinutes($hole_id, $date, mehrSaleBaadlDateTime());
    }

    public static function sumHighTempEmsalInTimeString($hole_id): string
    {
        $minutes = self::sumHighTempEmsalInMinutes($hole_id);
        return self::minutesToTimeString($minutes);
    }


    public static function sumSefTaHaftTempEmsalInHour($hole_id)
    {
        return intval(self::sumSefTaHaftTempEmsalInMinutes($hole_id) / 60);
    }

    public static function sumSefTaHaftTempEmsalInMinutes($hole_id)
    {
        if (isNimeAvvalSaleJalali()) {
            $date1 = farvardinParsalDateTime();
            $date2 = mehrEmsalDateTime();
        } else {
            $date1 = farvardinEmsalDateTime();
            $date2 = farvardinSaleBaadlDateTime();
        }

        return TempRepository::getSumTempSefrTaHaftInMinutes($hole_id, $date1, $date2);

    }
    public static function GetSumRain($hole_id)
    {
        $now=now();
        if ($now >= mehrEmsalDateTime()){
            $sum_rains=HoleRain::query()
                ->where('hole_id',$hole_id)
                ->whereBetween('created_at',[mehrEmsalDateTime(),$now])
                ->get();
        }else{
            $sum_rains=HoleRain::query()
                ->where('hole_id',$hole_id)
                ->whereBetween('created_at',[mehrParsalDateTime(),$now])
                ->get();
        }

        return $sum_rains->sum('amount_rain');
    }

    public static function degreeToDirection($degree)
    {
            if($degree >= 337.5 && $degree <= 22.5) {
                return 'شمال';
            } elseif($degree > 22.5 && $degree <= 67.5) {
                return 'شمال شرقی';
            } elseif($degree > 67.5 && $degree <= 112.5) {
                return 'شرق';
            } elseif($degree > 112.5 && $degree <= 157.5) {
                return 'جنوب شرقی';
            } elseif($degree > 157.5 && $degree <= 202.5) {
                return 'جنوب';
            } elseif($degree > 202.5 && $degree <= 247.5) {
                return 'جنوب غربی';
            } elseif($degree > 247.5 && $degree <= 292.5) {
                return 'غرب';
            } elseif($degree > 292.5 && $degree <= 337.5) {
                return 'شمال غربی';
            } else {
                return ' نامشخص';
            }
        }

    public static function GetSumRainToday($hole_id)
    {
            $sum_rains=HoleRain::query()
                ->where('hole_id',$hole_id)
                ->whereDate('created_at', '>=', today())
                ->get();

        return $sum_rains->sum('amount_rain');
    }
}
