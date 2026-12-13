<?php

namespace App\Exports;

use App\Models\HoleWind;
use App\Models\Township;
use DateTime;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class HoleWindInAdminControllerExport implements FromCollection, WithHeadings
{
    /**
     * @var DateTime
     */
    private $from;
    /**
     * @var DateTime
     */
    private $to;
    private $township;

    public function __construct(DateTime $from, DateTime $to, $township)
    {
        $this->from = $from;
        $this->to = $to;
        $this->township = $township;
    }

    public function headings(): array
    {
        return [
            'hole id',
            'device id',
            'wind speed',
            'date',
            'time',
            'hole name',
            'utm zone',
            'utm x',
            'utm y',
            'state',
            'township',
        ];
    }

    /**
     * @return Collection
     */
    public function collection()
    {
        $town = Township::query()->find($this->township);

        return HoleWind::query()
            ->join('holes', 'holes.id', '=', 'holewinds.hid')
            ->select('holewinds.hid', 'holewinds.Dev_id', 'holewinds.windspeed', 'holewinds.Date', 'holewinds.Time', 'holes.Name as hole_name', 'holes.Zone', 'holes.GpsX', 'holes.GpsY')
            ->whereBetween('holewinds.Date', [$this->from->format('Y-m-d'), $this->to->format('Y-m-d')])
            ->where('township_id', '=', $this->township)
            ->get()
            ->map(function ($item) use ($town) {

                $item['stats'] = $town->state;
                $item['township'] = $town->name;

                return $item;
            });
    }
}
