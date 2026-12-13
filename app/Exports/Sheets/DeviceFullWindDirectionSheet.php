<?php


namespace App\Exports\Sheets;

use App\Models\DataSoilMoisture;
use App\Models\DataLight;
use App\Models\DataPressure;
use App\Models\HoleRain;
use App\Models\HoleWind;
use App\Models\HoleWindDirection;
use DateTime;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class DeviceFullWindDirectionSheet implements FromCollection, WithTitle, WithHeadings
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
        return 'wind_direction';
    }

    public function headings(): array
    {
        return ['wind_direction', 'date', 'date_miladi'];
    }

    public function collection()
    {


        $query = HoleWindDirection::query()
            ->orderBy('id')
            ->where('hole_id', $this->hole_id)
//            ->select('value','updated_at')
            ->distinct();


        if ($this->from) $query->whereDate('created_at', '>=', $this->from);
        if ($this->to) $query->whereDate('created_at', '<=', $this->to);

        return $query->get()->map(function ($item) {
            return [
                'wind_direction' => $item->degreeToDirection($item['value']),
                'date' => verta($item['updated_at']),
                'date_miladi' => $item['updated_at'],
            ];
        });    }
}
