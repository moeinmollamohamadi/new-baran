<?php

namespace App\Http\Integrations\WeatherApi;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Sammyjo20\Saloon\Http\SaloonConnector;
use Sammyjo20\Saloon\Traits\Plugins\AcceptsJson;

class WeatherApiConnector extends SaloonConnector
{
    use AcceptsJson;

    /**
     * The Base URL of the API.
     *
     * @return string
     */
    public function defineBaseUrl(): string
    {
        return 'http://api.weatherapi.com/v1';
    }

    public function defaultQuery(): array
    {
        $key = config('services.weatherapi.api_key');

        return [
            'key' => $key,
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
