<?php

namespace App\Http\Integrations\Meteomatics\Requests;

use App\Http\Integrations\Meteomatics\MeteomaticsConnector;
use DateTimeImmutable;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\SaloonRequest;

class TimeIntervalRequest extends SaloonRequest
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

    public function __construct(protected string $lat, protected string $lon, protected array $parameters, protected DateTimeImmutable $from, protected DateTimeImmutable $to, protected string $step, protected string $format = 'json')
    {
    }

    /**
     * The endpoint of the request.
     *
     * @return string
     */
    public function defineEndpoint(): string
    {
        return "/" . $this->from->format('c') . "--" . $this->to->format('c') . "/" . implode($this->parameters) . "/$this->lat,$this->lon/$this->format";
    }

    public function defaultQuery(): array
    {
        return [

        ];
    }
}
