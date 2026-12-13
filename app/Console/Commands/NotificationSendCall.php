<?php

namespace App\Console\Commands;

use App\Models\Notification;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class NotificationSendCall extends Command
{
    protected $signature = 'notification:send_call';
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
                ->where('scheduled_call_for', 'like', "$time%")
                ->whereNull('call_at')
                ->get();

            $notifications->each(function ($notification) {
                try {
                    $notification->sendAsCall();
                } catch (Exception $exception) {
                    Log::error($exception->getMessage());
                }
            });

            return 0;
        });
    }
}
