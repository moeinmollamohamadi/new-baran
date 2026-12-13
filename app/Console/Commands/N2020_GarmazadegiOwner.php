<?php

namespace App\Console\Commands;

use App\Models\Hole;
use App\Models\HoleSumTemp;
use App\Models\HoleTemp;
use App\Models\Product;
use App\Models\SettingNotification;
use App\Repository\TempRepository;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Kavoshgaran\Notification\NotificationMaker;
use PhpParser\Node\Stmt\If_;

class N2020_GarmazadegiOwner extends Command
{

    protected $signature = 'baran:2020';

    protected $description = '2020: send garmazadegi_owner report';

    public function handle()
    {

        foreach (Hole::query()->cursor() as $hole) {
            try {
                    $records = HoleTemp::query()
                        ->whereDate('created_at', today())
                        ->where('hid', $hole->id)
                        ->where('temp', '>=', 38)
                        ->orderBy('created_at')
                        ->get();
                    if ($records->isNotEmpty() && $records->first()->created_at->lt(now()->subHours(4))) {

                        $windspeed=round($hole['LastWindSpeed'], 1);
                        $rotobat=round($hole['LastRotobat'], 1);
                        $light=$hole->GetLastLightValue(Carbon::now());

                        $text = " درباغات ایستگاه {$hole->Name} ";
                        $text .= "هم‌اکنون بیش از ۴ ساعت است که دما بالاتر از ۳۸ ";

                        $details = [];

                        if ($windspeed) {
                            $details[] = "سرعت باد {$windspeed} ";
                        }
                        if ($light) {
                            $details[] = "شدت نور {$light} ";
                        }
                        if ($rotobat) {
                            $details[] = "رطوبت هوا {$rotobat}";
                        }

                        if (!empty($details)) {
                            $text .= '، ' . implode('، ', $details);
                        }

                        $text .= ' می‌باشد.';


                        foreach ($hole->owners as $owner) {
                            NotificationMaker::make($owner->user->id, 2020, $text)->register();
                        }

                    }


            } catch (Exception $e) {
                continue;
            }
        }
    }
}
