<?php

namespace Salable\SDK\Api\Webhooks;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class WebhooksRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var WebhooksRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?WebhooksRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new WebhooksRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param WebhooksRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?WebhooksRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new WebhooksRequestBuilderGetQueryParameters.
     * @param string|null $after Return records after this cursor for forward pagination. Use the `nextCursor` from a previous response.
     * @param string|null $before Return records before this cursor for backwards pagination. Use the `previousCursor` from a previous response.
     * @param array<GetExpandQueryParameterType>|null $expand 
     * @param string|null $limit The number of records returned in a response. Value between 1 and 100. Defaults to 25.
     * @param string|null $sort Sort results by a field and direction. Supported values: id:asc, id:desc, name:asc, name:desc, url:asc, url:desc, status:asc, status:desc, createdAt:asc, createdAt:desc, updatedAt:asc, updatedAt:desc.
     * @return WebhooksRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $after = null, ?string $before = null, ?array $expand = null, ?string $limit = null, ?string $sort = null): WebhooksRequestBuilderGetQueryParameters {
        return new WebhooksRequestBuilderGetQueryParameters($after, $before, $expand, $limit, $sort);
    }

}
