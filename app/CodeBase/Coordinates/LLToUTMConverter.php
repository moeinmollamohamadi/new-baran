<?php


namespace App\CodeBase\Coordinates;


use Exception;

class LLToUTMConverter implements UTMOBJInterface
{

    private $x;
    private $y;
    private $zone_letter;
    private $zone_number;

    private $validated;

    /**
     * LLToUTMConverter constructor.
     * @param float $lat
     * @param float $long
     * @throws Exception
     */
    public function __construct($lat, $long)
    {
        if (empty($lat) || empty($long)) throw new Exception("null parameters passed!");

        $GP = new GPoint();

        $GP->lat = $lat;
        $GP->long = $long;

        $GP->convertLLtoTM();

        $this->x = $GP->utmEasting;
        $this->y = $GP->utmNorthing;

        sscanf($GP->utmZone, "%d%s", $this->zone_number, $this->zone_letter);

        $this->validated = CoordainateValidator::validateLatLong($lat, $long);
    }

    /**
     * @param float $lat
     * @param float $long
     * @return UTMOBJInterface
     * @throws Exception
     */
    public static function convert($lat, $long): UTMOBJInterface
    {

        return new self($lat, $long);
    }

    /**
     * @param LLOBJInterface $ll
     * @return UTMOBJInterface
     * @throws Exception
     */
    public static function from(LLOBJInterface $ll): UTMOBJInterface
    {

        return new self($ll->getLat(), $ll->getLong());
    }

    public function isValidated(): bool
    {
        return $this->validated;
    }

    public function getX(): float
    {
        return $this->x;
    }

    public function getY(): float
    {
        return $this->y;
    }

    public function getZone(): string
    {
        return '' . $this->getZoneNumber() . $this->getZoneLetter();
    }

    public function getZoneNumber(): int
    {
        return $this->zone_number;
    }

    public function getZoneLetter(): string
    {
        return $this->zone_letter;
    }
}
