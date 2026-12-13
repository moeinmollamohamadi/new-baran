<?php

namespace App\Http\Integrations\Hesabfa;

use Sammyjo20\Saloon\Http\SaloonConnector;
use Sammyjo20\Saloon\Traits\Plugins\AcceptsJson;
use Sammyjo20\Saloon\Traits\Plugins\DisablesSSLVerification;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

class HesabfaConnector extends SaloonConnector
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
        return 'https://api.hesabfa.com/v1';
    }

    /**
     * The headers that will be applied to every request.
     *
     * @return string[]
     */
    public function defaultHeaders(): array
    {
        return [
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
            'apiKey' => config('services.hesabfa.api_key'),
            'userId' => config('services.hesabfa.username'),
            'password' => config('services.hesabfa.password'),
            'loginToken' => config('services.hesabfa.login_token'),
        ];
    }
}
