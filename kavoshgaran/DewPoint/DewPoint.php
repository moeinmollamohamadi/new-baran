<?php


namespace Kavoshgaran\DewPoint;

class DewPoint implements DewPointInterface
{
    protected ?float $temperature;
    protected ?int $timestamp;

    public function __construct(?float $temperature, ?int $timestamp)
    {
        $this->temperature = $temperature;
        $this->timestamp = $timestamp;
    }

    public function getTemperature(): ?float
    {
        return $this->temperature;
    }

    public function getTimeStamp(): ?int
    {
        return $this->timestamp;
    }
}
