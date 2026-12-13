<?php

namespace App\Console\Commands;

use App\Models\SettingNotification;
use Illuminate\Console\Command;

class InitialSettingNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'initial:setting-notifications';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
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
        foreach (config('notifications.setting') as $code => $setting) {

            $exists = SettingNotification::query()->where('code', $code)->exists();

            if (!$exists) {
                SettingNotification::query()->create([

                    'disabled' => 0,
                    'code' => $code,
                    'title' => $setting['name'],
                    'type' => $setting['type'],
                    'push_at' => $setting['push_at'],
                    'sms_at' => $setting['sms_at'],
                    'call_at' => $setting['call_at'],
                ]);

                continue;
            }

            SettingNotification::query()
                ->where('code', $code)
                ->update([
                    'title' => $setting['name'],
                    'type' => $setting['type'],

                    'push_at_default' => $setting['push_at'],
                    'sms_at_default' => $setting['sms_at'],
                    'call_at_default' => $setting['call_at'],
                ]);
        }
        return 0;
    }
}
