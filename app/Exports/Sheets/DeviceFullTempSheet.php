<?php


namespace App\Exports\Sheets;

use App\Models\HoleTemp;
use DateTime;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class DeviceFullTempSheet implements FromCollection, WithTitle, WithHeadings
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
        return 'Temp';
    }

    public function headings(): array
    {
        return ['temp(°c)', 'date', 'time', 'hejri shamsi'];
    }

    public function collection()
    {
        $query = HoleTemp::query()
            ->where('hid', $this->hole_id)
            ->orderBy('id')
            ->select('temp', 'Date', 'Time');

        if ($this->from) $query->whereDate('Date', '>=', $this->from);
        if ($this->to) $query->whereDate('Date', '<=', $this->to);

        return $query->get()->map(function ($item) {
            $item['hejri shamsi'] = verta("{$item['Date']} {$item['Time']}");
            return $item;
        });
    }
}
