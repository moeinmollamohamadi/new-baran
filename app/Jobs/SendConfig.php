<?php

namespace App\Jobs;

use App\Models\DataControlPump;
use App\Models\DeviceConfigHistory;
use App\Models\DevicesControlPump;
use App\Models\Hole;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendConfig implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $mobile;
    protected $sender_id = 0;
    protected $command;
    protected $hole;
    protected $hid;

    public function __construct(string $mobile, string $command, $hid, $sender_type, $sender_id)
    {
        $this->mobile = $mobile;
        $this->command = $command;
        $this->hid = $hid;
        $this->sender_id = $sender_id ?? null;

//        // what the f***
//        if ($sender_type == 'new') $this->sender_id = $sender_id;
    }

    public function handle()
    {
        sendSMS($this->mobile, $this->command, false);


        $this->hole = Hole::query()->find($this->hid);

        $this->hole->update(['ReadCommandRunning' => 1]);


        $control_pump=DevicesControlPump::query()
            ->where('sim_number',$this->mobile)
            ->first();

        if ( $control_pump && !empty($this->sender_id)){
            DeviceConfigHistory::query()
                ->create([
                    'device_id' => $control_pump->id,
                    'user_id' => $this->sender_id,
                    'config' => $this->command,
                ]);
        }
        elseif( $this->hole && !empty($this->sender_id)){
            DeviceConfigHistory::query()
                ->create([
                    'device_id' => $this->hole->Dev_Id,
                    'user_id' => $this->sender_id,
                    'config' => $this->command,
                ]);
        }
    }
}
