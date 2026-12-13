<?php


namespace App\Exports\Sheets;

use App\Repository\TempRepository;
use DateTime;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class DeviceFullNiazSheet implements FromArray, WithTitle, WithHeadings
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
        return 'Niaz';
    }

    public function headings(): array
    {
        return ['garma (hour)', 'sarma (hour)', 'from', 'to', 'hejri shamsi from', 'hejri shamsi to'];
    }

    public function array(): array
    {
        $g = TempRepository::getSumTempHighInHour($this->hole_id, $this->from, $this->to);
        $s = TempRepository::getSumTempNiazSarmaieInHour($this->hole_id, $this->from, $this->to);

        return [
            [
                'garma (hour)' => $g,
                'sarma (hour)' => $s,
                'from' => $this->from,
                'to' => $this->to,
                'hejri shamsi from' => verta($this->from)->formatDate(),
                'hejri shamsi to' => verta($this->to)->formatDate(),
            ]
        ];
    }
}
