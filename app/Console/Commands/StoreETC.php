<?php

namespace App\Console\Commands;

use App\CodeBase\Repositories\Giah\DailyAverageETC;
use App\Models\DailyAverageETCHistory;
use App\Models\Hole;
use Illuminate\Console\Command;

class StoreETC extends Command
{
    protected $signature = 'store:etc';
    protected $description = 'Command description';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        foreach (Hole::query()->cursor() as $hole) {
            foreach ($hole->owners as $owner) {
                foreach ($owner->pieces as $piece) {
                    $etc = DailyAverageETC::etc($piece['id'], $hole['id'], date('Y-m-d'));

                    if($etc == null) continue;

                    DailyAverageETCHistory::query()
                        ->create([
                            'etc' => $etc,
                            'piece_id' => $piece['id'],
                        ]);
                }
            }
        }
    }
}
