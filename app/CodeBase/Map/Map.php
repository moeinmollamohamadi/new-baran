<?php


namespace App\CodeBase\Map;

use App\Models\Owner;
use App\Models\Piece;
use Exception;
use Illuminate\Support\Facades\Cache;
use Kavoshgaran\Services\WaterNeedRepository;

class Map
{
    public static function getHolePieces($holes)
    {

        $now = now()->toDateString();
        $pieces = [];

        foreach ($holes as $h) {

            $AvaibleOwners = Owner::query()->where('hid', $h->id)
                ->where('Is_Active_Sms', '1')
                ->where(function ($query) {
                    $query->where('Sms_Start_Time', null)
                        ->orwhere(function ($query) {
                            $time_now = date('H:i:s');
                            $query->where('Sms_Start_Time', "<=", $time_now)
                                ->where('Sms_End_Time', ">=", $time_now);
                        });
                })->get();

            foreach ($AvaibleOwners as $owner)
                foreach (Piece::query()->where('owner_id', $owner->id)->with('product')->get() as $piece) {

                    $piecePoints = self::cachePiecePoints($owner, $h, $piece, $now);

                    array_push($pieces, $piecePoints);
                }

        }

        return $pieces;
    }

    private static function cachePiecePoints($owner, $h, $piece, $now)
    {

        return Cache::remember("AmirMapCachePiecePoints:$piece:$now:$h->id:$owner->id", 65, function () use ($owner, $h, $piece, $now) {

            return self::PiecePoints($owner, $h, $piece, $now);
        });
    }

    private static function PiecePoints($owner, $h, $piece, $now)
    {

        $points = [];

        if ($piece->field) {
            foreach ($piece->filed->getGeometries()[0]->getGeometries() as $gps) {

                $LAT = $gps->latitude;
                $LON = $gps->longitude;

                array_push($points, ['lat' => $LAT, 'lon' => $LON]);
            }
        }

        $centerLat = $piece->location ? $piece->location->latitude : null;
        $centerLon = $piece->location ? $piece->location->longitude : null;

        return [
            'points' => $points,
            'piece' => $piece,
            'name' => $piece->Name,
            'owner' => $owner,
            'hole' => $h,
            'device' => $h->device,
            'id' => $piece->id,
            'centerLat' => $centerLat,
            'centerLon' => $centerLon,
            'niaz' => self::niaz($piece, $now),
        ];

    }

    private static function niaz($piece, $now)
    {
        try {
            return WaterNeedRepository::niaz($piece, $now);
        } catch (Exception $exception) {
            return " خطا در گرفتن نیاز آبی";
        }
    }

    public static function getPoints($holes)
    {
        $points = [];

        foreach ($holes as $hole) {

            array_push($points, [
                'id' => $hole->id,
                'lat' => $hole->lat,
                'lon' => $hole->lon,
                'Name' => $hole->hName ?? 'نام ایستگاه یافت نشد',
                'hole' => $hole,
                'device' => $hole->device
            ]);
        }

        return $points;
    }

    public static function getPiecePoints($h, $owner, $piece)
    {
        $now = now()->toDateString();

        if (empty($piece)) return [];

        return self::cachePiecePoints($owner, $h, $piece, $now);
    }

}
