<?php

namespace App\Console\Commands;

use App\Models\HoleTemp;
use Illuminate\Console\Command;

class LastTempForTest extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'comeon:online';


    protected $description = 'Command description';


    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        HoleTemp::query()->whereDate('Date', now()->addMonth(-7))->update(['Date' => date('Y-m-d')]);
        return 0;
    }
}
