<?php

namespace App\Exports;

use App\CodeBase\Repositories\Giah\DailyAverageETC;
use App\Models\Piece;
use Carbon\Carbon;
use DateTime;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PieceEtcExport implements FromCollection, WithHeadings
{
    /**
     * @var int
     */
    private $piece_id;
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
    /**
     * @var float
     */
    private $area;

    /**
     * EtcInAdminControllerExport constructor.
     * @param int $piece_id
     * @param int $hole_id
     * @param DateTime $from
     * @param DateTime $to
     */
    public function __construct(int $piece_id, int $hole_id, float $area, DateTime $from, DateTime $to)
    {

        $this->piece_id = $piece_id;
        $this->from = $from;
        $this->to = $to;
        $this->hole_id = $hole_id;
        $this->area = $area;
    }

    public function headings(): array
    {

        return [
            'etc_0',
            'kc',
            'etc',
            'area',
            'etc_f',
            'etzsum',
            'water_need',
            'date_j',
            'date_g',

//            'water need (liter)',
//            'water need (m3)',
        ];
    }

    /**
     * @return Collection
     */
    public function collection()
    {



        $data = [];

        $from = Carbon::instance($this->from);
        $to = Carbon::instance($this->to);

        $piece = Piece::query()->find($this->piece_id);

        $etzsum=0;
        while ($from->diffInDays($to, false) >= 0) {


            $etc = DailyAverageETC::etc($this->piece_id, $this->hole_id, $from->toDateString());
            if($etc == null){
                $from->addDay();
                continue;
            }

            $kc = DailyAverageETC::getKC($this->piece_id, $from->toDateString());
            $area = $this->area;
            $water_need = \Kavoshgaran\Services\WaterNeedRepository::niazText($piece, $from->toDateString());
            $etzsum+=round($etc*$area, 1);

//            $litre = $etc * $area;
//            $m3 = $litre * 0.001;

            $data[] = [
                'etc_0' => round($etc/$kc, 1),
                'kc' => round($kc, 1),
                'etc' => round($etc, 1),
                'area' => round($area, 1),
                'etc_f' => round($etc*$area, 1),
                'etzsum' => $etzsum,
                'water_need' => $water_need,
                'date_j' => verta($from->toDateTime())->formatDate(),
                'date_g' => $from->toDateString(),

//                'water_need_(litre)' => round($litre, 2),
//                'water_need_(m3)' => round($m3, 2),
            ];


            $from->addDay();
        }



        //return $data;
        return collect($data);
    }
}
