<?php


namespace App\Exports\Sheets;

use App\Models\DataLight;
use App\Models\DataPressure;
use App\Models\HoleRain;
use App\Models\HoleWind;
use DateTime;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class DeviceFullPressureSheet implements FromCollection, WithTitle, WithHeadings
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

    /**
     * @return string
     */
    public function title(): string
    {
        return 'Pressure';
    }

    public function headings(): array
    {
        return ['value(ps)', 'updated_at'];
    }

    public function collection()
    {

        $query = DataPressure::query()
            ->orderBy('id')
            ->where('hole_id', $this->hole_id)
            ->select('value','updated_at')
            ->distinct();
        if ($this->from) $query->whereDate('updated_at', '>=', $this->from);
        if ($this->to) $query->whereDate('updated_at', '<=', $this->to);


        return $query->get()->map(function ($item) {
            $item['updated_at'] = verta("{$item['updated_at']}");
            return $item;
        });
    }
}
