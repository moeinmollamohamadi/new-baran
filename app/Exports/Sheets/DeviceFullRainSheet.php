<?php


namespace App\Exports\Sheets;

use App\Models\HoleRain;
use App\Models\HoleWind;
use DateTime;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class DeviceFullRainSheet implements FromCollection, WithTitle, WithHeadings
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
        return 'Rain';
    }

    public function headings(): array
    {
        return ['amount_rain(mm)', 'start_rain', 'end_rain'];
    }

    public function collection()
    {
        $query = HoleRain::query()
            ->orderBy('id')
            ->select('amount_rain', 'start_rain', 'end_rain')
            ->where('hole_id', $this->hole_id);


        if ($this->from) $query->whereDate('created_at', '>=', $this->from);
        if ($this->to) $query->whereDate('created_at', '<=', $this->to);

        return $query->get()->map(function ($item) {
            $item['start_rain'] = verta("{$item['start_rain']}");
            $item['end_rain'] = verta("{$item['end_rain']}");
            return $item;
        });
    }
}
