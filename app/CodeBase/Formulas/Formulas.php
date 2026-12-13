<?php
/**
 * Created by PhpStorm.
 * User: Mahdi
 * Date: 09/03/2018
 * Time: 06:18 PM
 */

namespace App\CodeBase\Formulas;

use Carbon\Carbon;

class Formulas
{
    /**
     * @param float $NDVI
     * @return float
     */
    public static function kc(float $NDVI): float
    {
        $NDVI_min = 0.15;
        $ke_max = 0.3;
        $effectiveNDVI = $NDVI - $NDVI_min;
        $FC = 1.18 * $effectiveNDVI;
        $kcb = 1.64 * $effectiveNDVI;
        $ke = (1 - $FC) * $ke_max;
        return $ke + $kcb;
    }

    /**
     * @param float $t average of temp in two meter high, Celsius
     * @param float $Rh average of rotobat , 0< Rh <1
     * @return float dew point in celsius
     */
    public static function dewPoint($t, $Rh)
    {
        return (112 + ($t * 9 / 10)) * pow($Rh, 0.125) + (($t / 10) - 112);
    }

    /**
     * @param $t_max float|int celsius
     * @param $t_min float|int celsius
     * @param $t_limit float|int celsius
     * @param $t_base float|int celsius
     * @return float|int
     */
    public static function gdd($t_max, $t_min, $t_limit, $t_base)
    {

        $t_avg = ((((float)$t_max) + (float)$t_min) / 2);

//        if ($t_avg > $t_limit) {
//
//            return $t_limit - $t_base;
//        }

        if ($t_avg < $t_base) {

            return 0;
        }

        return $t_avg - $t_base;
    }

    /**
     * @param float $Kc zarib giahi
     * @param float $t average of temp in two meter high, celcius
     * @param float $U2 int speed in two meter high, m/s
     * @param float $lat latetiute of location
     * @param float $Rh average of rotobat , 0< Rh <1
     * @param float $Tkx max of day temp in kelvin
     * @param float $Tkn min of day temp in kelvin
     * @param int $M month in miladi
     * @param int $D day in miladi
     * @param float $nDN is n / N and by default = 1 , n is real suny hours of day, N is max light hours of day, 1 mean sunny day
     * @param float $G shar grama be dakhele khak, default = 0
     * @return float liter tabkhir va taarogh giah
     */
    public static function Etc($Kc, $t, $U2, $lat, $Rh, $Tkx, $Tkn, $M, $D, $nDN = 1.0, $G = 0.0)
    {
        $Rn = self::Rn($nDN, $Tkx, $Tkn, $M, $lat, $D);

        return $Kc * self::ETzero($t, $U2, $Rn, $G, $Rh, $Tkn);
    }

    public static function Etc2($Kc, $ETZero)
    {
        return $Kc * $ETZero ;
    }

    public static function ETZero2($t, $U2, $lat, $Rh, $Tkx, $Tkn, $M, $D,$Y, $nDN = 1.0, $G = 0.0)
    {

        $Rn = self::Rn($nDN, $Tkx, $Tkn, $M, $lat, $D,$Y,);
        //dd( 'maxtemp='.$Tkx, 'mintemp='.$Tkn, 'month='.$M, 'lat='.$lat, 'day='.$D, 'rn='.$Rn);

        return self::ETzero($t, $U2, $Rn, $G, $Rh, $Tkn);
    }

    /**
     * @return float liter
     */
    public static function ETzero($t, $U2, $Rn, $G, $Rh, $Tkn)
    {
        return ((0.408 * self::delta($t) * ($Rn - $G)) + (self::gama($t) * (890 / ($t + 273)) * $U2 * (self::Ea($t) - self::Ed($Tkn)))) / (self::delta($t) + (self::gama($t) * (1 + (0.34 * $U2))));
    }

    public static function delta($t)
    {

        return (2504 * exp(((17.27 * $t) / ($t + 237.3)))) / pow(($t + 237.3), 2);
    }

    public static function gama($t)
    {

        return 0.00163 * (self::pressure_kpa($t) / self::landa($t));
    }

    public static function pressure_kpa($z)
    {

        return 101.3 * pow(((293 - (0.0065 * $z)) / 293), 5.26);
    }

    public static function landa($t)
    {

        return 2.501 - ((2.361 / pow(10, 3)) * $t);
    }

    public static function Ea($t)
    {

        return 0.611 * exp((17.27 * $t) / ($t + 237.3));
    }

    public static function Ed($Tkn)
    {

        return 0.611 * exp((17.27 * $Tkn) / ($Tkn + 237.3));
    }

    public static function Rn($nDN, $t_max, $t_min, $M, $phi, $D,$Y,)
    {
        $Tkx = Formulas::celsiusToKelvin($t_max);
        $Tkn = Formulas::celsiusToKelvin($t_min);

        return (0.77 * (0.25 + 0.5 * ($nDN)) * self::Ra($phi, $M, $D,$Y,)) - (2.45 * pow(10, -9)) * (0.9 * ($nDN) + 0.1) * (0.34 - (0.14 * sqrt(self::Ed($t_min)))) * (pow($Tkx, 4) + pow($Tkn, 4));
    }

    public static function Ra($phi, $M, $D,$Y)
    {
        $phi = $phi * (M_PI / 180); // عرض جغرافیایی به رادیان
        $ws=self::Ws($phi, $M, $D,$Y);
        $sigma=self::sigma($M, $D,$Y);
        $rn=(37.6 * self::Dr($M, $D,$Y) * (($ws * sin($phi) * sin($sigma) + (cos($phi) * cos($sigma) * sin($ws)))));

        return $rn;


//        return
//
//            (
//                (((24 * 60) / pi()) * 0.082)
//                *
//                self::Dr($M, $D)
//                *
//                (
//                    (self::Ws($phi, $M, $D) * sin($phi) * sin(self::sigma($M, $D)))
//                    +
//                    (cos($phi) * cos(self::sigma($M, $D)) * sin(self::Ws($phi, $M, $D)))
//                )
//            );
    }

    public static function Dr($M, $D,$Y)
    {


        return 1 + (0.033 * cos(0.0172 * self::J($M, $D,$Y)));
//        return 1 + (0.033 * cos(self::DTR(0.0172 * self::J($M, $D))));
    }

    public static function DTR($degree)
    {

        return $degree * (pi() / 180);
    }

    public static function J($M, $D)
    {

        return Carbon::create(null, $M, $D)->dayOfYear;
    }
//    public static function J($M, $D,$Y)
//    {
//
//        $J = (367 * $Y)-floor((7 * ($Y + floor(($M + 9) / 12))) / 4)+floor((275 * $M) / 9)+(1721013.5 + $D);
//
//        // محاسبه عدد ژولیان
//        return $J;
//    }
    public static function Ws($phi, $M, $D,$Y)
    {


        return acos(-(tan($phi) * tan(self::sigma($M, $D,$Y))));
    }

    /**
     * @param $M
     * @return float radian of zavie meile khorshid
     */
//    public static function sigma($M, $D,$Y)
//    {
//
//        // محاسبه عدد ژولیان
//        $J = self::J($M, $D, $Y);
//
//        // محاسبه زاویه میل خورشید به درجه
//        $delta_degrees = 0.409 * sin(0.0172 * ($J - 2) - 1.39);
//
//        // تبدیل زاویه میل خورشید به رادیان
//        $delta_radians = $delta_degrees * (M_PI / 180);
//
//        return $delta_radians;
//
//    }
    public static function sigma($M, $D,$Y)
    {


        return 0.409 * sin((0.0172 * self::J($M, $D,$Y)) - 1.39);
    }

    public static function pressure_mb($e)
    {

        return 1013 - (0.1055 * $e);
    }

    /**
     * @param float $c celsius
     * @return float kelvin
     */
    public static function celsiusToKelvin(float $c): float
    {

        return $c + 273.15;
    }

    /**
     * @param float $k celsius
     * @return float kelvin
     */
    public static function kelvinToCelsius($k)
    {

        return $k - 273.15;
    }


}
