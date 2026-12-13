<?php

namespace App\Console\Commands;

use App\Models\ab_histoty;
use App\Models\AbPieces;
use App\Models\Hole;
use App\Models\Owner;
use App\Models\Piece;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AbCron extends Command
{
    protected $signature = 'update:ab-cron';
    protected $description = 'Change Ab And Set And Unset AbNow';


    public function __construct()
    {
        parent::__construct();
    }


    public function handle()
    {
        $this->checkAndStartIrrigationTurn();

        $this->checkAndEndIrrigationTurn();
    }

    private function checkAndStartIrrigationTurn()
    {




        // only those holes that are active
        $enabledHoles = Hole::query()->pluck('id');
//        $enabledHoles = Hole::query()->where('Status', 1)->pluck('id');

        $abOwners = Owner::query()
            ->whereIn('hid', $enabledHoles)
            ->whereBetween('DateAbBadi', [now()->second(0), now()->second(59)]);
//            ->where(DB::raw('DATE_FORMAT(`DateAbBadi`, \'%Y-%m-%d %H:%i\')'), '=', $now->format('Y-m-d H:i'));

        // AbNow == 1 means it is their turn to irrigation
        $abOwners->update([
            'AbNow' => 1,

            // dar mysql time stamp ha ba updte yek column update mishavand baray prevent bayad dar dastor update update fild time stamp ra ba khodash lahaz kard
            'DateAbBadi' => DB::raw("DateAbBadi")
        ]);

        foreach ($abOwners->cursor() as $abOwner) {

            //Log::debug($abOwner->getFullNameAttribute());
            $ab_history = ab_histoty::query()
                ->create([
                    'oid' => $abOwner['id'],
                    'time' => now(),
                ]);

            $pieces = Piece::query()->where('owner_id', $abOwner['id'])->get();

            foreach ($pieces as $piece) {

                $ab_piece = AbPieces::query()
                    ->where('piece_id', $piece->id)
                    ->where('is_defulat', 1)
                    ->where('ab_id', null)
                    ->latest()->first();

                if ($ab_piece)
                {

                    $ab_piece->update([
                        'ab_id' => $ab_history->id,
                        'date' => date('Y-m-d'),
                        'time' => date('H:i:s'),
                    ]);
                    $piece->update([
                        'last_ab_at' => now(),
                        'last_ab_sum' => $ab_piece->sumAb,
                    ]);
                }else{
                    $ab_piece = AbPieces::query()
                        ->where('piece_id', $piece->id)
                        ->latest()->first();

                    if (isset($ab_piece)){
                        AbPieces::create([
                            'piece_id' => $piece->id,
                            'ab_id' => $ab_history->id,
                            'sumHour' => $ab_piece->sumHour,
                            'sumAb' => $ab_piece->sumAb,
                            'date' => date('Y-m-d'),
                            'time' => date('H:i:s'),
                        ]);
                        $piece->update([
                            'last_ab_at' => now(),
                            'last_ab_sum' => $ab_piece->sumAb,
                        ]);

                    }

                }
            }
        }
    }

    public function checkAndEndIrrigationTurn()
    {

        //////////////////////////////////set AbNow=0 ///////////////////////////////////////////////

        //age now az date_ab_bade+sumhor bozorgtar bood sefr kon abesh tamom shode
        //vaghti sefr mishe date ab bade bayad update bashe
        //->yani bayad be date ghbali be mizan period_day day va ghati  ezafe bashe
        ///-> be sharti 0 mishe ke az date remain ham gozashte bashe ****
        ///IMPOTANT->>>باید در مقایسه حالت کوچکتری هم ثانیه را در نظر نگرفت<<<<
        /// UPADTE DateAbBadi ?????
        ///GHATI SAR AB YENAFAR TAKLIF AB BADISH HENGAM SEFR KARDAN ????
        ///GHATI RA AZ INJA MISHE FAHMID KE EKHTELAF AB REAMAIN VA AB_BADI+SUMHOUR


        //process interrupt in irrigation end
        $end_abs = Owner::query()->Where(DB::raw('DATE(RemainAb)'), '<', now())->whereNotNull('RemainAb');

        foreach ($end_abs->cursor() as $end_ab) {
            $end_ab->update([
                'AbNow' => '0',
                'RemainAb' => null,
                'DateAbGhabli' => now(),
                'DateAbBadi' => Carbon::parse($end_ab->RemainAb)->subHours($end_ab->HourSum)->addDays($end_ab->PriodDay),
            ]);
        }

        //process normal irrigation end
        $end_abs = Owner::query()->Where(DB::raw("date_add(DateAbBadi, INTERVAL HourSum*60 MINUTE)"), '<', now())->whereNull('RemainAb');

        foreach ($end_abs->cursor() as $end_ab) {
            $end_ab->update([
                'AbNow' => '0',
                'DateAbGhabli' => now(),
                'DateAbBadi' => Carbon::parse($end_ab->DateAbBadi)->addDays($end_ab->PriodDay),
            ]);
        }

        ///line blew remove for Note
        ////->where('hstatus', '=', 1)->get();
        ///
        ///
        ///
        //$test_owner=Owner::Select(DB::raw("date_add(DateAbBadi, INTERVAL HourSum hour)"))->whereNull('RemainAb')->get();
        //dd($end_abs);

        ////set DateAbBadi //check beetween 2 have remain and end or havent remain and end


        ///if server downed!!
        /*       $downeds = Owner::query()->where(DB::raw('DATE(DateAbBadi)'), "<", $now->toDateString())->where('AbNow', '=', 0)->get();
               if (count($downeds) > 0) {

                   foreach ($downeds as $down) {
                       $data_ab_next = $down->DateAbBadi;

                       ///$date_ab_next
                       if () {///hanooz dar zaman ab hastim ya na

                       } else {///abeshan tamam shode

                       }

                       ///dar har soart bayad date ab badi update bashe
                   }
               }
           }*/
    }
}

