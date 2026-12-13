<?php

namespace Kavoshgaran\Timeliner;

use DateTimeImmutable;

class Timeliner
{
    const FUNCT_MAX = 'max';
    const FUNCT_MIN = 'min';
    const FUNCT_AVG = 'avg';

    private array $data = [];

    public function __construct(protected int $seconds, protected string $func = self::FUNCT_AVG)
    {
    }

    public function addData(string $name, int $timestamp, $value)
    {
        $this->data[$name][$timestamp] = $value;
    }

    public function isInvalidName(string $name)
    {
        if (count($this->data[$name]) == 0) return true;

        return false;
    }

    public function isInvalid()
    {
        if(count($this->data) == 0)return true;

        foreach ($this->data as $name => $list) {
            if ($this->isInvalidName($name)) return true;
        }

        return false;
    }

    public function length(int $start, int $end)
    {
        return (int)floor(($end - $start) / $this->seconds) + 1;
    }

    public function finalize(int $start, int $end) : Timeline
    {
        foreach ($this->data as $name => $list) {
            ksort($this->data[$name]);
        }

        $timeline = [];

        for ($time = $start; $time <= $end; $time += $this->seconds) {
            $timeline[$time] = null;
        }

        foreach ($this->data as $name => $list) {

            $times = array_keys($list);
            $last = null;
            $index = 0;

            foreach ($timeline as $time => $value) {

                if ($times[$index] < $time) {
                    $last = $list[$times[$index]];
                    $index = min(count($times) - 1, $index + 1);
                }

                if ($index == count($times)) {
                    $timeline[$time][$name] = $last;
                    continue;
                }

                $current = $list[$times[$index]];

                if ($index == 0 || $last == null) {
                    $timeline[$time][$name] = $current;
                    continue;
                }

                if ($times[$index] == $time) {
                    $timeline[$time][$name] = $current;
                    continue;
                }

                $timeline[$time][$name] = match (true) {
                    $this->func == self::FUNCT_AVG => ($last + $current) / 2,
                    $this->func == self::FUNCT_MAX => max($last, $current),
                    $this->func == self::FUNCT_MIN => min($last, $current),
                };
            }
        }

        return new Timeline($start,$end,$this->seconds,$timeline);
    }
}