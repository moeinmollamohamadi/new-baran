<?php

namespace App\Http\Integrations\Satplat\Requests;

use App\Http\Integrations\Satplat\SatplatConnector;
use Exception;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\SaloonRequest;

class
SatplatGetIndexImage extends SaloonRequest
{

    public const LAI_INDEX = 'LAI';
    public const CHL_INDEX = 'CHL';
    public const NDRE_INDEX = 'NDRE';
    public const NDVI_INDEX = 'NDVI';
    public const NDWI_INDEX = 'NDWI';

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
    public function __construct(protected string $farm_id, protected string $filename, protected string $index)
    {
        $indexes = [
            self::LAI_INDEX,
            self::CHL_INDEX,
            self::NDRE_INDEX,
            self::NDVI_INDEX,
            self::NDWI_INDEX,
        ];

        if (!in_array($this->index, $indexes)) throw new Exception('invalid index name');
    }

    /**
     * The endpoint of the request.
     *
     * @return string
     */
    public function defineEndpoint(): string
    {
        return 'legal-customers/index-image/' . "{$this->farm_id}/{$this->filename}/{$this->index}";
    }

    public function defaultData(): array
    {
        return [
        ];
    }
}
