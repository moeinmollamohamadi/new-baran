<?php

namespace App\Console\Commands;

use App\Models\AbPieces;
use App\Models\DevicesControlPump;
use App\Models\Hole;
use App\Models\Owner;
use App\Models\Product;
use Carbon\Carbon;
use Exception;
use Hekmatinasser\Verta\Verta;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Kavoshgaran\Notification\NotificationMaker;
use Kavoshgaran\Session\SessionManager;

class N2008_WeeklyReport extends Command
{

    protected $signature = 'baran:2008';
    protected $description = '2008: send Weekly report to owner';

    public function handle()
    {

         foreach (Hole::query()->cursor() as $hole) {
            try {
                $temp = isset($hole->LastTemp) ? round($hole->LastTemp, 1) : null;
                $rotoobat = isset($hole->LastRotobat) ? round($hole->LastRotobat, 1) : null;
                $wind = isset($hole->LastWindSpeed) ? round($hole->LastWindSpeed, 1) : null;
                $hname = $hole->Name ?? '---';
                $sum_rain = \App\Repository\TempRepository::GetSumRain($hole->id) ;
                $date = verta()->format('Y/m/d');
                $time = verta()->format('H:i');
                $pumpStatus = null;

                // بررسی وجود کنترل پمپ
                $control_pump = DevicesControlPump::query()->where("hole_id", $hole->id)->first();
                if ($control_pump) {
                    $last_date_control_pump = $control_pump->GetLastStatus();
                    if ($last_date_control_pump)
                        $pumpStatus = $last_date_control_pump->status ? 'روشن' : 'خاموش';

                }
                    // ساخت متن گزارش
                $text = "ایستگاه $hname ";
                $text .= "در تاریخ $date و ساعت $time ";
                if ($pumpStatus ) {
                    $text .= " پمپ $pumpStatus ";
                }
                $parts = [];
                if ($temp !== null) {
                    $parts[] = "دمای هوا $temp";
                }
                if ($rotoobat !== null) {
                    $parts[] = "رطوبت هوا $rotoobat";
                }
                if ($wind !== null) {
                    $parts[] = "سرعت باد $wind";
                }
                if ($sum_rain !== null) {
                    $parts[] = "مجموع بارش از مهرماه $sum_rain";
                }

                // اتصال مقادیر به هم
                $text .= implode('، ', $parts);
                $text .= " می‌باشد.";

                foreach ($hole->owners as $owner) {
                    NotificationMaker::make($owner->user->id, 2008, $text)->register();
                }
            } catch (Exception $e) {
                continue;
            }
        }
    }
}
