<?php

namespace App\Console\Commands;

use App\Models\Agricul;
use App\Models\Agrihole;
use App\Models\Hole;
use App\Models\User;
use Exception;
use Illuminate\Console\Command;
use Kavoshgaran\Notification\NotificationMaker;

class N2054_NeedSetLevel extends Command
{
    protected $signature = 'baran:2054';

    protected $description = '';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $holes = Hole::query()
            ->cursor();

        foreach ($holes as $hole) {
            $pieces = $hole
                ->pieces()
                ->valid()
                ->cursor();

            $text = "باغ های ایستگاه {$hole['Name']} نیاز به تعیین مرحله رشد دارند:";

            $should = 0;

            foreach ($pieces as $piece) /////نام باغ ننویسد
            {
                try {
                    if ($piece->isLevelSet()) continue;

                    $text .= "\n{$piece['Name']}";

                    $should++;
                } catch (Exception $e) {
                    continue;
                }
            }
            
            $agri_ids = Agrihole::query()->where('hid', $hole->id)->pluck('agid');
            $agri_mobs = Agricul::query()->find($agri_ids)->pluck('Mobile');
            $user_ids = User::query()->whereIn('mobile', $agri_mobs)->pluck('id');

            if ($should > 0 && $should < 4) {
                $text = "لطفا نسبت به تعیین مرحله رشد باغ های ایستگاه {$hole['Name']} اقدام فرمایید.";
            }
            foreach ($user_ids as $id) NotificationMaker::make($id, 2054, $text)->register();
        }
    }
}
