<?php

namespace App\Http\Integrations\Hesabfa\Requests;

use App\Http\Integrations\Hesabfa\HesabfaConnector;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\SaloonRequest;

class HesabfaGetInvoiceRequest extends SaloonRequest
{

    /**
     * The connector class.
     *
     * @var string|null
     */
    protected ?string $connector = HesabfaConnector::class;

    /**
     * The HTTP verb the request will use.
     *
     * @var string|null
     */
    protected ?string $method = Saloon::POST;

    public function __construct(protected string $number, protected int $type)
    {
    }

    /**
     * The endpoint of the request.
     *
     * @return string
     */
    public function defineEndpoint(): string
    {
        return 'invoice/get';
    }

    public function defaultData(): array
    {
        return [
            'number' => $this->number,
            'type' => $this->type,
        ];
    }
}
