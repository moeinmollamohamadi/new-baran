<?php

namespace App\Console\Commands;

use App\Models\Hole;
use Illuminate\Console\Command;

class VipSendUpdateCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'vip:send-update-cmd';


    protected $description = 'send st1 to dev';


    public function __construct()
    {
        parent::__construct();
    }


    public function handle()
    {
        //Get all vip holes
        $holes = Hole::query()->where('need_refresh', true)->get();

        foreach ($holes as $hole) {

            sendSMS($hole->HoleMobile, "st1?-sf", false);

            $hole->update(['ReadCommandRunning' => 1]);
        }
    }
}
