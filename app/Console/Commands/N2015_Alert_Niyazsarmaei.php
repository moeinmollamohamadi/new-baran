<?php

namespace App\Console\Commands;

use App\Models\AbPieces;
use App\Models\Hole;
use App\Models\HoleTemp;
use App\Models\Product;
use App\Repository\TempRepository;
use Carbon\Carbon;
use Exception;
use Hekmatinasser\Verta\Verta;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Kavoshgaran\Notification\NotificationMaker;
use Kavoshgaran\Session\SessionManager;

class N2015_Alert_Niyazsarmaei extends Command
{

    protected $signature = 'baran:2015';
    protected $description = '2015: send niyazsarmaei alert to owner';

    public function handle()
    {
        foreach (Hole::query()->cursor() as $hole) {
            try {

                $sarma = TempRepository::sumNiazSarmaieTempInHours($hole->id);
                $txt = "";

                $checkedCount = 0;

                foreach ($hole->owners as $owner) {
                    foreach ($owner->pieces as $piece) {
                        if ($checkedCount >= 4) break; // حداکثر ۴ باغ بررسی شود

                        // گرفتن محصول
                        $product = Product::find($piece['product_id']);

                        if ($product && $product->coolNeed > 0) {
                            $percent = ($sarma / $product->coolNeed) * 100;

                            // فقط باغ‌هایی که کمتر از ۹۰٪ سرمای مورد نیازشان تأمین شده
                            if ($percent < 90) {

                                $txt .= "نیاز سرمایی باغ {$piece['Name']} "
                                    . "{$product->coolNeed} ساعت است و تاکنون "
                                    . number_format($percent, 0) . "% تأمین شده است. ";

                                $checkedCount++;
                            }
                        }
                    }


                    if ($checkedCount > 0 ) {
                        NotificationMaker::make($owner->user->id, 2015, $txt)->register();
                    }
                }

            } catch (Exception $e) {
                continue;
            }
        }
    }
}
