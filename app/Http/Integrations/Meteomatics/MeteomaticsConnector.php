<?php

namespace App\Http\Integrations\Meteomatics;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Sammyjo20\Saloon\Http\SaloonConnector;
use Sammyjo20\Saloon\Traits\Plugins\AcceptsJson;

class MeteomaticsConnector extends SaloonConnector
{
    use AcceptsJson;

    /**
     * The Base URL of the API.
     *
     * @return string
     */
    public function defineBaseUrl(): string
    {
        return 'https://api.meteomatics.com';
    }

    public function defaultQuery(): array
    {
        $token = Cache::remember('services.meteomatics.token', now()->addMinutes(110)->toDateTimeImmutable(), function () {
            $username = config('services.meteomatics.username');
            $password = config('services.meteomatics.password');

            return Http::withoutVerifying()
                ->withBasicAuth($username, $password)
                ->get('https://login.meteomatics.com/api/v1/token')
                ->json('access_token');
        });


        return [
            'access_token' => $token,
        ];
    }

    /**
     * The headers that will be applied to every request.
     *
     * @return string[]
     */
    public function defaultHeaders(): array
    {
        return [];
    }

    /**
     * The config options that will be applied to every request.
     *
     * @return string[]
     */
    public function defaultConfig(): array
    {
        return [
            'verify' => false
        ];
    }
}
