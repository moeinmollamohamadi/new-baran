<?php

namespace App\Jobs;

use App\Models\Hole;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendReleOn implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $hole_id;
    protected $sender_type;
    protected $sender_id;

    /**
     * Create a new job instance.
     *
     * @param $number
     * @return void
     */
    public function __construct($hole_id, $sender_type, $sender_id)
    {
        $this->hole_id = $hole_id;
        $this->sender_type = $sender_type;
        $this->sender_id = $sender_id;
    }


    public function handle()
    {

        ini_set("soap.wsdl_cache_enabled", "0");

        $hole = Hole::query()->findOrFail($this->hole_id);

        sendSMS($hole->HoleMobile, 'r-on', false);

        $hole->update(['ReadCommandRunning' => 1]);
    }
}
