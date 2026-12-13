<?php

namespace App\Exports;

use App\Exports\Sheets\DeviceFullHumiditySheet;
use App\Exports\Sheets\DeviceFullLightSheet;
use App\Exports\Sheets\DeviceFullNiazSheet;
use App\Exports\Sheets\DeviceFullPressureSheet;
use App\Exports\Sheets\DeviceFullRainSheet;
use App\Exports\Sheets\DeviceFullTempMaxMinSheet;
use App\Exports\Sheets\DeviceFullTempSheet;
use App\Exports\Sheets\DeviceFullWindDirectionSheet;
use App\Exports\Sheets\DeviceFullWindSheet;
use DateTime;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class DeviceFullExport implements WithMultipleSheets
{
    /**
     * @var DateTime
     */
    private $from;
    /**
     * @var DateTime
     */
    private $to;
    /**
     * @var int
     */
    private $hole_id;

    public function __construct(int $hole_id, $from = null, $to = null)
    {
        $this->from = $from;
        $this->to = $to;
        $this->hole_id = $hole_id;
    }

    public function sheets(): array
    {
        return [
            new DeviceFullTempSheet($this->hole_id, $this->from, $this->to),
            new DeviceFullWindSheet($this->hole_id, $this->from, $this->to),
            new DeviceFullHumiditySheet($this->hole_id, $this->from, $this->to),
            new DeviceFullTempMaxMinSheet($this->hole_id, $this->from, $this->to),
            new DeviceFullNiazSheet($this->hole_id, $this->from, $this->to),
            new DeviceFullLightSheet($this->hole_id, $this->from, $this->to),
            new DeviceFullPressureSheet($this->hole_id, $this->from, $this->to),
            new DeviceFullWindDirectionSheet($this->hole_id, $this->from, $this->to),
            new DeviceFullRainSheet($this->hole_id, $this->from, $this->to),
//            new DeviceFullEhtemalSarmaZadegiSheet($this->hole_id,$this->from,$this->to),
        ];
    }
}
