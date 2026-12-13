<?php


namespace App\Exports\Sheets;

use App\Models\DataDeviceWaterLevel;
use App\Models\DevicesWaterLevel;
use App\Models\HoleRotobat;
use DateTime;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class DeviceFullWaterLevelSheet implements FromCollection, WithTitle, WithHeadings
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
    private $device_id;
    private $device;

    public function __construct(int $device_id, $from = null, $to = null)
    {
        $this->from = $from;
        $this->to = $to;
        $this->device_id = $device_id;
    }

    public function collection()
    {
        $this->device=DevicesWaterLevel::query()->find($this->device_id );
        $query = DataDeviceWaterLevel::query()
            ->orderBy('id')
            ->where('device_id',$this->device_id )
            ->select('saltiness','oxygen','height','updated_at');


        if ($this->from) $query->whereDate('updated_at', '>=', $this->from);
        if ($this->to) $query->whereDate('updated_at', '<=', $this->to);

        return $query->get()->map(function ($item) {
            $depth=$item->height-$this->device->distance;
            $volume=$this->device->CalculateVolume($depth);



            $item['hajme ab estakhr'] = $volume;
            $item['hejri shamsi'] = verta("{$item['updated_at']}");

            return $item;
        });
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'Water_level';
    }

    public function headings(): array
    {
        return ['saltiness', 'oxygen', 'height', 'updated_at','hajme ab estakhr', 'hejri shamsi'];
    }
}
