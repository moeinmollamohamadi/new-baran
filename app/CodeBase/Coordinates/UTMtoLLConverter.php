<?php


namespace App\CodeBase\Coordinates;


use Exception;

class UTMtoLLConverter implements LLOBJInterface
{

    private $lat;
    private $long;
    private $validated;

    /**
     * UTMtoLLConverter constructor.
     * @param $x
     * @param $y
     * @param $zone_number
     * @param $zone_letter
     * @throws Exception
     */

    public function __construct($x, $y, $zone_number, $zone_letter = '')
    {
        if (empty($x) || empty($y) || empty($zone_number)) {
            $this->lat = 0;
            $this->long = 0;
        } else {
            $GP = new GPoint();
            $GP->setUTM($x, $y, $zone_number . $zone_letter);
            $GP->convertTMtoLL();
            $this->lat = round($GP->lat, 12);
            $this->long = round($GP->long, 12);
            $this->validated = CoordainateValidator::validateUTM($x, $y, $zone_number . $zone_letter);
        }
    }

    /**
     * @param float $x
     * @param float $y
     * @param string $zone_number
     * @param string $zone_letter
     * @return LLOBJInterface
     * @throws Exception
     */
    public static function convert($x, $y, $zone_number, $zone_letter = ''): LLOBJInterface
    {

        return new static($x, $y, $zone_number, $zone_letter);
    }

    /**
     * @param UTMOBJInterface $utm
     * @return LLOBJInterface
     * @throws Exception
     */
    public static function from(UTMOBJInterface $utm): LLOBJInterface
    {

        return new static($utm->getX(), $utm->getY(), $utm->getZoneNumber(), $utm->getZoneLetter());
    }

    public function isValidated(): bool
    {
        return $this->validated;
    }

    public function getLat(): float
    {
        return $this->lat;
    }

    public function getLong(): float
    {
        return $this->long;
    }

}
