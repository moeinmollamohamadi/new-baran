<?php

namespace App\Exports;

use App\Models\Piece;
use DateTime;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Kavoshgaran\GDD\GDD;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DeviceGDDExport implements FromCollection, WithHeadings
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
     * @var Piece
     */
    private $piece;

    public function __construct(DateTime $from, DateTime $to, Piece $piece)
    {
        $this->from = $from;
        $this->to = $to;
        $this->piece = $piece;
    }

    public function headings(): array
    {

        return [
            'gdd',
            'sum',
            'date',
            'hejri shamsi',
        ];
    }

    /**
     * @return Collection
     */
    public function collection()
    {
        $collection = collect([]);

        $sum = 0;

        while ($this->from <= $this->to) {

            $date = $this->from->format('Y-m-d');

            $gdd = GDD::calculateDayGDD($this->piece, $date);
            $sum += $gdd;

            $collection->add([
                'gdd' => $gdd,
                '$sum' => $sum,
                'date' => $date,
                'hejri shamsi' => verta($this->from)->formatDate(),
            ]);

            $this->from = Carbon::parse($this->from)->addDay()->toDateTime();
        }

        return $collection;
    }
}
