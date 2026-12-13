<?php

namespace App\Http\Integrations\OpenWeatherMap;

use Sammyjo20\Saloon\Http\SaloonConnector;
use Sammyjo20\Saloon\Traits\Plugins\AcceptsJson;

class OpenWeatherMapConnector extends SaloonConnector
{
    use AcceptsJson;

    /**
     * The Base URL of the API.
     *
     * @return string
     */
    public function defineBaseUrl(): string
    {
        return 'https://api.openweathermap.org/data/3.0';
    }

    public function defaultQuery(): array
    {
        $appId = config('services.openweathermap.app_id');

        return [
            'units' => 'metric',
            'lang' => 'fa',
            'appid' => $appId,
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
