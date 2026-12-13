<?php


namespace App\CodeBase\Coordinates;


class LLCoordiante implements LLOBJInterface
{

    private $lat;
    private $lon;

    public function __construct($lat, $lon)
    {

        $this->lat = $lat;
        $this->lon = $lon;
    }

    public function getLat(): float
    {
        return (float)$this->lat;
    }

    public function getLong(): float
    {
        return (float)$this->lon;
    }

    public function isValidated(): bool
    {
        return CoordainateValidator::validateLatLong($this->lat, $this->lon);
    }
}
