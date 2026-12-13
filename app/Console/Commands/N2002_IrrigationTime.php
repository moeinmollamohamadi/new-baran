<?php

namespace App\Console\Commands;

use App\Models\Owner;
use Illuminate\Console\Command;
use Kavoshgaran\Notification\NotificationMaker;

class N2002_IrrigationTime extends Command
{
    protected $signature = 'baran:2002';
    protected $description = 'Command description';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $owners = Owner::query();

        $owners->whereBetween('DateAbBadi', [now()->addHours(25), now()]);

        $owners->chunk(100, function ($owners) {
            foreach ($owners as $owner) {
                $verta = verta(verta($owner['DateAbBadi']));
                $dstr = $verta->formatDifference();
                $dstr .= " در " . $verta->formatDatetime();
                $text = "نوبت آبیاری شما $dstr می باشد.";
                NotificationMaker::make($owner->user->id, 2002, $text)->register();
            }
        });
        return 0;
    }
}
