<?php

namespace App\Models;

use App\Http\Integrations\Satplat\Requests\SatplatGetTimeSeries;
use App\Http\Integrations\Satplat\SatplatConnector;
use DateTimeImmutable;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Database\Eloquent\Model;
use Sammyjo20\Saloon\Exceptions\SaloonException;
use Sammyjo20\Saloon\Exceptions\SaloonRequestException;

class SatplatTimeseries extends Model
{
    public const UPDATED_AT = null;
    public const CREATED_AT = null;

    protected $guarded = ['id'];
    protected $table = 'satplat_timeseries';



    public const LAI_INDEX = 'LAI';
    public const CHL_INDEX = 'CHL';
    public const NDRE_INDEX = 'NDRE';
    public const NDVI_INDEX = 'NDVI';
    public const NDWI_INDEX = 'NDWI';


    public function piece()
    {
        return $this->belongsTo(Piece::class, 'farm_id', 'sat_plat_id');
    }

    public static function getIndex($farmId, DateTimeImmutable $start, DateTimeImmutable $end, string $type)
    {
        $results = [];

        $con = new SatplatConnector();
        $req = new SatplatGetTimeSeries($farmId, $type, $start, $end);
        $res = $con->send($req)->throw()->json();

        foreach ($res as ['label' => $date, 'value' => $value]) {
            $index = self::query()->where('farm_id', $farmId)->whereDate('date', $date)->where('type', $type)->first();

            if (!$index) {
                $index = self::query()
                    ->create([
                        'farm_id' => $farmId,
                        'date' => $date,
                        'type' => $type,
                        'value' => $value,
                    ]);
            }

            $results[] = $index;
        }

        return $results;
    }
}
