<?php

namespace App\Exports;

use App\Models\HoleRotobat;
use App\Models\Township;
use DateTime;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class HoleRotobatInAdminControllerExport implements FromCollection, WithHeadings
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
            'rotobat',
            'date',
            'hejri shamsi',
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

        return HoleRotobat::query()
            ->join('holes', 'holes.id', '=', 'holerotobats.hid')
            ->select('holerotobats.hid as `hole id`', 'holerotobats.Dev_id as `device id`', 'holerotobats.rotobat as rotobat', 'holerotobats.Date as date', 'holerotobats.Time as time', 'holes.Name as `holen ame`', 'holes.Zone as `utm zone`', 'holes.GpsX as `utm x`', 'holes.GpsY as `utm y`')
            ->whereBetween('holerotobats.Date', [$this->from->format('Y-m-d'), $this->to->format('Y-m-d')])
            ->where('township_id', '=', $this->township)
            ->get()
            ->map(function ($item) use ($town) {

                $item['stats'] = $town->state;
                $item['township'] = $town->name;
                $item['hejri shamsi'] = verta($item['date'])->formatDate();

                return $item;
            });
    }
}
