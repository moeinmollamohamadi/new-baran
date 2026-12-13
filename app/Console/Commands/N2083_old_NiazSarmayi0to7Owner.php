<?php

namespace App\Console\Commands;

use App\Models\Hole;
use App\Models\Notification;
use App\Models\Product;
use App\Repository\TempRepository;
use Exception;
use Hekmatinasser\Verta\Verta;
use Illuminate\Console\Command;

class N2083_old_NiazSarmayi0to7Owner extends Command
{

    protected $signature = 'baran:2083';

    protected $description = '2083: send niaz_sarmayi_0_to_7_owner report';

    public function handle()
    {

        Hole::chunk(100, function ($holes) {

            foreach ($holes as $hole) {

                try {
                    $sarma = TempRepository::sumSefrTaHaftTempInHours($hole->id);

                    $day = Verta::now()->format('%B %d، %Y');

                    foreach ($hole->owners as $owner) {

                        $pieces = $owner->pieces;

                        if (empty($pieces)) continue;

                        $txt = $this->getText($hole['Name'], $pieces, $sarma, $day);

                        if ($txt) Notification::addInfo($owner->user->id, $txt, 'نیاز سرمایی 0 تا 7', date('Y-m-d H:i:s'), date('Y-m-d 10:00:00'), date('Y-m-d 10:00:00'));

                    }
                } catch (Exception $exception) {
                    continue;
                }
            }
        });
    }

    private function getText($hname, $pieces, $sarma, $day): string
    {

        $products = [];

        $txt = 'با سلام';
        $txt .= "\n" . "مجموع نیاز سرمایی صفر تا هفت تامین شده محصولات شما از ایستگاه $hname از تاریخ $day تا امروز به صورت زیر میباشد:";

        $should = false;

        foreach ($pieces as $p) {

            if (in_array($p['product_id'], $products)) continue;

            $products[] = $p['product_id'];

            $p = Product::query()->find($p['product_id']);

            if (empty($p)) continue;

            $percent = ($sarma / $p['coolNeed']) * 100;
            $percent = intval($percent);

            if ($percent > 100) $percent = 100;

            $txt .= "\n" . $p['Name'] . " " . $p['Type'] . " $percent درصد ";

            $should = true;

        }

        return $should ? $txt : '';
    }
}
