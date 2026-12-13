<?php


namespace App\Exports\Sheets;

use App\Models\HoleRotobat;
use DateTime;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class DeviceFullHumiditySheet implements FromCollection, WithTitle, WithHeadings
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
        $query = HoleRotobat::query()
            ->orderBy('id')
            ->where('hid', $this->hole_id)
            ->select('rotobat', 'Date', 'Time');

        if ($this->from) $query->whereDate('Date', '>=', $this->from);
        if ($this->to) $query->whereDate('Date', '<=', $this->to);

        return $query->get()->map(function ($item) {
            $item['hejri shamsi'] = verta("{$item['Date']} {$item['Time']}");
            return $item;
        });
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'Humidity';
    }

    public function headings(): array
    {
        return ['humidity(%)', 'date', 'time', 'hejri shamsi'];
    }
}
