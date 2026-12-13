<?php

namespace App\Console\Commands;

use App\Models\AbPieces;
use App\Models\DataLight;
use App\Models\DropHole;
use App\Models\Hole;
use App\Models\HoleTemp;
use App\Models\Product;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Kavoshgaran\Notification\NotificationMaker;
use Kavoshgaran\Session\SessionManager;

class N2003_warningDrops10 extends Command
{

    protected $signature = 'baran:2003';
    protected $description = '2003: send warning Drops 10%';

    public function handle()
    {
        Hole::chunk(100, function ($holes) {

            foreach ($holes as $hole) {

                try {///60min

                    foreach ($hole->owners as $owner) {

                        $pieces = $owner->pieces;

                        foreach ($pieces as $piece) {

                            try {

                                $pests=\Kavoshgaran\Services\PestService::getPossibilities($piece,now());
                                $txt = "براساس سابقه آفت ";
                                foreach( $pests as $key=>$pest){

                                    $txt .= $pest['pest']['name'];
                                    $txt .= ":";
                                    $txt .= $pest['possibility']*100;
                                    $txt .= "%";

                                }

                                NotificationMaker::make($owner->user->id, 2003, $txt);

                            } catch (Exception $exception) {
                                continue;
                            }
                        }

                    }
                } catch (Exception $exception) {
                    continue;
                }
            }
        });

    }
}
