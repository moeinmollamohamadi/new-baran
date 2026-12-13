<?php

use App\Models\RegId;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

if (!function_exists('sendFCMSync')) {

    function sendFCMSync($registration_ids, array $data = [], array $notification = [], $ttl = 24 * 60 * 60, $collapse_key = null)
    {

        $registration_ids = is_string($registration_ids) ? [$registration_ids] : collect($registration_ids)->toArray();

        $data = [
            'time_to_live' => $ttl,
            'registration_ids' => $registration_ids,
        ];

        if ($collapse_key) $data['collapse_key'] = $collapse_key;
        if ($data) $data['data'] = $data;
        if ($notification) $data['notification'] = $notification;

        if (env('PUSH_TO_LOG', false)) Log::info("#PUSH", $data);
        //if(env('PUSH_TO_DATABASE',false))
        if (!env('SEND_PUSH', true)) return null;

        $key = config('services.google.fcm.legacy.key', '');

        // dont send as form!
        $res = Http::withHeaders([
            "Accept" => "application/json",
            "Authorization" => "key=$key",
        ])
            ->post('https://fcm.googleapis.com/fcm/send', $data)
            ->json();

        // all reg ids are valid
        if (($res['failure'] ?? 0) <= 0) return null;

        // all reg ids are update
        if (($res['canonical_ids'] ?? 0) <= 0) return null;

        foreach (($res['results'] ?? []) as $key => $result) {

            switch ($result['error'] ?? 'DEFAULT') {

                case 'InvalidRegistration':
                case 'Unavailable':
                    break;

                case 'NotRegistered':
                    RegId::query()->where('reg_id', $registration_ids[$key])->delete();
                    break;

                default:
                    if ($result['registration_id']) RegId::query()->where('reg_id', $registration_ids[$key])->update(['reg_id', $result['registration_id']]);
                    break;
            }
        }
    }
}

if (!function_exists('sendFCM')) {

    function sendFCM($registration_ids, array $data = [], array $notification = [], $ttl = 24 * 60 * 60, $collapse_key = null)
    {
        dispatch(fn() => sendFCMSync($registration_ids, $data, $notification, $ttl, $collapse_key))->onQueue('high');
    }
}

