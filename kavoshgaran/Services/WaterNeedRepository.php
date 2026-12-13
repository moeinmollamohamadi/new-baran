<?php


namespace Kavoshgaran\Services;


use App\CodeBase\Repositories\Giah\DailyAverageETC;
use App\Models\AbPieces;
use App\Models\DailyAverageETCHistory;
use App\Models\Piece;
use App\Models\SoilType;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class WaterNeedRepository
{

    /**
     * @param Piece $piece
     * @param $date
     * @return string
     */
    public static function niazColor($piece, $date)
    {

        $waterNeed = 1 - self::niaz($piece, $date);

        $color = 'green';

        if ($waterNeed > 0.5) $color = 'yellow';
        if ($waterNeed > 0.55) $color = 'orange';
        if ($waterNeed > 0.6) $color = 'red';
        if ($waterNeed > 0.8) $color = 'purple';

        return $color;
    }

    /**
     * @param Piece $piece
     * @param $date
     * @return float [-inf, ..., 0, ..., 1]
     */
    public static function niaz(Piece $piece, $date)
    {
        $key = 'niaz__2' . $date . $piece['id'];

        $one_day_in_secs = 3600;

        return Cache::remember($key, $one_day_in_secs, function () use ($piece, $date) {

            $piece->load(['owner', 'hole']);

//            $owner = $piece->owner;
//
//            $hole = $piece->hole;

            $niaz = self::remainWater($piece, $date);

            if ($niaz <= 0) return -1;

            //$ab = $owner['HourSum'] * 60 * 60 * $hole['AbdehiParvaneh'];

            $lastAb=AbPieces::query()->where('piece_id',$piece->id)
                ->orderByDesc('id')
                ->first();

            if (!$lastAb) return -1;

            $hamjm_ab = $lastAb['sumAb'];

            if ($hamjm_ab == 0) return -1;

            return $niaz / $hamjm_ab;

        });
    }

    /**
     * @param Piece $piece
     * @param $date
     * @return float|int
     */
    public static function remainWater($piece, $date)
    {

        $piece->load(['owner', 'hole']);

        $hole = $piece->hole;

        //todo: refactor to use piece last_ab_at & last_ab_sum instead, later
        //$lastAb = $piece->pieceab()->orderByDesc('id')->first();
        $lastAb=AbPieces::query()->where('piece_id',$piece->id)
            ->orderByDesc('id')
            ->first();


        if (!$lastAb) return -1;

        //hajm abiari
        $hamjm_ab = $lastAb['sumAb'];

        $diff_day = Carbon::parse($date)->diffInDays(Carbon::parse($lastAb['Created_at']));

        //taasir jense khak
        $soil=SoilType::query()->find($piece->soil_type_id);

        if ($diff_day>=5 && isset($soil))
            $hamjm_ab -= $hamjm_ab * ($soil->factor ?? 0);

        for ($i = 6; $i < $diff_day; $i++) {

            try {

                $dateString = Carbon::parse($lastAb['Created_at'])->addDays($i)->toDateString();

                $etc = DailyAverageETCHistory::query()
                    ->where('piece_id', $piece->id)
                    ->whereDate('created_at', $dateString)
                    ->value('etc');

                if (!$etc) {
                    $etc = DailyAverageETC::etc($piece->id, $piece->hole_id, $dateString);
                }

                if (!$etc) continue;

                $hamjm_ab -= $piece['area'] * $etc;

            } catch (Exception $e) {

                Log::error($e->getFile() . $e->getLine() . $e->getMessage());
            }
        }

        //shoori ab

        if ($hole['Quality'] >= 4000 && $hole['Quality'] < 8000) {

            $hamjm_ab -= ($hamjm_ab * 10) / 100;
        }

        if ($hole['Quality'] >= 8000 && $hole['Quality'] < 12000) {

            $hamjm_ab -= ($hamjm_ab * 25) / 100;
        }

        if ($hole['Quality'] >= 12000 && $hole['Quality'] < 18000) {

            $hamjm_ab -= ($hamjm_ab * 35) / 100;
        }

        return $hamjm_ab;
    }

    /**
     * @param Piece $piece
     * @param $date
     * @return string
     */
    public static function niazText(Piece $piece, $date)
    {
        $etc=self::niaz($piece, $date);
        if ($etc==-1)
            return 'آبیاری قبلی نامشخص';
        $niaz = 1 - $etc;

        $result = "نامشخص";

        if ($niaz <= 0.1) {
            $result = "بسیار کم";
        } else if ($niaz > 0.1 && $niaz <= 0.25) {
            $result = "کم";
        } else if ($niaz > 0.25 && $niaz <= 0.5) {
            $result = "متوسط";
        } else if ($niaz > 0.5 && $niaz <= 0.7) {
            $result = "زیاد";
        } else if ($niaz > 0.7) {
            $result = "بسیار شدید";
        }

        return $result;
    }
}
