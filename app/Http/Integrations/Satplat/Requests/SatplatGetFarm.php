<?php

namespace App\Http\Integrations\Satplat\Requests;

use App\Http\Integrations\Satplat\SatplatConnector;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\SaloonRequest;

class SatplatGetFarm extends SaloonRequest
{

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
    protected ?string $method = Saloon::GET;

    public function __construct(protected string $id)
    {
    }

    /**
     * The endpoint of the request.
     *
     * @return string
     */
    public function defineEndpoint(): string
    {
        return 'legal-customers/farms/' . $this->id;
    }

    public function defaultData(): array
    {
        return [
        ];
    }
}
