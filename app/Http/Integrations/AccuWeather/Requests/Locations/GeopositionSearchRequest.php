<?php

namespace App\Http\Integrations\AccuWeather\Requests\Locations;

use App\Http\Integrations\AccuWeather\AccuWeatherConnector;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\SaloonRequest;

class GeopositionSearchRequest extends SaloonRequest
{
    /**
     * The connector class.
     *
     * @var string|null
     */
    protected ?string $connector = AccuWeatherConnector::class;

    /**
     * The HTTP verb the request will use.
     *
     * @var string|null
     */
    protected ?string $method = Saloon::GET;

    public function __construct(protected string $lat, protected string $lng)
    {
    }

    /**
     * The endpoint of the request.
     *
     * @return string
     */
    public function defineEndpoint(): string
    {
        return "locations/v1/cities/geoposition/search";
    }

    public function defaultQuery(): array
    {
        return [
            'q' => "$this->lat,$this->lng"
        ];
    }
}
