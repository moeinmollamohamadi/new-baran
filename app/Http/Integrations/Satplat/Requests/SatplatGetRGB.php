<?php

namespace App\Http\Integrations\Satplat\Requests;

use App\Http\Integrations\Satplat\SatplatConnector;
use Exception;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\SaloonRequest;

class
SatplatGetRGB extends SaloonRequest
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

    /**
     * @throws Exception
     */
    public function __construct(protected string $farm_id, protected string $filename)
    {
    }

    /**
     * The endpoint of the request.
     *
     * @return string
     */
    public function defineEndpoint(): string
    {
        return 'legal-customers/rgb/' . "{$this->farm_id}/{$this->filename}";
    }

    public function defaultData(): array
    {
        return [
        ];
    }
}
