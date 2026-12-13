<?php

namespace App\Console\Commands;

use App\Jobs\Hour24\AlertForDisconnectedDevices;
use Illuminate\Console\Command;

class DisconnectedDevices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'alert:disconnected-device';


    protected $description = 'send sms to baran admin disconnected device';


    public function __construct()
    {
        parent::__construct();
    }


    public function handle()
    {
        dispatch(new AlertForDisconnectedDevices());
    }
}
