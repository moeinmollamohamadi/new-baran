<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Hole;
use App\Models\Piece;
use Kavoshgaran\Services\WaterNeedRepository;

class MonitoringController extends Controller
{
    public function holes()
    {
        return response()->json(

            Hole::query()
                ->get()
                ->map(function ($hole) {

                    return [
                        'id' => $hole->id,
                        'icon' => $hole->getIcon(),
                        'lat' => $hole->lat,
                        'long' => $hole->lon,
                    ];
                })
        );
    }

    public function pieces()
    {
        return response()->json(

            Piece::query()
                ->get()
                ->map(function ($piece) {

                    $field = [];
                    foreach ($piece->field->getGeometries()[0]->getGeometries() as $gps) $field[] = [$gps->latitude, $gps->longitude];

                    return [
                        'id' => $piece->id,
                        'field' => $field,
                        'color' => WaterNeedRepository::niazColor($piece, date('Y-m-d')),
                    ];
                })
        );
    }

    public function devices()
    {
        return response()->json(

            Device::query()
                ->get()
                ->map(function ($device) {

                    return [
                        'id' => $device->id,
                    ];
                }),
        );
    }
}
