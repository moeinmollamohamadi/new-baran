<?php

namespace App\Http\Integrations\Satplat\Requests;

use App\Http\Integrations\Satplat\SatplatConnector;
use DateTimeInterface;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\SaloonRequest;
use Sammyjo20\Saloon\Traits\Plugins\AcceptsJson;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

class SatplatProcessFarm extends SaloonRequest
{

    use HasJsonBody;
    use AcceptsJson;

    /**
     * The connector class.
     *
     * @var string|null
     */
    protected ?string $connector = SatplatConnector::class;

    /**
     * The HTTP verb the request will use.
     *
     * @var string|null
     */
    protected ?string $method = Saloon::POST;

    public function __construct(protected string $farm_id, protected DateTimeInterface $start_date, protected DateTimeInterface $end_date)
    {
    }

    /**
     * The endpoint of the request.
     *
     * @return string
     */
    public function defineEndpoint(): string
    {
        return 'legal-customers/process/';
    }

    public function defaultData(): array
    {
        return [
            'farm_id' => $this->farm_id,
            'start_date' => $this->start_date->format('Y-m-d'),
            'end_date' => $this->end_date->format('Y-m-d'),
        ];
    }
}
