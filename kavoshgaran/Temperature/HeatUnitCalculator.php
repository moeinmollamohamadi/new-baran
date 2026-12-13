<?php


namespace Kavoshgaran\Temperature;


use App\Models\HoleTemp;
use Hekmatinasser\Verta\Verta;

/**
 * Class HeatUnitCalculator
 * this class used for calculate heat unit needed for garma zadegi
 * @package Kavoshgaran\Temperature
 */
class HeatUnitCalculator
{
    protected int $year;
    protected int $hole_id;

    /**
     * HeatUnitCalculator constructor.
     */
    protected function __construct(int $hole_id, int $year)
    {
        $this->year = $year;
        $this->hole_id = $hole_id;
    }

    public function calc()
    {
        $conditions = [];

        foreach ([3, 4, 5] as $month)
            $conditions[] = fn($q) => $q->where('Date', '>=', Verta::createJalali($this->year, $month, 1)->formatGregorian('Y-m-d'))->Where('Date', '<=', Verta::createJalali($this->year, $month, 31)->formatGregorian('Y-m-d'));

        $sum = 0;

        foreach ($conditions as $fn) {
            $sum += HoleTemp::query()
                ->selectRaw('(( max(temp) + min(temp) ) /2) * count(distinct Date) as res')
                ->where('hid', $this->hole_id)
                ->where($fn)
                ->value('res');
        }

        return $sum;
    }

    public static function thisYear(int $hole_id)
    {
        $obj = new self($hole_id, \verta()->format('Y'));

        return $obj->calc();
    }

    public static function forYear(int $hole_id, int $year)
    {
        $obj = new self($hole_id, $year);

        return $obj->calc();
    }
}
