<?php


namespace App\Exports;

use App\Models\HoleRotobat;
use App\Models\HoleTemp;
use DateTime;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Illuminate\Support\Collection;
class DeviceGreenwichExport implements FromCollection, WithHeadings, WithEvents
{
    protected $holeId;
    protected $from;
    protected $to;

    public function __construct($holeId, $from = null, $to = null)
    {
        $this->holeId = $holeId;
        $this->from = $from;
        $this->to = $to;
    }

    public function headings(): array
    {
        return [
            'تاریخ شمسی',
            'تاریخ میلادی',

            '03:00',
            '06:00',
            '09:00',
            '12:00',
            '15:00',
            '18:00',
            '21:00',
            '24:00',
            'حداکثر دما',
            'حداقل دما',

            '',

            '03:00',
            '06:00',
            '09:00',
            '12:00',
            '15:00',
            '18:00',
            '21:00',
            'حداکثر رطوبت',
            'حداقل رطوبت',

        ];
    }

    public function collection()
    {

        $tempQuery = HoleTemp::where('hid', $this->holeId);

        if ($this->from)
            $tempQuery->whereDate('Date', '>=', $this->from);

        if ($this->to)
            $tempQuery->whereDate('Date', '<=', $this->to);

        $temps = $tempQuery
            ->orderBy('Date')
            ->orderBy('Time')
            ->get();


        $rotQuery = HoleRotobat::where('hid', $this->holeId);

        if ($this->from)
            $rotQuery->whereDate('Date', '>=', $this->from);

        if ($this->to)
            $rotQuery->whereDate('Date', '<=', $this->to);

        $rots = $rotQuery
            ->orderBy('Date')
            ->orderBy('Time')
            ->get();


        $tempData = $this->calculateAverage($temps, 'temp');
        $rotData = $this->calculateAverage($rots, 'rotobat');


        $dates = array_unique(array_merge(
            array_keys($tempData),
            array_keys($rotData)
        ));

        sort($dates);

        $result = [];

        foreach ($dates as $date) {
            $tempValues = array_filter($tempData[$date] ?? [], fn($v) => $v !== '');
            $rotValues  = array_filter($rotData[$date] ?? [], fn($v) => $v !== '');

            $minTemp = count($tempValues) ? min($tempValues) : '-';
            $maxTemp = count($tempValues) ? max($tempValues) : '-';

            $minRot = count($rotValues) ? min($rotValues) : '-';
            $maxRot = count($rotValues) ? max($rotValues) : '-';

            $result[] = [

                // تاریخ شمسی
                verta($date)->format('l j F Y'),

                // تاریخ میلادی
                date(' j F Y', strtotime($date)),

                // Temp
                $tempData[$date]['03:00'] ?? '',
                $tempData[$date]['06:00'] ?? '',
                $tempData[$date]['09:00'] ?? '',
                $tempData[$date]['12:00'] ?? '',
                $tempData[$date]['15:00'] ?? '',
                $tempData[$date]['18:00'] ?? '',
                $tempData[$date]['21:00'] ?? '',
                $tempData[$date]['24:00'] ?? '',
                // حداکثر دما
                $maxTemp,

                // حداقل دما
                $minTemp,

                '',

                // Humidity
                $rotData[$date]['03:00'] ?? '',
                $rotData[$date]['06:00'] ?? '',
                $rotData[$date]['09:00'] ?? '',
                $rotData[$date]['12:00'] ?? '',
                $rotData[$date]['15:00'] ?? '',
                $rotData[$date]['18:00'] ?? '',
                $rotData[$date]['21:00'] ?? '',

                // حداکثر رطوبت
                $maxRot,

                // حداقل رطوبت
                $minRot,
            ];
        }

        return new Collection($result);
    }

    private function calculateAverage($rows, $field)
    {
        $data = [];

        foreach ($rows as $row) {

            $slot = $this->nearestSlot($row->Time);

            $data[$row->Date][$slot][] = $row->$field;
        }

        foreach ($data as $date => $slots) {

            foreach ($slots as $slot => $values) {

                $data[$date][$slot] = round(
                    array_sum($values) / count($values),
                    2
                );
            }
        }

        return $data;
    }

    private function nearestSlot($time)
    {
        $current = strtotime($time);

        $slots = [
            '03:00',
            '06:00',
            '09:00',
            '12:00',
            '15:00',
            '18:00',
            '21:00',
            '24:00',
        ];

        $nearest = null;
        $minDiff = PHP_INT_MAX;

        foreach ($slots as $slot) {

            $slotTime = $slot == '24:00'
                ? strtotime('23:59:59')
                : strtotime($slot);

            $diff = abs($current - $slotTime);

            if ($diff < $minDiff) {
                $minDiff = $diff;
                $nearest = $slot;
            }
        }

        return $nearest;
    }

    public function registerEvents(): array
    {
        return [

            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet;

                /*
                 * یک سطر اول اضافه کن
                 */
                $sheet->insertNewRowBefore(1, 2);

                /*
                 * عنوان اصلی
                 */
                $sheet->mergeCells('A1:V1');

                $sheet->setCellValue(
                    'A1',
                    'جدول ثبت داده های روزانه دما و رطوبت فارم ها'
                );

                /*
                 * عنوان دما
                 */
                $sheet->mergeCells('C2:L2');

                $sheet->setCellValue(
                    'C2',
                    'دمای هوا بر حسب درجه سانتی گراد'
                );

                /*
                 * عنوان رطوبت
                 */
                $sheet->mergeCells('M2:V2');

                $sheet->setCellValue(
                    'M2',
                    'رطوبت نسبی هوا بر حسب درصد'
                );

                /*
                 * عنوان تاریخ
                 */
                $sheet->mergeCells('A2:B2');
                $sheet->setCellValue(
                    'A2',
                    'تاریخ'
                );

                $sheet->setCellValue('A3', 'شمسی');
                $sheet->setCellValue('B3', 'میلادی');

                /*
                 * رنگ عنوان اصلی
                 */
                $sheet->getStyle('A1:V1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 16,
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'color' => [
                            'rgb' => 'C6E0B4'
                        ]
                    ]
                ]);

                /*
                 * رنگ عنوان تاریخ
                 */
                $sheet->getStyle('A2:B2')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 14,
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'color' => [
                            'rgb' => 'FFF200'
                        ]
                    ]
                ]);

                /*
                 * عنوان دما
                 */
                $sheet->getStyle('C2:L2')->applyFromArray([
                    'font' => [
                        'bold' => true,
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'color' => [
                            'rgb' => 'F4B183'
                        ]
                    ]
                ]);

                /*
                 * عنوان رطوبت
                 */
                $sheet->getStyle('M2:V2')->applyFromArray([
                    'font' => [
                        'bold' => true,
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'color' => [
                            'rgb' => 'FFD966'
                        ]
                    ]
                ]);

                /*
                 * ردیف ساعت ها
                 */
                $sheet->getStyle('A3:V3')->applyFromArray([
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'color' => [
                            'rgb' => 'FCE4D6'
                        ]
                    ]
                ]);

                /*
                 * همه جدول
                 */
                $lastRow = $sheet->getHighestRow();

                $sheet->getStyle("A1:V{$lastRow}")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                /*
                 * وسط چین
                 */
                $sheet->getStyle("A1:V{$lastRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getStyle("A1:V{$lastRow}")
                    ->getAlignment()
                    ->setVertical(Alignment::VERTICAL_CENTER);

                $sheet->getColumnDimension('A')->setAutoSize(true);
                $sheet->getColumnDimension('B')->setAutoSize(true);
                $sheet->getColumnDimension('U')->setAutoSize(true);
                $sheet->getColumnDimension('V')->setAutoSize(true);

                for ($i = 1; $i <= $lastRow; $i++) {
                    $sheet->getRowDimension($i)->setRowHeight(28);
                }

            }

        ];
    }

}
