<?php

namespace App\Listeners\Owner;

use App\Events\Owner\RequestAdded;
use App\Models\ListResponse;
use App\Models\Piece;
use App\Models\SatplatIndex;
use DateTimeImmutable;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Kavoshgaran\SatPlat\SatPlatFiles;

class ProcessOwnerRequestListener implements ShouldQueue
{

    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param RequestAdded $event
     * @return void
     */
    public function handle($event)
    {
        $req = $event->request;

        if ($req->owrequest->command) {
            $piece = $req->piece;

            if ($req->owrequest->command == 'satplat:ndwi') {

                $start = Carbon::parse($piece->owner->DateAbGhabli)->toDateTimeImmutable();
                $end = new DateTimeImmutable();

                try {
                    SatplatIndex::getIndex($piece->sat_plat_id, $start,$end, SatplatIndex::NDWI_INDEX);

                    $req->update(['is_anwsered' => 1, "response" => 'درخواست شما با موفقیت انجام شد.']);

                    ListResponse::query()->create([
                        'reqid' => $req->id,
                        'txtres' => 'درخواست شما با موفقیت انجام شد.',
                    ]);

                } catch (Exception $exception) {
                    $req->update(['is_anwsered' => 1, "response" => 'مشکلی در ارتباط با ماهواره رخ داد. لطفا بعدا مجددا درخواست دهید.']);

                    ListResponse::query()->create([
                        'reqid' => $req->id,
                        'txtres' => 'مشکلی در ارتباط با ماهواره رخ داد. لطفا بعدا مجددا درخواست دهید.',
                    ]);
                }
            }

            if ($req->owrequest->command == 'satplat:ndvi') {

                $start = Carbon::parse($piece->owner->DateAbGhabli)->toDateTimeImmutable();
                $end = new DateTimeImmutable();

                try {
                    SatplatIndex::getIndex($piece->sat_plat_id, $start,$end, SatplatIndex::NDVI_INDEX);

                    $req->update(['is_anwsered' => 1, "response" => 'درخواست شما با موفقیت انجام شد.']);

                    ListResponse::query()->create([
                        'reqid' => $req->id,
                        'txtres' => 'درخواست شما با موفقیت انجام شد.',
                    ]);

                } catch (Exception $exception) {
                    $req->update(['is_anwsered' => 1, "response" => 'مشکلی در ارتباط با ماهواره رخ داد. لطفا بعدا مجددا درخواست دهید.']);

                    ListResponse::query()->create([
                        'reqid' => $req->id,
                        'txtres' => 'مشکلی در ارتباط با ماهواره رخ داد. لطفا بعدا مجددا درخواست دهید.',
                    ]);
                }
            }
        }
    }
}
