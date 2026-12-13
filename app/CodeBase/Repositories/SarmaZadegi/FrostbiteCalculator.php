<?php


namespace App\CodeBase\Repositories\SarmaZadegi;


use App\CodeBase\Formulas\Formulas;

class FrostbiteCalculator
{
    public static function frostbitePossibilityPercentByDevPointAndMaxTemp($hole_id, float $temp_max, float $devPoint)
    {
        $res = ($temp_max + $devPoint) / 2;

        if ($res > 4) return 5;// 0 has legal issue
        if ($res < 3) return 90;// 100 has legal issue

        return (($res - 3) * 85) + 5; // convert between 3 and four to percent ( 5 to 90 )
    }

    public static function frostbitePossibilityPercentByConditions(float $temp_max, float $temp, float $rotobat)
    {
        $devPoint = Formulas::dewPoint($temp, $rotobat / 100);

        return self::frostbitePossibilityPercentByDevPointAndMaxTemp(0, $temp_max, $devPoint);
    }
}
