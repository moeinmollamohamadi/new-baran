<?php

namespace App\Exports;

use App\Models\HoleWind;
use DateTime;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class HoleWindInOwnerControllerExport implements FromCollection, WithHeadings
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

    public function __construct(DateTime $from, DateTime $to, int $hole_id)
    {
        $this->from = $from;
        $this->to = $to;
        $this->hole_id = $hole_id;
    }

    public function headings(): array
    {
        return [
            'hole id',
            'wind speed',
            'date',
            'time',
        ];
    }

    /**
     * @return Collection
     */
    public function collection()
    {
        return HoleWind::query()
            ->select('hid', 'windspeed', 'Date', 'Time')
            ->where('hid', $this->hole_id)
            ->whereBetween('Date', [$this->from->format('Y-m-d'), $this->to->format('Y-m-d')])
            ->get();
    }
}
