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

class N2014_Niyazsarmaei_0 extends Command
{

    protected $signature = 'baran:2014';
    protected $description = '2014: send niyazsarmaei under 0 to owner';

    public function handle()
    {
        foreach (Hole::query()->cursor() as $hole) {
            try {
                $txt = "برای ایستگاه {$hole['Name']} مجموع ساعات دمای زیر 0 درجه تا امروز ";
                $sarma = TempRepository::sumZirSefrTempInHours($hole->id);
                $txt .= "{$sarma} ساعت ثبت شده است. ";

                $checkedCount = 0;

                foreach ($hole->owners as $owner) {

                    foreach ($owner->pieces as $piece) {
                        if ($checkedCount >= 4) break;

                        // گرفتن محصول
                        $product = Product::find($piece['product_id']);

                        // اگر محصول معتبر و دارای نیاز سرمایی (ریزِش) است
                        if ($product && $product->rizesh > 0) {
                            $percent = ($sarma / $product->rizesh) * 100;

                            // فقط باغ‌هایی که حداقل ۹۰٪ سرمای مورد نیازشان تأمین شده
                            if ($percent >= 90) {
                                $txt .= "باغ {$piece['Name']} به {$product->rizesh} ";
                                $checkedCount++;
                            }
                        }
                    }


                    $txt .= " ساعت سرما نیاز دارد";

                    if ($checkedCount > 0 ) {
                        NotificationMaker::make($owner->user->id, 2014, $txt)->register();
                    }
                }

            } catch (Exception $e) {
                continue;
            }
        }
    }
}
