<?php


namespace Kavoshgaran\Frostbite;


use App\Models\Hole;
use Illuminate\Support\Facades\Log;
use Kavoshgaran\DewPoint\DewPointCalculator;
use Kavoshgaran\Interfaces\CalculatorInterface;
use Kavoshgaran\Services\HoleTempService;
use Kavoshgaran\Sun\Sun;

class EmpiricalFrostbiteCalculator implements CalculatorInterface
{
    const MIN_LEGAL_POSSIBILITY = 5;
    const MAX_LEGAL_POSSIBILITY = 95;

    protected ?EmpiricalFrostbitePossibility $value = null;
    protected int $error = self::NO_ERROR;
    protected string $dependency_error_msg = self::NO_ERROR_MESSAGE;

    protected function __construct(?EmpiricalFrostbitePossibility $possibility, int $error = self::NO_ERROR, string $dependency_error_msg = self::NO_ERROR_MESSAGE)
    {
        $this->value = $possibility;
        $this->error = $error;
        $this->dependency_error_msg = $dependency_error_msg;
    }

    public static function calculate(Hole $hole, $date): EmpiricalFrostbiteCalculator
    {
        $temp_max = HoleTempService::maxDate($hole['id'], $date);
        $sunsetTimeStamp = Sun::getSunsetTimeStamp($date, $hole->lat, $hole->lon);
        $dewPoint = DewPointCalculator::calculate($hole['id'], $sunsetTimeStamp + 3600 + 3600);

        if ($dewPoint->hasError())
            return new self(null, self::DEPENDENCY_ERROR, $dewPoint->getErrorMessage());

        $dew_point_frostbite = $dewPoint->getValue()->getTemperature();

        $res = ($temp_max + $dew_point_frostbite) / 2;

        if ($res > 4) return new self(new EmpiricalFrostbitePossibility(self::MIN_LEGAL_POSSIBILITY));
        if ($res < 3) return new self(new EmpiricalFrostbitePossibility(self::MAX_LEGAL_POSSIBILITY));

        // convert between 3 and four to percent ( min to max lega; possibility )
        $p = (($res - 3) * (self::MAX_LEGAL_POSSIBILITY - self::MIN_LEGAL_POSSIBILITY)) + self::MIN_LEGAL_POSSIBILITY;

        return new self(new EmpiricalFrostbitePossibility($p));
    }

    public function getValue(): ?EmpiricalFrostbitePossibility
    {
        return $this->value;
    }

    public function hasError(): bool
    {
        return $this->error != self::NO_ERROR;
    }

    public function getErrorMessage(): string
    {
        if ($this->error == self::DEPENDENCY_ERROR) return $this->dependency_error_msg;

        return self::NO_ERROR_MESSAGE;
    }
}
