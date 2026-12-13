<?php


namespace App\Exports\Sheets;

use App\Models\HoleTemp;
use DateTime;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class DeviceFullTempMaxMinSheet implements FromCollection, WithTitle, WithHeadings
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

    public function collection()
    {
        $query = HoleTemp::query()
            ->orderBy('id')
            ->groupBy('Date')
            ->where('hid', $this->hole_id)
            ->selectRaw('max(temp) as temp_max, min(temp) as temp_min,Date');

        if ($this->from) $query->whereDate('Date', '>=', $this->from);
        if ($this->to) $query->whereDate('Date', '<=', $this->to);

        return $query->get()->map(function ($item) {
            $item['hejri shamsi'] = verta("{$item['Date']}")->formatDate();
            return $item;
        });
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'TempMAXMIN';
    }

    public function headings(): array
    {
        return ['temp_max(°c)', 'temp_min(°c)', 'date', 'hejri shamsi'];
    }
}
