<?php

namespace App\Http\Integrations\OpenWeatherMap\Requests;

use App\Http\Integrations\OpenWeatherMap\OpenWeatherMapConnector;
use DateTimeImmutable;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\SaloonRequest;

class CurrentAndForecastRequest extends SaloonRequest
{
    /**
     * The connector class.
     *
     * @var string|null
     */
    protected ?string $connector = OpenWeatherMapConnector::class;

    /**
     * The HTTP verb the request will use.
     *
     * @var string|null
     */
    protected ?string $method = Saloon::GET;

    public function __construct(protected string $lat, protected string $lon, protected array $exclude)
    {
    }

    /**
     * The endpoint of the request.
     *
     * @return string
     */
    public function defineEndpoint(): string
    {
        return '/onecall';
    }

    public function defaultQuery(): array
    {
        return [
            'lat' => $this->lat,
            'lon' => $this->lon,
            'exclude' => implode(',', $this->exclude),
        ];
    }
}
