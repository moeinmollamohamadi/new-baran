<?php

namespace App\Http\Integrations\Meteomatics\Requests;

use App\Http\Integrations\Meteomatics\MeteomaticsConnector;
use DateTimeImmutable;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\SaloonRequest;

class TimeRequest extends SaloonRequest
{
    /**
     * The connector class.
     *
     * @var string|null
     */
    protected ?string $connector = MeteomaticsConnector::class;

    /**
     * The HTTP verb the request will use.
     *
     * @var string|null
     */
    protected ?string $method = Saloon::GET;

    public function __construct(protected string $lat, protected string $lon, protected array $parameters, protected DateTimeImmutable $time, protected string $format = 'json')
    {
    }

    /**
     * The endpoint of the request.
     *
     * @return string
     */
    public function defineEndpoint(): string
    {
        return "/" . $this->time->format('c') . "/" . implode($this->parameters) . "/$this->lat,$this->lon/$this->format";
    }

    public function defaultQuery(): array
    {
        return [

        ];
    }
}
