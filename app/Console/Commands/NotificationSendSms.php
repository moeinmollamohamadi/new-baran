<?php

namespace App\Console\Commands;

use App\Models\Notification;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;
use Throwable;

class NotificationSendSms extends Command
{
    protected $signature = 'notification:send_sms';
    protected $description = 'Command description';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {


        $time = now()->subMinutes()->format('Y-m-d H:i:');


        dispatch(function () use ($time) {

            $notifications = Notification::query()
                ->where('scheduled_sms_for', 'like', "$time%")
                ->whereNull('sms_at')
                ->get();


            $notifications->each(function ($notification) {
                try {

                    $notification->sendAsSms();
                } catch (Exception $exception) {
                    Log::error($exception->getMessage());
                }
            });

            return 0;
        });
    }
}
