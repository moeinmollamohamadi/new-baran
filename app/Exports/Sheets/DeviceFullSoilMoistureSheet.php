<?php


namespace App\Exports\Sheets;

use App\Models\DataSoilMoisture;
use App\Models\DataLight;
use App\Models\DataPressure;
use App\Models\HoleRain;
use App\Models\HoleWind;
use DateTime;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class DeviceFullSoilMoistureSheet implements FromCollection, WithTitle, WithHeadings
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
    private $sensor_id;

    public function __construct(int $sensor_id, $from = null, $to = null)
    {
        $this->from = $from;
        $this->to = $to;
        $this->sensor_id = $sensor_id;
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'SoilMoisture';
    }

    public function headings(): array
    {
        return ['value', 'temp', 'updated_at'];
    }

    public function collection()
    {


        $query = DataSoilMoisture::query()
            ->orderBy('id')
            ->where('sensor_id', $this->sensor_id)
            ->select('value','temp','updated_at')
            ->distinct();


        if ($this->from) $query->whereDate('updated_at', '>=', $this->from);
        if ($this->to) $query->whereDate('updated_at', '<=', $this->to);


        return $query->get()->map(function ($item) {
            $item['updated_at'] = verta("{$item['updated_at']}");
            return $item;
        });
    }
}
