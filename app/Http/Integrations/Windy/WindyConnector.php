<?php

namespace App\Http\Integrations\Windy;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Sammyjo20\Saloon\Http\SaloonConnector;
use Sammyjo20\Saloon\Traits\Plugins\AcceptsJson;

class WindyConnector extends SaloonConnector
{
    use AcceptsJson;

    public function __construct()
    {
    }

    /**
     * The Base URL of the API.
     *
     * @return string
     */
    public function defineBaseUrl(): string
    {
        return 'http://get.kavoshgaran.org:3000/:3000/api.windy.com';
    }

    public function defaultQuery(): array
    {
//        $token = config('services.windy.api_key');
//
//
//        return [
//            'apikey' => $token,
//            'metric' => $this->metric,
//            'details' => $this->details,
//            'language' => $this->language
//        ];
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
