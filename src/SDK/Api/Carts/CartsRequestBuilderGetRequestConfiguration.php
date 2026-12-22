<?php

namespace Salable\SDK\Api\Carts;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class CartsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var CartsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?CartsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new CartsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param CartsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?CartsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new CartsRequestBuilderGetQueryParameters.
     * @param string|null $after Return records after this cursor for forward pagination. Use the `nextCursor` from a previous response.
     * @param string|null $before Return records before this cursor for backwards pagination. Use the `previousCursor` from a previous response.
     * @param array<GetExpandQueryParameterType>|null $expand Expand related resources inline. Accepts a comma-separated list. Supported values: `owner`.
     * @param string|null $limit The number of records returned in a response. Value between 1 and 100. Defaults to 25.
     * @param array<string>|null $owner Filter by owner ID. Accepts a comma-separated list of owner IDs.
     * @param array<string>|null $ownerId Deprecated: use `owner` instead.
     * @param string|null $search Search carts by ID.
     * @param string|null $sort Sort results by a field and direction. Supported values: id:asc, id:desc, owner:asc, owner:desc, createdAt:asc, createdAt:desc, updatedAt:asc, updatedAt:desc, status:asc, status:desc.
     * @param array<GetStatusQueryParameterType>|null $status Filter by cart status. Accepts a comma-separated list. One of `active`, `abandoned`, `complete`.
     * @return CartsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $after = null, ?string $before = null, ?array $expand = null, ?string $limit = null, ?array $owner = null, ?array $ownerId = null, ?string $search = null, ?string $sort = null, ?array $status = null): CartsRequestBuilderGetQueryParameters {
        return new CartsRequestBuilderGetQueryParameters($after, $before, $expand, $limit, $owner, $ownerId, $search, $sort, $status);
    }

}
