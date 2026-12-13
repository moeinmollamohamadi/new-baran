<?php

namespace App\Exports;

use App\Models\Township;
use DateTime;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class HoleMaxMinTempInAdminControllerExport implements FromCollection, WithHeadings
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
            'hole name',
            'utm x',
            'utm y',
            'utm zone',
            'max',
            'min',
            'date',
            'hejri shamsi',
            'state',
            'township',
        ];
    }

    /**
     * @return Collection
     */
    public function collection()
    {
        $res = DB::select('SELECT Name,GpsX,GpsY,Zone,MAX(temp),MIN(temp),Date FROM holes INNER JOIN holetemps  WHERE holes.id=holetemps.hid and Date between :date1 and :date2 and holes.township_id =:township  GROUP BY Date order by hid', array(

            'date1' => $this->from->format('Y-m-d'),
            'date2' => $this->to->format('Y-m-d'),
            'township' => $this->township,
        ));

        $town = Township::query()->find($this->township);

        return collect($res)->map(function ($item) use ($town) {

            $item['stats'] = $town->state;
            $item['township'] = $town->name;
            $item['hejri shamsi'] = verta($item['date'])->formatDate();

            return $item;
        });
    }
}
