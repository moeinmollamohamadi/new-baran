<?php

namespace App\Http\Integrations\WeatherApi\Requests;

use App\Http\Integrations\WeatherApi\WeatherApiConnector;
use DateTimeImmutable;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\SaloonRequest;

class WeatherApiHistoryRequest extends SaloonRequest
{
    /**
     * The connector class.
     *
     * @var string|null
     */
    protected ?string $connector = WeatherApiConnector::class;

    /**
     * The HTTP verb the request will use.
     *
     * @var string|null
     */
    protected ?string $method = Saloon::GET;

    public function __construct(protected string $query, protected DateTimeImmutable $dt, protected string $lang = 'en')
    {
    }

    /**
     * The endpoint of the request.
     *
     * @return string
     */
    public function defineEndpoint(): string
    {
        return "/history.json";
    }

    public function defaultQuery(): array
    {
        return [
            'q' => $this->query,
            'dt' => $this->dt->format('Y-m-d'),
            'lang' => $this->lang,
        ];
    }
}
