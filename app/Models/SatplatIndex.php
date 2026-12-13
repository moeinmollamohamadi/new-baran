<?php

namespace App\Models;

use App\Http\Integrations\Satplat\Requests\SatplatGetIndex;
use App\Http\Integrations\Satplat\Requests\SatplatProcessFarm;
use App\Http\Integrations\Satplat\SatplatConnector;
use DateTimeImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Bus;

class SatplatIndex extends Model
{
    public const UPDATED_AT = null;
    public const CREATED_AT = null;

    protected $guarded = ['id'];
    protected $table = 'satplat_indexes';
    protected $casts = ['data' => 'array'];



    public const LAI_INDEX = 'LAI';
    public const CHL_INDEX = 'CHL';
    public const NDRE_INDEX = 'NDRE';
    public const NDVI_INDEX = 'NDVI';
    public const NDWI_INDEX = 'NDWI';


    public function piece()
    {
        return $this->belongsTo(Piece::class, 'farm_id', 'sat_plat_id');
    }

    private static function getFarmFiles($farmId, DateTimeImmutable $start, DateTimeImmutable $end): mixed
    {
        $con = new SatplatConnector();
        $req = new SatplatProcessFarm($farmId, $start, $end);
        return $con->send($req)->throw()->json();
    }

    private static function processFarmFile($farmId, string $filename, $type)
    {
        $con = new SatplatConnector();
        $req = new SatplatGetIndex($farmId, $filename, $type);
        return $con->send($req)->throw()->json();
    }

    public static function getIndex($farmId, DateTimeImmutable $start, DateTimeImmutable $end, string $type)
    {
        $results = [];

        $files = self::getFarmFiles($farmId, $start, $end);

        foreach ($files as ['file_name' => $filename, 'date' => $date]) {
            $index = self::query()->where('farm_id', $farmId)->whereDate('date', $date)->where('type', $type)->first();

            if (!$index) {
                $data = self::processFarmFile($farmId, $filename, $type);

                $index = self::query()
                    ->create([
                        'farm_id' => $farmId,
                        'date' => $date,
                        'type' => $type,
                        'data' => $data,
                    ]);
            }

            $results[] = $index;
        }

        return $results;
    }
}
