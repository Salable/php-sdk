<?php

namespace Salable\SDK\Api\Entitlements;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class EntitlementsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var EntitlementsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?EntitlementsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new EntitlementsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param EntitlementsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?EntitlementsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new EntitlementsRequestBuilderGetQueryParameters.
     * @param string|null $after 
     * @param string|null $before 
     * @param string|null $limit The number of records returned in a response. Value between 1 and 100. Defaults to 25.
     * @param string|null $plan Returns only entitlements linked to this plan ID.
     * @param string|null $planId Deprecated: use `plan` instead.
     * @param string|null $search 
     * @param string|null $sort Sort results by a field and direction. Supported values: name:asc, name:desc, createdAt:asc, createdAt:desc, updatedAt:asc, updatedAt:desc.
     * @return EntitlementsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $after = null, ?string $before = null, ?string $limit = null, ?string $plan = null, ?string $planId = null, ?string $search = null, ?string $sort = null): EntitlementsRequestBuilderGetQueryParameters {
        return new EntitlementsRequestBuilderGetQueryParameters($after, $before, $limit, $plan, $planId, $search, $sort);
    }

}
