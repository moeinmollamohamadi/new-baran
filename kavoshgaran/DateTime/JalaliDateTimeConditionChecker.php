<?php


namespace Kavoshgaran\DateTime;

use function verta;

class JalaliDateTimeConditionChecker
{

    public const SHANBE = 1;
    public const YEK_SHANBE = 2;
    public const DO_SHANBE = 3;
    public const SE_SHANBE = 4;
    public const CHAR_SHANBE = 5;
    public const PAN_SHANBE = 6;
    public const JOME = 7;
    public const FARVARDIN = 1;
    public const ORDIBEHESHT = 2;
    public const KHORDAD = 3;
    public const TIR = 4;
    public const MORDAD = 5;
    public const SHAHRIVAR = 6;
    public const MEHR = 7;
    public const ABAN = 8;
    public const AZAR = 9;
    public const DEY = 10;
    public const BAHMAN = 11;
    public const ESFAND = 12;
    private $times_of_day = [];
    private $days_of_week = [];
    private $month_of_year = [];
    private $timestamp;

    public function __construct($timestamp = null)
    {
        $this->timestamp = $timestamp;
    }

    public function dump()
    {
        return json_encode([

            'times_of_day' => $this->times_of_day,
            'days_of_week' => $this->days_of_week,
            'month_of_year' => $this->month_of_year,
            'timestamp' => $this->timestamp,
        ]);
    }

    public function TimeOfDay(string $from_his, string $to_his = null)
    {
        array_push($this->times_of_day, ['from' => $from_his, 'to' => $to_his]);
        return $this;
    }

    public function DayOfWeek(int $day)
    {
        array_push($this->days_of_week, $day);
        return $this;
    }

    public function MonthOfYear(int $month)
    {
        array_push($this->month_of_year, $month);
        return $this;
    }

    public function DaysOfWeek(array $days)
    {
        $this->days_of_week = array_merge($this->days_of_week, $days);
        return $this;
    }

    public function MonthsOfYear(array $months)
    {
        $this->month_of_year = array_merge($this->month_of_year, $months);
        return $this;
    }

    public function run(callable $callback)
    {

        if (!$this->check()) return false;

        $callback();

        return true;
    }

    public function check()
    {

        if (!$this->timeCondition()) return false;

        $month = verta($this->timestamp ?? time())->month;

        if (!empty($this->month_of_year) && !in_array($month, $this->month_of_year)) return false;

        $day_of_week = intval(verta($this->timestamp ?? time())->dayOfWeek);

        if (!empty($this->days_of_week) && !in_array($day_of_week, $this->days_of_week)) return false;

        return true;
    }

    private function timeCondition()
    {
        if (empty($this->times_of_day)) return true;

        $time_now = $this->HisToSecond(
            verta($this->timestamp ?? time())->format('H:i:s')
        );

        foreach ($this->times_of_day as $t) {

            if (
                $time_now >= $this->HisToSecond($t['from']) &&
                $time_now <= $this->HisToSecond($t['to'])
            )
                return true;
        }

        return false;
    }

    private function HisToSecond($his)
    {
        if (empty($his)) return 24 * 60 * 60; //end of the day
        list($h, $i, $s) = explode(':', $his);
        return (intval($h, 10) * 60 * 60) + (intval($i, 10) * 60) + intval($s, 10);
    }
}
