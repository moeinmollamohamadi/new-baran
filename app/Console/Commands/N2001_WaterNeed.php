<?php

namespace App\Console\Commands;

use App\Models\Owner;
use Exception;
use Illuminate\Console\Command;
use Kavoshgaran\Notification\NotificationMaker;
use Kavoshgaran\Services\WaterNeedRepository;

class N2001_WaterNeed extends Command
{
    protected $signature = 'baran:2001';

    protected $description = '2001: send water need report';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $owners = Owner::query()
            ->whereBetween('DateAbBadi', [now()->addHours(25), now()])
            ->cursor();

        foreach ($owners as $owner) {
            $pieces = $owner
                ->pieces()
                ->valid()
                ->get();

            $text = " باغ های ایستگاه {$owner->hole['Name']} نیاز آبی زیادی دارند:";

            $should = 0;

            foreach ($pieces as $piece) {
                try {
                    if ($should==4) break;
                    $etc = WaterNeedRepository::niaz($piece, date('Y-m-d'));
                    if ($etc!=-1)
                    {
                        $niaz = 1 - $etc;
                     if ($niaz > 0.5 && $niaz <= 0.7)
                     {
                         $text .= "\n{$piece['Name']}:" . "زیاد";
                         $should++;
                     }
                     else if ($niaz > 0.7)
                     {
                         $text .= "\n{$piece['Name']}:" . "بسیار شدید";
                         $should++;
                     }
                    }
                } catch (Exception $e) {
                    continue;
                }
            }

            if ($should > 0 && $should < 4) NotificationMaker::make($owner->user->id, 2001, $text)->register();
        }
    }
}
