<?php

namespace App\Console\Commands;

use App\Models\AbPieces;
use App\Models\Hole;
use App\Models\HoleTemp;
use App\Models\Product;
use Carbon\Carbon;
use Exception;
use Hekmatinasser\Verta\Verta;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Kavoshgaran\Notification\NotificationMaker;
use Kavoshgaran\Session\SessionManager;

class N2013_KhesaratSarmazadegi_70 extends Command
{

    protected $signature = 'baran:2013';
    protected $description = '2013: send Khesarat Sarmazadegi_70 to owner';

    public function handle()
    {
        foreach (Hole::query()->cursor() as $hole) {
            try {

                $txt= "برای ایستگاه {$hole['Name']} در 24 ساعت گذشته  خسارت سرمازدگی 70%   گزارش شده است";


                $minTemp = \App\Models\HoleTemp::query()
                    ->whereHole($hole->id)
                    ->whereBetween('Date', [date('Y-m-d', verta()->subHours(24)->timestamp), date('Y-m-d')
                    ])
                    ->where(function ($query) {
                        $query->whereTime('Time', '>=', verta()->subHours(24)->format('H:i:s'))
                            ->orWhere(function ($query) {
                                $query->whereDate('Date', '=', date('Y-m-d'))
                                    ->whereTime('Time', '<=', date('H:i:s'));
                            });
                    });

                    foreach ($hole->owners as $owner) {

                        $should = 0;

                        foreach ($owner->pieces as $key => $piece) {
                            if ($should >= 3 || $key >= 3) break;
                            if (!$piece->level) continue;

                            if ($minTemp <= $piece->level->sarmazadegi_70_temp)
                            {
                                $should++;
                                break;
                            }

                        }

                }


                    if ($should > 0 ) {
                        NotificationMaker::make($owner->user->id, 2013, $txt)->register();
                    }

            } catch (Exception $e) {
                continue;
            }
        }
    }
}
