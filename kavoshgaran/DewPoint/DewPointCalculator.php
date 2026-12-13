<?php


namespace Kavoshgaran\DewPoint;


use App\CodeBase\Formulas\Formulas;
use Kavoshgaran\Abstracts\Calculator;
use Kavoshgaran\Interfaces\CalculatorInterface;
use Kavoshgaran\Services\HoleRotobatService;
use Kavoshgaran\Services\HoleTempService;

class DewPointCalculator extends Calculator implements CalculatorInterface
{

    public const TEMP_NULL_ERROR = 200;
    public const ROTOBAT_NULL_ERROR = 210;

    /**
     * @param int $hole_id
     * @param int $timestamp
     * @return self
     */
    public static function calculate(int $hole_id, int $timestamp, int $accuracy_sec = 3600)
    {
        $temp = HoleTempService::inexactDateTime($hole_id, $timestamp, $accuracy_sec);
        $rotobat = HoleRotobatService::inexactDateTime($hole_id, $timestamp, $accuracy_sec);

        if (!$temp) return new self(new DewPoint(null, $timestamp), self::TEMP_NULL_ERROR);
        if (!$rotobat) return new self(new DewPoint(null, $timestamp), self::ROTOBAT_NULL_ERROR);

        $dew_point = Formulas::dewPoint($temp, $rotobat / 100);

        return new self(new DewPoint($dew_point, $timestamp), self::NO_ERROR);
    }

    public function getValue(): ?DewPoint
    {
        return $this->value;
    }

    public function getErrorMessage(): string
    {
        if ($this->error == self::DEPENDENCY_ERROR) return $this->dependency_error_msg;


        if ($this->error == self::TEMP_NULL_ERROR) return 'سامانه منتظر دریافت دمای هوا دو ساعت بعد از غروب افتاب می باشد.';
        if ($this->error == self::ROTOBAT_NULL_ERROR) return 'سامانه منتظر دریافت رظوبت هوا دو ساعت بعد از غروب افتاب می باشد.';

        return self::NO_ERROR_MESSAGE;
    }
}
