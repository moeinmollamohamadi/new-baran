<?php

namespace App\Console\Commands;

use App\Models\Notification;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class NotificationSendPush extends Command
{

    protected $signature = 'notification:send_push';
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
                ->where('scheduled_push_for', 'like', "$time%")
                ->whereNull('push_at')
                ->get();

            $notifications->each(function ($notification) {
                try {
                    $notification->sendAsPush();
                } catch (Exception $exception) {
                    Log::error($exception->getMessage());
                }
            });

            return 0;
        });
    }
}
