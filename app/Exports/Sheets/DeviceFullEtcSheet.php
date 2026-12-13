<?php
//
//
//namespace App\Exports\Sheets;
//
//use App\Models\DailyAverageETCHistory;
//use App\Models\Piece;
//use App\Models\HoleTemp;
//use DateTime;
//use Maatwebsite\Excel\Concerns\FromCollection;
//use Maatwebsite\Excel\Concerns\WithHeadings;
//use Maatwebsite\Excel\Concerns\WithTitle;
//use Carbon\Carbon;
//use Illuminate\Support\Facades\Cache;
//use Kavoshgaran\Services\WaterNeedRepository;
//class DeviceFullEtcSheet implements FromCollection, WithTitle, WithHeadings
//{
//
//    /**
//     * @var DateTime
//     */
//    private $from;
//    /**
//     * @var DateTime
//     */
//    private $to;
//    /**
//     * @var int
//     */
//    private $hole_id;
//    private $piece_id;
//
//    public function __construct(int $hole_id,int $piece_id, $from = null, $to = null)
//    {
//        $this->from = $from;
//        $this->to = $to;
//        $this->hole_id = $hole_id;
//        $this->piece_id = $piece_id;
//    }
//
//    /**
//     * @return string
//     */
//    public function title(): string
//    {
//        return 'Temp';
//    }
//
//    public function headings(): array
//    {
//        return ['date','waterinput','kc', 'et0station', 'area', 'etc', 'etcfarm' , 'Σ etcfarm','waterrequirement' ];
//    }
//
//    public function collection()
//    {
//        $piece = Piece::find($this->piece_id);
//
//        $area = $piece->area ?? null;
//        $waterinput = $piece->last_ab_sum ?? null;
//        $query = DailyAverageETCHistory::query()
//            ->where('hole_id', $this->hole_id)
//            ->where('piece_id', $this->piece_id)
//            ->orderBy('id')
//            ->select('kc', 'et0', 'etc', 'etcf','created_at','updated_at');
//
//        if ($this->from) $query->whereDate('updated_at', '>=', $this->from);
//        if ($this->to) $query->whereDate('updated_at', '<=', $this->to);
//
//        $etcf=0;
//
//        return $query->get()->map(function ($item) use (
//            &$etcf,
//            $area,
//            $waterinput
//        ) {
//            $etcf += (float) ($item->etcf ?? 0);
//            return [
//                'date' => verta($item['updated_at']),
//                'waterinput' => $waterinput,
////                'date_miladi' => $item['updated_at'],
//                'kc' => $item['kc'],
//                'et0' => $item['et0'],
//                'area' => $area,
//                'etc' => $item['etc'],
//                'etcf' => $item['etcf'],
//                'water_need' => $etcf,
//
//
//            ];
//
//        });
//    }
//}


namespace App\Exports\Sheets;

use App\Models\DailyAverageETCHistory;
use App\Models\Piece;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Kavoshgaran\Services\WaterNeedRepository;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class DeviceFullEtcSheet implements FromCollection, WithTitle, WithHeadings
{
    private $from;
    private $to;
    private $hole_id;
    private $piece_id;

    public function __construct(
        int $hole_id,
        int $piece_id,
            $from = null,
            $to = null
    )
    {
        $this->from = $from;
        $this->to = $to;
        $this->hole_id = $hole_id;
        $this->piece_id = $piece_id;
    }

    public function title(): string
    {
        return 'ETC';
    }

    public function headings(): array
    {
        return [
            'date',
            'waterinput',
            'kc',
            'et0station',
            'area',
            'etc',
            'etcfarm',
            'Σ etcfarm',
            'waterrequirement',
        ];
    }

    public function collection()
    {
        $piece = Piece::find($this->piece_id);

        if (!$piece) {
            return collect();
        }

        $area = $piece->area ?? null;

        // دریافت اطلاعات در همان بازه‌ای که در ویو استفاده می‌شود
        $query = DailyAverageETCHistory::query()
            ->where('hole_id', $this->hole_id)
            ->where('piece_id', $this->piece_id)
            ->orderBy('created_at')
            ->orderBy('id');

        if ($this->from) {
            $query->where(
                'created_at',
                '>=',
                Carbon::parse($this->from)->startOfDay()
            );
        }

        if ($this->to) {
            $query->where(
                'created_at',
                '<=',
                Carbon::parse($this->to)->endOfDay()
            );
        }

        // گروه‌بندی رکوردها بر اساس روز
        $dailyDatas = $query->get()
            ->groupBy(function ($item) {
                return Carbon::parse($item->created_at)
                    ->format('Y-m-d');
            })
            ->map(function ($items) {
                $daily = clone $items->first();

                // میانگین روزانه دقیقاً مشابه ویو
                foreach (['kc', 'et0', 'etc', 'etcf'] as $field) {
                    $values = $items->pluck($field)
                        ->filter(function ($value) {
                            return $value !== null
                                && is_numeric($value);
                        });

                    $daily->{$field} = $values->count() > 0
                        ? $values->avg()
                        : 0;
                }

                $daily->created_at = Carbon::parse(
                    $daily->created_at
                )->startOfDay();

                return $daily;
            })
            ->sortKeys();

        $etcfTotal = 0;

        return $dailyDatas->map(function ($item) use (
            &$etcfTotal,
            $area,
            $piece
        ) {
            // مجموع تجمعی ETCfarm پس از تجمیع روزانه
            $etcfTotal += (float)($item->etcf ?? 0);

            $date = $item->created_at;

            return [
                'date' => verta($date)->format('Y/m/d'),

                // مطابق ویوی فعلی: مقدار ثابت آخرین آب ورودی قطعه
                'waterinput' => $piece->last_ab_sum ?? 0,

                'kc' => round((float)$item->kc, 2),

                'et0' => round((float)$item->et0, 2),

                'area' => $area ?? '-',

                'etc' => round((float)$item->etc, 2),

                'etcf' => round((float)$item->etcf, 2),

                'sigma_etcfarm' => round($etcfTotal, 2),

                'water_need' => $this->waterNeed($piece, $date),
            ];
        })->values();
    }

    private function waterNeed(Piece $piece, $date)
    {
        if (
            !function_exists('pcntl_signal') ||
            !function_exists('pcntl_alarm') ||
            !function_exists('pcntl_async_signals')
        ) {
            return 'درحال محاسبه نیاز آبی';
        }

        $date = Carbon::parse($date)->toDateString();

        $key = "WaterNeedRepository_hole__{$piece->id}_{$date}";

        return Cache::remember($key, 3600, function () use (
            $piece,
            $date
        ) {
            try {
                pcntl_async_signals(true);

                pcntl_signal(SIGALRM, function () {
                    throw new \RuntimeException(
                        'Calculation timeout'
                    );
                });

                pcntl_alarm(5);

                try {
                    return WaterNeedRepository::niazText(
                        $piece,
                        $date
                    );
                } finally {
                    pcntl_alarm(0);
                }
            } catch (\Throwable $e) {
                return null;
            }
        });
    }
}

