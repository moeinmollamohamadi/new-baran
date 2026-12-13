<?php

namespace App\Http\Integrations\AccuWeather;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Sammyjo20\Saloon\Http\SaloonConnector;
use Sammyjo20\Saloon\Traits\Plugins\AcceptsJson;

class AccuWeatherConnector extends SaloonConnector
{
    use AcceptsJson;

    public function __construct(protected string $language = "en-us", protected bool $details = true, protected bool $metric = true)
    {
    }

    /**
     * The Base URL of the API.
     *
     * @return string
     */
    public function defineBaseUrl(): string
    {
        return 'http://164.132.135.128/dataservice.accuweather.com';
    }

    public function defaultQuery(): array
    {
        $token = config('services.accuweather.api_key');


        return [
            'apikey' => $token,
            'metric' => $this->metric ? "true" : "false",
            'details' => $this->details ? "true" : "false",
            'language' => $this->language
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
            'verify' => false,
            'timeout' => 300,
        ];
    }
}
