<?php

namespace App\Http\Integrations\Satplat;

use Sammyjo20\Saloon\Http\SaloonConnector;
use Sammyjo20\Saloon\Traits\Plugins\AcceptsJson;
use Sammyjo20\Saloon\Traits\Plugins\DisablesSSLVerification;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

class SatplatConnector extends SaloonConnector
{
    use AcceptsJson;
    use HasJsonBody;
    use DisablesSSLVerification;

    /**
     * The Base URL of the API.
     *
     * @return string
     */
    public function defineBaseUrl(): string
    {
        return 'https://api.satplat.com/api/v1';
    }

    /**
     * The headers that will be applied to every request.
     *
     * @return string[]
     */
    public function defaultHeaders(): array
    {
        return [
            'Authorization' => config('services.satplat.static_token'),
        ];
    }

    /**
     * The config options that will be applied to every request.
     *
     * @return string[]
     */
    public function defaultConfig(): array
    {
        return [
        ];
    }

    public function defaultData(): array
    {
        return [
        ];
    }
}
